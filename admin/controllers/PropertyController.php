<?php
/**
 * Property Controller - Emlak/Gayrimenkul Yönetimi
 */

class PropertyController
{
    private $propertyModel;
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
        require_once __DIR__ . '/../models/Model.php';
        require_once __DIR__ . '/../models/PropertyModel.php';
        $this->propertyModel = new PropertyModel($conn);
    }

    /**
     * Tüm gayrimenkuller listesi
     */
    public function index($page = 1, $limit = ITEMS_PER_PAGE)
    {
        $offset = ($page - 1) * $limit;
        
        // Toplam sayı
        $total = $this->propertyModel->count();
        $totalPages = ceil($total / $limit);

        // Verileri getir
        $properties = $this->propertyModel->getAllWithRelations($limit, $offset);

        return [
            'success' => true,
            'properties' => $properties,
            'total' => $total,
            'page' => $page,
            'limit' => $limit,
            'totalPages' => $totalPages
        ];
    }

    /**
     * Gayrimenkul oluştur
     */
    public function create($data)
    {
        // Doğrulama
        $validation = $this->validate($data);
        if (!$validation['success']) {
            return $validation;
        }

        // Slug kontrol et
        if ($this->propertyModel->checkSlugExists($data['slug'])) {
            return ['success' => false, 'error' => 'Bu slug zaten kullanılmaktadır'];
        }

        // Verileri hazırla
        $preparedData = [
            'property_type_id' => intval($data['property_type_id']),
            'city_id' => intval($data['city_id']),
            'district_id' => intval($data['district_id']) ?: null,
            'neighborhood_id' => intval($data['neighborhood_id']) ?: null,
            'title' => $data['title'],
            'slug' => $data['slug'],
            'description' => $data['description'],
            'short_description' => $data['short_description'] ?? '',
            'price' => floatval($data['price']),
            'bedrooms' => intval($data['bedrooms']),
            'bathrooms' => intval($data['bathrooms']),
            'area' => intval($data['area']),
            'status' => $data['status'],
            'image' => $data['image'] ?? null,
            'building_age' => intval($data['building_age']) ?: null,
            'floor_location' => $data['floor_location'] ?? null,
            'heating_type' => $data['heating_type'] ?? null,
            'is_furnished' => isset($data['is_furnished']) ? 1 : 0,
            'balcony' => isset($data['balcony']) ? 1 : 0,
        ];

        $result = $this->propertyModel->create($preparedData);

        if (!$result['success']) {
            return ['success' => false, 'error' => $result['error'] ?? 'Gayrimenkul oluşturulamadı'];
        }

        // Özellikleri ekle
        if (isset($data['features']) && is_array($data['features'])) {
            foreach ($data['features'] as $featureId) {
                $this->propertyModel->addFeature($result['id'], intval($featureId));
            }
        }

        return ['success' => true, 'id' => $result['id'], 'message' => 'Gayrimenkul başarıyla oluşturuldu'];
    }

    /**
     * Gayrimenkul güncelle
     */
    public function update($id, $data)
    {
        // Gayrimenkulü kontrol et
        $property = $this->propertyModel->getById($id);
        if (!$property) {
            return ['success' => false, 'error' => 'Gayrimenkul bulunamadı'];
        }

        // Doğrulama
        $validation = $this->validate($data);
        if (!$validation['success']) {
            return $validation;
        }

        // Slug kontrol et
        if ($data['slug'] !== $property['slug'] && $this->propertyModel->checkSlugExists($data['slug'], $id)) {
            return ['success' => false, 'error' => 'Bu slug zaten kullanılmaktadır'];
        }

        // Verileri hazırla
        $preparedData = [
            'property_type_id' => intval($data['property_type_id']),
            'city_id' => intval($data['city_id']),
            'district_id' => intval($data['district_id']) ?: null,
            'neighborhood_id' => intval($data['neighborhood_id']) ?: null,
            'title' => $data['title'],
            'slug' => $data['slug'],
            'description' => $data['description'],
            'short_description' => $data['short_description'] ?? '',
            'price' => floatval($data['price']),
            'bedrooms' => intval($data['bedrooms']),
            'bathrooms' => intval($data['bathrooms']),
            'area' => intval($data['area']),
            'status' => $data['status'],
            'building_age' => intval($data['building_age']) ?: null,
            'floor_location' => $data['floor_location'] ?? null,
            'heating_type' => $data['heating_type'] ?? null,
            'is_furnished' => isset($data['is_furnished']) ? 1 : 0,
            'balcony' => isset($data['balcony']) ? 1 : 0,
        ];

        // Resim güncellemesi
        if (isset($data['image']) && !empty($data['image'])) {
            $preparedData['image'] = $data['image'];
        }

        $result = $this->propertyModel->update($id, $preparedData);

        if (!$result['success']) {
            return ['success' => false, 'error' => $result['error'] ?? 'Gayrimenkul güncellenemedi'];
        }

        // Özellikleri güncelle
        if (isset($data['features']) && is_array($data['features'])) {
            // Eski özellikleri sil
            $this->propertyModel->deleteAllFeatures($id);

            // Yeni özellikleri ekle
            foreach ($data['features'] as $featureId) {
                $this->propertyModel->addFeature($id, intval($featureId));
            }
        }

        return ['success' => true, 'message' => 'Gayrimenkul başarıyla güncellendi'];
    }

    /**
     * Gayrimenkul sil
     */
    public function delete($id)
    {
        // Gayrimenkulü kontrol et
        $property = $this->propertyModel->getById($id);
        if (!$property) {
            return ['success' => false, 'error' => 'Gayrimenkul bulunamadı'];
        }

        // Özellikleri sil
        $this->propertyModel->deleteAllFeatures($id);

        // Gayrimenkulü sil
        $result = $this->propertyModel->delete($id);

        if (!$result['success']) {
            return ['success' => false, 'error' => $result['error'] ?? 'Gayrimenkul silinemedi'];
        }

        return ['success' => true, 'message' => 'Gayrimenkul başarıyla silindi'];
    }

    /**
     * Gayrimenkul detayı getir
     */
    public function show($id)
    {
        $property = $this->propertyModel->getByIdWithRelations($id);

        if (!$property) {
            return ['success' => false, 'error' => 'Gayrimenkul bulunamadı'];
        }

        // Özellikleri getir
        $property['features'] = $this->propertyModel->getFeatures($id);

        return ['success' => true, 'property' => $property];
    }

    /**
     * Resim yükle
     * Upload klasörü: PROJECT_ROOT/assets/img/properties/
     * (Frontend ve admin aynı klasörü kullanıyor)
     */
    public function uploadImages($propertyId, $files)
    {
        // PROJECT_ROOT'un assets/img/properties klasörünü kullan
        $uploadDir = PROJECT_ROOT . 'assets/img/properties/';
        
        // Klasör oluştur ve izinleri ayarla
        if (!is_dir($uploadDir)) {
            @mkdir($uploadDir, 0777, true);
        }
        
        // Klasör yazılabilir mi kontrol et
        if (!is_writable($uploadDir)) {
            @chmod($uploadDir, 0777);
            if (!is_writable($uploadDir)) {
                return [
                    'success' => false,
                    'uploaded' => [],
                    'message' => 'Upload klasörü yazılabilir değil: ' . $uploadDir
                ];
            }
        }

        $uploaded = [];
        
        if (is_array($files['name'])) {
            $fileCount = count($files['name']);
            
            for ($i = 0; $i < $fileCount; $i++) {
                if ($files['error'][$i] !== UPLOAD_ERR_OK) {
                    continue;
                }

                // Dosya doğrulama
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mimeType = finfo_file($finfo, $files['tmp_name'][$i]);
                finfo_close($finfo);

                $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                
                if (!in_array($mimeType, $allowedTypes)) {
                    continue;
                }

                if ($files['size'][$i] > MAX_FILE_SIZE) {
                    continue;
                }

                // Benzersiz dosya adı oluştur
                $ext = pathinfo($files['name'][$i], PATHINFO_EXTENSION);
                $filename = 'property_' . $propertyId . '_' . time() . '_' . uniqid() . '.' . $ext;
                $filepath = $uploadDir . $filename;

                // Dosyayı taşı
                if (move_uploaded_file($files['tmp_name'][$i], $filepath)) {
                    // İzinleri ayarla
                    chmod($filepath, 0644);
                    
                    // Veritabanına kaydet (sadece dosya adı, tam yol değil)
                    $result = $this->propertyModel->addImage($propertyId, $filename);
                    
                    if ($result['success']) {
                        $uploaded[] = [
                            'id' => $result['id'],
                            'path' => $filename
                        ];
                    }
                }
            }
        }

        return [
            'success' => count($uploaded) > 0,
            'uploaded' => $uploaded,
            'message' => count($uploaded) . ' resim yüklendi'
        ];
    }

    /**
     * Veri doğrulama
     */
    private function validate($data)
    {
        if (empty($data['title'] ?? '')) {
            return ['success' => false, 'error' => 'Başlık gereklidir'];
        }

        if (empty($data['slug'] ?? '')) {
            return ['success' => false, 'error' => 'Slug gereklidir'];
        }

        if (empty($data['property_type_id'] ?? '')) {
            return ['success' => false, 'error' => 'Gayrimenkul tipi gereklidir'];
        }

        if (empty($data['city_id'] ?? '')) {
            return ['success' => false, 'error' => 'Şehir gereklidir'];
        }

        if (empty($data['price'] ?? '')) {
            return ['success' => false, 'error' => 'Fiyat gereklidir'];
        }

        if (empty($data['area'] ?? '')) {
            return ['success' => false, 'error' => 'Alan gereklidir'];
        }

        if (empty($data['status'] ?? '')) {
            return ['success' => false, 'error' => 'Durum gereklidir'];
        }

        return ['success' => true];
    }
}
?>
