<?php
/**
 * Emlak Portföyü Sayfası - Karagöz Emlak & Dekorasyon
 * Admin panel ile uyumlu şekilde
 */

// Sayfa bilgileri
$page_title = "Emlak Portföyü | Karagöz Emlak & Dekorasyon";
$current_page = "properties";

// Header'ı dahil et
require_once 'includes/header.php';

// Menu aktif sınıfı için sayfa değişkenini koru
$page_header = "properties";

// Query string builder fonksiyonu
function buildQueryString() {
    global $status, $type, $city_id, $district_id;
    $params = [];
    
    if (!empty($status)) {
        $params[] = 'status=' . htmlspecialchars($status);
    }
    if (!empty($type)) {
        $params[] = 'type=' . htmlspecialchars($type);
    }
    if (!empty($city_id)) {
        $params[] = 'city=' . htmlspecialchars($city_id);
    }
    if (!empty($district_id)) {
        $params[] = 'district=' . htmlspecialchars($district_id);
    }
    
    return !empty($params) ? '&' . implode('&', $params) : '';
}

// Arama parametrelerini al
$status = isset($_GET['status']) ? htmlspecialchars($_GET['status']) : '';
$type = isset($_GET['type']) ? htmlspecialchars($_GET['type']) : '';
$city_id = isset($_GET['city']) ? intval($_GET['city']) : '';
$district_id = isset($_GET['district']) ? intval($_GET['district']) : '';

// SQL sorgusu oluştur (Hazırlıklı İfade ile - SQL Injection Koruması)
$sql = "SELECT p.*, 
        pt.name AS property_type_name,
        c.name AS city_name,
        d.name AS district_name,
        n.name AS neighborhood_name,
        MIN(pi.image_path) as first_image
        FROM properties p
        LEFT JOIN property_types pt ON p.property_type_id = pt.id
        LEFT JOIN cities c ON p.city_id = c.id
        LEFT JOIN districts d ON p.district_id = d.id
        LEFT JOIN neighborhoods n ON p.neighborhood_id = n.id
        LEFT JOIN property_images pi ON p.id = pi.property_id
        WHERE 1=1";

$params = [];
$param_types = "";

if (!empty($status)) {
    $sql .= " AND p.status = ?";
    $params[] = $status;
    $param_types .= "s";
}
if (!empty($type)) {
    $sql .= " AND p.property_type_id = ?";
    $params[] = $type;
    $param_types .= "i";
}
if (!empty($city_id)) {
    $sql .= " AND p.city_id = ?";
    $params[] = $city_id;
    $param_types .= "i";
}
if (!empty($district_id)) {
    $sql .= " AND p.district_id = ?";
    $params[] = $district_id;
    $param_types .= "i";
}

// GROUP BY ekle
$sql .= " GROUP BY p.id";

// Sorguyu hazırlıklı ifade ile çalıştır (toplam sayı için)
$total_sql = "SELECT COUNT(DISTINCT p.id) as total FROM properties p
        LEFT JOIN property_types pt ON p.property_type_id = pt.id
        LEFT JOIN cities c ON p.city_id = c.id
        LEFT JOIN districts d ON p.district_id = d.id
        LEFT JOIN neighborhoods n ON p.neighborhood_id = n.id
        WHERE 1=1";

if (!empty($status)) {
    $total_sql .= " AND p.status = ?";
}
if (!empty($type)) {
    $total_sql .= " AND p.property_type_id = ?";
}
if (!empty($city_id)) {
    $total_sql .= " AND p.city_id = ?";
}
if (!empty($district_id)) {
    $total_sql .= " AND p.district_id = ?";
}

$stmt_total = $conn->prepare($total_sql);
if (!empty($params)) {
    $stmt_total->bind_param($param_types, ...$params);
}
$stmt_total->execute();
$total_result = $stmt_total->get_result();
$total_row = $total_result->fetch_assoc();
$total_results = $total_row['total'];

