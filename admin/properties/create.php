<?php
/**
 * Admin Panel - Yeni Emlak Ekle
 */

session_start();
require_once __DIR__ . '/../loader.php';
require_once __DIR__ . '/../controllers/PropertyController.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ' . ADMIN_URL . 'index.php');
    exit();
}

$page_title = 'Yeni Emlak Ekle';
$current_page = 'property-create';

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die('Veritabanı hatası: ' . $conn->connect_error);
}
$conn->set_charset('utf8');

// Gerekli verileri al
$property_types = $conn->query("SELECT * FROM property_types ORDER BY name ASC");
$cities = $conn->query("SELECT * FROM cities ORDER BY name ASC");
$features = $conn->query("SELECT * FROM features ORDER BY name ASC");

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $propertyController = new PropertyController($conn);
    $result = $propertyController->create($_POST);
    
    if ($result['success']) {
        $propertyId = $result['id'];
        $success = $result['message'];
        
        // Resimleri yükle
        if (!empty($_FILES['images'])) {
            $uploadResult = $propertyController->uploadImages($propertyId, $_FILES['images']);
            if ($uploadResult['success']) {
                $success .= ' ve ' . $uploadResult['message'];
            }
        }
        
        // Başarıdan sonra 2 saniye sonra listele sayfasına yönlendir
        header("Refresh: 2; url=" . ADMIN_URL . "properties/");
    } else {
        $error = $result['error'];
    }
}

require_once __DIR__ . '/../views/layouts/header.php';
?>

<!-- Page Header -->
<div class="row mb-4">
    <div class="col-12">
        <h1 class="h3 text-dark fw-bold">
            <i class="fas fa-plus me-2"></i>Yeni Emlak Ekle
        </h1>
    </div>
</div>

<!-- Alert Messages -->
<div id="alert-container">
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger alert-dismissible fade show alert-permanent" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            <strong>Hata:</strong> <?php echo htmlspecialchars($error); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            <strong>Başarılı:</strong> <?php echo htmlspecialchars($success); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
</div>

