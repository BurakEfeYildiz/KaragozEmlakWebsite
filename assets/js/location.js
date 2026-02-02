$(document).ready(function() {
    // Şehir seçimi değiştiğinde
    $('#city_id').change(function() {
        var city_id = $(this).val();
        if (city_id) {
            // İlçeleri yükle
            $.ajax({
                url: 'assets/js/get_districts.php', // İlçeleri getiren PHP dosyasının yolu
                type: 'POST',
                data: {city_id: city_id},
                dataType: 'json', // Beklenen veri tipi
                success: function(data) {
                    var district_select = $('#district_id');
                    district_select.empty(); // Önceki seçenekleri temizle
                    district_select.append('<option value="">İlçe Seçin</option>');
                    $.each(data, function(key, value) {
                        district_select.append('<option value="' + value.id + '">' + value.name + '</option>');
                    });
                    // Mahalleleri de temizle (ilçe seçimi değiştiği için)
                    $('#neighborhood_id').empty().append('<option value="">Mahalle Seçin</option>');
                },
                error: function(xhr, status, error) {
                    console.error("İlçe yüklenirken hata oluştu: " + error);
                    alert('İlçe yüklenirken bir hata oluştu. Lütfen sayfayı yenileyin.');
                }
            });
        } else {
            // Şehir seçilmediyse, ilçe ve mahalle seçimlerini temizle
            $('#district_id').empty().append('<option value="">İlçe Seçin</option>');
            $('#neighborhood_id').empty().append('<option value="">Mahalle Seçin</option>');
        }
    });

    // İlçe seçimi değiştiğinde
    $('#district_id').change(function() {
        var district_id = $(this).val();
        if (district_id) {
            // Mahalleleri yükle
            $.ajax({
                url: 'assets/js/get_neighborhoods.php', // Mahalleleri getiren PHP dosyasının yolu
                type: 'POST',
                data: {district_id: district_id},
                dataType: 'json', // Beklenen veri tipi
                success: function(data) {
                    var neighborhood_select = $('#neighborhood_id');
                    neighborhood_select.empty(); // Önceki seçenekleri temizle
                    neighborhood_select.append('<option value="">Mahalle Seçin</option>');
                    $.each(data, function(key, value) {
                        neighborhood_select.append('<option value="' + value.id + '">' + value.name + '</option>');
                    });
                },
                error: function(xhr, status, error) {
                    console.error("Mahalle yüklenirken hata oluştu: " + error);
                    alert('Mahalle yüklenirken bir hata oluştu. Lütfen sayfayı yenileyin.');
                }
            });
        } else {
            // İlçe seçilmediyse, mahalle seçimini temizle
            $('#neighborhood_id').empty().append('<option value="">Mahalle Seçin</option>');
        }
    });
});