// Sayfalama için gerekli değişkenler
$results_per_page = 9;
$page_num = isset($_GET['page']) && is_numeric($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$total_pages = max(1, (int) ceil($total_results / $results_per_page));
$page_num = max(1, min($page_num, $total_pages));
$start_index = ($page_num - 1) * $results_per_page;

// Sayfalama için LIMIT ifadesini ekle
$sql_with_limit = $sql . " ORDER BY p.updated_at DESC LIMIT ?, ?";

// Sorguyu tekrar çalıştır (sayfalama ile, hazırlıklı ifade)
$params_with_limit = $params;
$params_with_limit[] = $start_index;
$params_with_limit[] = $results_per_page;
$param_types_with_limit = $param_types . "ii";

$stmt = $conn->prepare($sql_with_limit);
if (!empty($params_with_limit)) {
    $stmt->bind_param($param_types_with_limit, ...$params_with_limit);
}
$stmt->execute();
$result = $stmt->get_result();

// Filtre butonları için benzersiz statüleri al
$status_sql = "SELECT DISTINCT status FROM properties WHERE status IS NOT NULL AND status != ''";
$status_result = $conn->query($status_sql);
$statuses = [];
if ($status_result && $status_result->num_rows > 0) {
    while($row = $status_result->fetch_assoc()) {
        $statuses[] = $row['status'];
    }
}

// Filtre butonları için emlak tiplerini al
$type_sql = "SELECT id, name FROM property_types ORDER BY name ASC";
$type_result = $conn->query($type_sql);
$types = [];
if ($type_result && $type_result->num_rows > 0) {
    while($row = $type_result->fetch_assoc()) {
        $types[] = $row;
    }
}

// Şehirleri al
$city_sql = "SELECT id, name FROM cities ORDER BY name ASC";
$city_result = $conn->query($city_sql);
$cities = [];
if ($city_result && $city_result->num_rows > 0) {
    while($row = $city_result->fetch_assoc()) {
        $cities[] = $row;
    }
}

// İlçeleri al (seçili şehir için)
$districts = [];
if (!empty($city_id)) {
    $district_sql = "SELECT id, name FROM districts WHERE city_id = ? ORDER BY name ASC";
    $stmt_dist = $conn->prepare($district_sql);
    $stmt_dist->bind_param("i", $city_id);
    $stmt_dist->execute();
    $district_result = $stmt_dist->get_result();
    if ($district_result->num_rows > 0) {
        while($row = $district_result->fetch_assoc()) {
            $districts[] = $row;
        }
    }
}

?>

<!-- Page Banner -->
<section class="page-banner" style="background: linear-gradient(135deg, rgba(13, 110, 253, 0.85) 0%, rgba(11, 94, 215, 0.85) 100%);">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-banner-content text-center text-white">
                    <h1 class="display-3 fw-bold mb-3">Emlak Portföyü</h1>
                    <p class="lead mb-4">Kaliteli Gayrimenkul Seçenekleri</p>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center mb-0">
                            <li class="breadcrumb-item"><a href="index.php" class="text-white-50">Ana Sayfa</a></li>
                            <li class="breadcrumb-item active text-white" aria-current="page">Emlak Portföyü</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Property Search Section -->
<section class="property-search-section py-5">
    <div class="container">
        <div class="property-search-form bg-white p-4 rounded shadow">
            <form action="" method="get">
                <div class="row g-3">
                    <div class="col-lg-3 col-md-6">
                        <select class="form-select" name="status">
                            <option value="">Tüm Statüler</option>
                            <?php foreach ($statuses as $stat): ?>
                                <option value="<?php echo htmlspecialchars($stat); ?>" <?php if($status == $stat) echo 'selected'; ?>><?php echo htmlspecialchars(ucfirst($stat)); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <select class="form-select" name="type">
                            <option value="">Tüm Emlak Tipleri</option>
                            <?php foreach ($types as $property_type): ?>
                                <option value="<?php echo $property_type['id']; ?>" <?php if($type == $property_type['id']) echo 'selected'; ?>><?php echo htmlspecialchars($property_type['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <select class="form-select" name="city" onchange="updateDistricts()">
                            <option value="">Tüm Şehirler</option>
                            <?php foreach ($cities as $city): ?>
                                <option value="<?php echo $city['id']; ?>" <?php if($city_id == $city['id']) echo 'selected'; ?>><?php echo htmlspecialchars($city['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <button type="submit" class="btn btn-primary w-100">Ara</button>
                    </div>
                </div>
                <div class="row g-3 mt-1" id="district-row" style="<?php echo empty($city_id) ? 'display:none;' : ''; ?>">
                    <div class="col-lg-3 col-md-6">
                        <select class="form-select" name="district" id="district-select">
                            <option value="">Tüm İlçeler</option>
                            <?php foreach ($districts as $district): ?>
                                <option value="<?php echo $district['id']; ?>" <?php if($district_id == $district['id']) echo 'selected'; ?>><?php echo htmlspecialchars($district['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- Properties Filter Section -->
<section class="properties-filter-section py-3">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div class="results-count">
                <p class="mb-0"><span class="fw-bold"><?php echo htmlspecialchars($total_results); ?></span> gayrimenkul bulundu</p>
            </div>
            <div class="filter-buttons">
                <button class="btn btn-sm btn-outline-secondary me-2 property-filter-btn <?php if(empty($status)) echo 'active'; ?>" onclick="filterProperties('status', '')">Tümü</button>
                <?php foreach ($statuses as $property_status): ?>
                    <button class="btn btn-sm btn-outline-secondary me-2 property-filter-btn <?php if($status == $property_status) echo 'active'; ?>" onclick="filterProperties('status', '<?php echo htmlspecialchars($property_status); ?>')"><?php echo htmlspecialchars(ucfirst($property_status)); ?></button>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- Properties Section -->
<section class="properties-section py-5">
    <div class="container">
        <div class="row g-4">
            <?php
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo '<div class="col-lg-4 col-md-6 property-card-wrapper">';
                    echo '<div class="property-card h-100">';
                    echo '<div class="property-img position-relative">';
                    
                    // Resim yolu
                    $property_image = '';
                    if (!empty($row["first_image"])) {
                        // Admin tarafından yüklenen resim (assets/img/properties/ klasöründen)
                        $property_image = 'assets/img/properties/' . htmlspecialchars($row["first_image"]);
                    } elseif (!empty($row["image"])) {
                        // Fallback: ana resim alanı
                        $property_image = htmlspecialchars($row["image"]);
                    } else {
                        // Fallback: placeholder
                        $property_image = 'assets/img/placeholder.svg';
                    }
                    
                    echo '<img src="'. htmlspecialchars($property_image) .'" alt="'. htmlspecialchars($row["title"]) .'" class="img-fluid" style="height: 250px; object-fit: cover;">';
                    
                    // Durum badge
                    $status_class = ($row["status"] == "satılık") ? "primary" : "info";
                    $status_text = ($row["status"] == "satılık") ? "Satılık" : "Kiralık";
                    echo '<span class="property-badge badge bg-'. $status_class .'">' . htmlspecialchars($status_text) . '</span>';
                    
                    // Tip badge
                    echo '<span class="property-type badge bg-dark">' . htmlspecialchars($row["property_type_name"] ?? 'N/A') . '</span>';
                    
                    echo '<div class="property-action" style="position: absolute; bottom: 10px; right: 10px; display: flex; gap: 8px;">';
                    echo '<a href="property_detail.php?id='. htmlspecialchars($row["id"]) .'" class="btn btn-sm btn-light" title="Detayları Gör"><i class="fas fa-eye"></i></a>';
                    echo '</div>';
                    echo '</div>';
                    echo '<div class="property-content p-4">';
                    echo '<h3 class="fs-5 fw-bold mb-2">' . htmlspecialchars($row["title"]) . '</h3>';
                    
                    // Konum bilgisi - şehir/ilçe
                    $location_text = '';
                    if (!empty($row["city_name"])) {
                        $location_text = htmlspecialchars($row["city_name"]);
                        if (!empty($row["district_name"])) {
                            $location_text .= ' / ' . htmlspecialchars($row["district_name"]);
                        }
                    }
                    if (!empty($location_text)) {
                        echo '<p class="text-muted location mb-3"><i class="fas fa-map-marker-alt me-2"></i>' . $location_text . '</p>';
                    }
                    
                    echo '<div class="price-info d-flex justify-content-between align-items-center mb-3">';
                    echo '<span class="price fw-bold fs-4 text-primary">₺' . number_format($row["price"]) . '</span>';
                    echo '</div>';
                    echo '<div class="property-features d-flex justify-content-between pt-3 border-top">';
                    echo '<span><i class="fas fa-bed me-2 text-primary"></i>' . htmlspecialchars($row["bedrooms"]) . ' Yatak Odası</span>';
                    echo '<span><i class="fas fa-bath me-2 text-primary"></i>' . htmlspecialchars($row["bathrooms"]) . ' Banyo</span>';
                    echo '<span><i class="fas fa-ruler-combined me-2 text-primary"></i>' . htmlspecialchars($row["area"]) . ' m²</span>';
                    echo '</div>';
                    echo '</div>';
                    echo '</div>';
                    echo '</div>';
                }
            } else {
                echo "<p class='text-center'>Eşleşen gayrimenkul bulunamadı.</p>";
            }
            ?>
        </div>

        <!-- Pagination -->
        <div class="row mt-5">
            <div class="col-12">
                <nav aria-label="Page navigation">
                    <ul class="pagination justify-content-center">
                        <li class="page-item <?php if($page_num == 1) echo 'disabled'; ?>">
                            <a class="page-link" href="<?php echo $page_num == 1 ? '#' : '?page=' . ($page_num - 1) . buildQueryString(); ?>" tabindex="-1" aria-disabled="<?php echo $page_num == 1 ? 'true' : 'false'; ?>">Önceki</a>
                        </li>
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <li class="page-item <?php if($i == $page_num) echo 'active'; ?>"><a class="page-link" href="?page=<?php echo $i; ?><?php echo buildQueryString(); ?>"><?php echo $i; ?></a></li>
                        <?php endfor; ?>
                        <li class="page-item <?php if($page_num == $total_pages) echo 'disabled'; ?>">
                            <a class="page-link" href="<?php echo $page_num == $total_pages ? '#' : '?page=' . ($page_num + 1) . buildQueryString(); ?>" aria-disabled="<?php echo $page_num == $total_pages ? 'true' : 'false'; ?>">Sonraki</a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="why-choose-section py-5 py-md-6 bg-light">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h6 class="text-primary fw-bold">NEDEN BİZİ SEÇMELİSİNİZ?</h6>
            <h2 class="display-5 fw-bold">Güvenilir Emlak Danışmanlığı</h2>
            <div class="divider mx-auto"></div>
        </div>

        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="feature-card text-center h-100 p-4 bg-white rounded shadow-sm">
                    <div class="feature-icon bg-primary bg-opacity-10 text-primary rounded-circle p-3 mb-4 mx-auto">
                        <i class="fas fa-medal fs-3"></i>
                    </div>
                    <h3 class="fs-5 fw-bold mb-3">15+ Yıllık Tecrübe</h3>
                    <p class="text-muted mb-0">İzmir gayrimenkul piyasasında 15 yılı aşkın deneyim ile güvenilir hizmet sunuyoruz.</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="feature-card text-center h-100 p-4 bg-white rounded shadow-sm">
                    <div class="feature-icon bg-primary bg-opacity-10 text-primary rounded-circle p-3 mb-4 mx-auto">
                        <i class="fas fa-home fs-3"></i>
                    </div>
                    <h3 class="fs-5 fw-bold mb-3">Geniş Portföy</h3>
                    <p class="text-muted mb-0">İzmir'in her bölgesinde geniş bir emlak portföyüne sahibiz. İhtiyacınıza uygun seçenekler sunuyoruz.</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="feature-card text-center h-100 p-4 bg-white rounded shadow-sm">
                    <div class="feature-icon bg-primary bg-opacity-10 text-primary rounded-circle p-3 mb-4 mx-auto">
                        <i class="fas fa-shield-alt fs-3"></i>
                    </div>
                    <h3 class="fs-5 fw-bold mb-3">Güvenilir Hizmet</h3>
                    <p class="text-muted mb-0">Şeffaf ve dürüst yaklaşımımızla müşterilerimizin haklarını koruyoruz. Süreci güvenle yönetiyoruz.</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="feature-card text-center h-100 p-4 bg-white rounded shadow-sm">
                    <div class="feature-icon bg-primary bg-opacity-10 text-primary rounded-circle p-3 mb-4 mx-auto">
                        <i class="fas fa-headset fs-3"></i>
                    </div>
                    <h3 class="fs-5 fw-bold mb-3">7/24 Destek</h3>
                    <p class="text-muted mb-0">Sürece ilişkin tüm sorularınız için 7/24 destek sağlıyoruz. Her zaman yanınızdayız.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="cta-inner bg-primary text-white p-5 rounded shadow text-center">
                    <h2 class="display-6 fw-bold mb-3">Gayrimenkulünüzü Bize Emanet Edin</h2>
                    <p class="lead mb-4">Satmak veya kiralamak istediğiniz gayrimenkulünüz için ücretsiz değerleme ve danışmanlık hizmeti alın.</p>
                    <a href="iletisim.php" class="btn btn-light btn-lg">Ücretsiz Danışmanlık <i class="fas fa-arrow-right ms-2"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
// Footer'ı dahil et
require_once 'includes/footer.php';
?>

<script>
// İlçeleri dinamik olarak getir
function updateDistricts() {
    const citySelect = document.querySelector('select[name="city"]');
    const districtRow = document.getElementById('district-row');
    const districtSelect = document.getElementById('district-select');
    
    if (!citySelect.value) {
        districtRow.style.display = 'none';
        districtSelect.innerHTML = '<option value="">Tüm İlçeler</option>';
        return;
    }
    
    districtRow.style.display = 'flex';
    
    // AJAX ile ilçeleri getir
    fetch('assets/js/get_districts.php?city_id=' + citySelect.value)
        .then(response => response.json())
        .then(data => {
            let html = '<option value="">Tüm İlçeler</option>';
            data.forEach(district => {
                html += '<option value="' + district.id + '">' + district.name + '</option>';
            });
            districtSelect.innerHTML = html;
        })
        .catch(error => console.error('Hata:', error));
}

// Filtre butonları
function filterProperties(filterType, filterValue) {
    const urlParams = new URLSearchParams(window.location.search);
    
    if (filterValue === '') {
        urlParams.delete(filterType);
    } else {
        urlParams.set(filterType, filterValue);
    }
    
    // Sayfa numarasını sıfırla
    urlParams.set('page', '1');
    
    const queryString = urlParams.toString();
    window.location.href = 'emlak.php?' + (queryString ? queryString : '');
}
</script>