<form method="POST" enctype="multipart/form-data" id="propertyForm">
    <div class="row g-4">
        <!-- Sol Kolon -->
        <div class="col-lg-8">
            <!-- Temel Bilgiler -->
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Temel Bilgiler</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="title" class="form-label">Başlık <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="title" name="title" placeholder="Örn: 3+1 Modern Daire" required>
                    </div>

                    <div class="mb-3">
                        <label for="slug" class="form-label">Slug <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="slug" name="slug" placeholder="Otomatik oluşturulur" required>
                        <small class="text-muted">URL'de kullanılacak kısa ad (otomatik oluşturulur)</small>
                    </div>

                    <div class="mb-3">
                        <label for="short_description" class="form-label">Kısa Açıklama</label>
                        <textarea class="form-control" id="short_description" name="short_description" rows="2" placeholder="Emlak hakkında kısa bilgi"></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Açıklama <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="description" name="description" rows="5" placeholder="Emlak hakkında detaylı bilgi" required></textarea>
                    </div>
                </div>
            </div>

            <!-- Konum Bilgileri -->
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-map-marker-alt me-2"></i>Konum Bilgileri</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="city_id" class="form-label">Şehir <span class="text-danger">*</span></label>
                            <select class="form-select select2" id="city_id" name="city_id" required onchange="getCities()">
                                <option value="">Şehir Seçin</option>
                                <?php while ($city = $cities->fetch_assoc()): ?>
                                    <option value="<?php echo $city['id']; ?>"><?php echo htmlspecialchars($city['name']); ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="district_id" class="form-label">İlçe</label>
                            <select class="form-select select2" id="district_id" name="district_id" onchange="getNeighborhoods()">
                                <option value="">İlçe Seçin</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="neighborhood_id" class="form-label">Mahalle</label>
                            <select class="form-select select2" id="neighborhood_id" name="neighborhood_id">
                                <option value="">Mahalle Seçin</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="property_type_id" class="form-label">Gayrimenkul Tipi <span class="text-danger">*</span></label>
                            <select class="form-select select2" id="property_type_id" name="property_type_id" required>
                                <option value="">Tip Seçin</option>
                                <?php 
                                $property_types->data_seek(0);
                                while ($type = $property_types->fetch_assoc()): 
                                ?>
                                    <option value="<?php echo $type['id']; ?>"><?php echo htmlspecialchars($type['name']); ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Fiziksel Özellikler -->
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-ruler me-2"></i>Fiziksel Özellikler</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="bedrooms" class="form-label">Oda Sayısı <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="bedrooms" name="bedrooms" min="0" value="0" required>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="bathrooms" class="form-label">Banyo Sayısı <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="bathrooms" name="bathrooms" min="0" value="0" required>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="area" class="form-label">Alan (m²) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="area" name="area" min="1" placeholder="Örn: 120" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="building_age" class="form-label">Bina Yaşı (Yıl)</label>
                            <input type="number" class="form-control" id="building_age" name="building_age" min="0" placeholder="Örn: 5">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="floor_location" class="form-label">Kat</label>
                            <input type="text" class="form-control" id="floor_location" name="floor_location" placeholder="Örn: 3. Kat / Zemin Kat">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="heating_type" class="form-label">Isıtma Sistemi</label>
                            <select class="form-select" id="heating_type" name="heating_type">
                                <option value="">Seçin</option>
                                <option value="merkez_isitma">Merkez Isıtma</option>
                                <option value="kombi">Kombi</option>
                                <option value="kat_kacak">Kat Kacak</option>
                                <option value="elektrik">Elektrik</option>
                                <option value="soba">Soba</option>
                                <option value="yok">Yok</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <div class="form-check mt-4">
                                <input class="form-check-input" type="checkbox" id="is_furnished" name="is_furnished">
                                <label class="form-check-label" for="is_furnished">
                                    Mobilyalı
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="balcony" name="balcony">
                                <label class="form-check-label" for="balcony">
                                    Balkon
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Fiyat ve Durum -->
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-tag me-2"></i>Fiyat ve Durum</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="price" class="form-label">Fiyat (₺) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="price" name="price" min="1" placeholder="Örn: 500000" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Durum <span class="text-danger">*</span></label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="">Seçin</option>
                                <option value="satılık">Satılık</option>
                                <option value="kiralık">Kiralık</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Özellikler -->
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-check-square me-2"></i>Özellikler</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <?php 
                        $features->data_seek(0);
                        while ($feature = $features->fetch_assoc()): 
                        ?>
                            <div class="col-md-6 mb-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="features[]" 
                                           value="<?php echo $feature['id']; ?>" 
                                           id="feature_<?php echo $feature['id']; ?>">
                                    <label class="form-check-label" for="feature_<?php echo $feature['id']; ?>">
                                        <?php echo htmlspecialchars($feature['name']); ?>
                                    </label>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sağ Kolon -->
        <div class="col-lg-4">
            <!-- Resimler -->
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-images me-2"></i>Resimler</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="images" class="form-label">Resim Seçin (Birden Fazla)</label>
                        <input type="file" class="form-control" id="images" name="images[]" accept="image/*" multiple>
                        <small class="text-muted">JPG, PNG, GIF (Max: 5MB her bir resim)</small>
                    </div>
                    <div id="images-preview-container" class="row"></div>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="card">
                <div class="card-body">
                    <button type="submit" class="btn btn-primary w-100 mb-2">
                        <i class="fas fa-save me-2"></i>Emlak Ekle
                    </button>
                    <a href="<?php echo ADMIN_URL; ?>properties/" class="btn btn-secondary w-100">
                        <i class="fas fa-times me-2"></i>İptal
                    </a>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
// Slug otomatik oluştur
document.getElementById('title').addEventListener('input', function() {
    const slug = this.value
        .toLowerCase()
        .trim()
        .replace(/[^\w\s-]/g, '')
        .replace(/[\s_]+/g, '-')
        .replace(/^-+|-+$/g, '');
    document.getElementById('slug').value = slug;
});

// Resimler önizlemesi
document.getElementById('images').addEventListener('change', function(e) {
    const container = document.getElementById('images-preview-container');
    container.innerHTML = ''; // Önceki önizlemeleri temizle
    
    const files = this.files;
    for (let i = 0; i < files.length; i++) {
        const file = files[i];
        
        // Dosya türü kontrol et
        if (!file.type.startsWith('image/')) {
            continue;
        }

        // Dosya boyutu kontrol et (5MB)
        if (file.size > 5 * 1024 * 1024) {
            alert(`${file.name} çok büyük (Max: 5MB)`);
            continue;
        }

        const reader = new FileReader();
        reader.onload = function(event) {
            const col = document.createElement('div');
            col.className = 'col-md-6 mb-3';
            col.innerHTML = `
                <div class="position-relative">
                    <img src="${event.target.result}" style="width: 100%; border-radius: 8px; aspect-ratio: 1;" alt="Önizleme">
                    <small class="d-block mt-2 text-muted">${file.name}</small>
                </div>
            `;
            container.appendChild(col);
        };
        reader.readAsDataURL(file);
    }
});

// Şehir değiştiğinde ilçeleri getir
function getCities() {
    const cityId = document.getElementById('city_id').value;
    console.log('City ID:', cityId);
    
    if (!cityId) {
        document.getElementById('district_id').innerHTML = '<option value="">İlçe Seçin</option>';
        document.getElementById('neighborhood_id').innerHTML = '<option value="">Mahalle Seçin</option>';
        return;
    }

    const url = '<?php echo ADMIN_URL; ?>../assets/js/get_districts.php?city_id=' + cityId;
    console.log('Fetching URL:', url);
    
    fetch(url)
        .then(response => {
            console.log('Response status:', response.status);
            return response.json();
        })
        .then(data => {
            console.log('Data received:', data);
            let html = '<option value="">İlçe Seçin</option>';
            data.forEach(district => {
                html += `<option value="${district.id}">${district.name}</option>`;
            });
            document.getElementById('district_id').innerHTML = html;
            document.getElementById('neighborhood_id').innerHTML = '<option value="">Mahalle Seçin</option>';
        })
        .catch(error => {
            console.error('Fetch error:', error);
        });
}

// İlçe değiştiğinde mahalleleri getir
function getNeighborhoods() {
    const districtId = document.getElementById('district_id').value;
    console.log('District ID:', districtId);
    
    if (!districtId) {
        document.getElementById('neighborhood_id').innerHTML = '<option value="">Mahalle Seçin</option>';
        return;
    }

    const url = '<?php echo ADMIN_URL; ?>../assets/js/get_neighborhoods.php?district_id=' + districtId;
    console.log('Fetching URL:', url);
    
    fetch(url)
        .then(response => {
            console.log('Response status:', response.status);
            return response.json();
        })
        .then(data => {
            console.log('Data received:', data);
            let html = '<option value="">Mahalle Seçin</option>';
            data.forEach(neighborhood => {
                html += `<option value="${neighborhood.id}">${neighborhood.name}</option>`;
            });
            document.getElementById('neighborhood_id').innerHTML = html;
        })
        .catch(error => {
            console.error('Fetch error:', error);
        });
}

// Form doğrulama
document.getElementById('propertyForm').addEventListener('submit', function(e) {
    if (!validateForm('propertyForm')) {
        e.preventDefault();
        showErrorAlert('Lütfen tüm gerekli alanları doldurun');
    }
});
</script>

<?php require_once __DIR__ . '/../views/layouts/footer.php'; ?>
