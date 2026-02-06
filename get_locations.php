<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'config.php';

header('Content-Type: application/json');

// UK şehirleri ve koordinatları
$uk_locations = [
    ['name' => 'London', 'lat' => 51.5074, 'lng' => -0.1278, 'image' => 'https://source.unsplash.com/400x300/?london,uk'],
    ['name' => 'Manchester', 'lat' => 53.4808, 'lng' => -2.2426, 'image' => 'https://source.unsplash.com/400x300/?manchester,uk'],
    ['name' => 'Birmingham', 'lat' => 52.4862, 'lng' => -1.8904, 'image' => 'https://source.unsplash.com/400x300/?birmingham,uk'],
    ['name' => 'Liverpool', 'lat' => 53.4084, 'lng' => -2.9916, 'image' => 'https://source.unsplash.com/400x300/?liverpool,uk'],
    ['name' => 'Leeds', 'lat' => 53.8008, 'lng' => -1.5491, 'image' => 'https://source.unsplash.com/400x300/?leeds,uk'],
    ['name' => 'Sheffield', 'lat' => 53.3811, 'lng' => -1.4701, 'image' => 'https://source.unsplash.com/400x300/?sheffield,uk'],
    ['name' => 'Edinburgh', 'lat' => 55.9533, 'lng' => -3.1883, 'image' => 'https://source.unsplash.com/400x300/?edinburgh,uk'],
    ['name' => 'Bristol', 'lat' => 51.4545, 'lng' => -2.5879, 'image' => 'https://source.unsplash.com/400x300/?bristol,uk'],
    ['name' => 'Cardiff', 'lat' => 51.4816, 'lng' => -3.1791, 'image' => 'https://source.unsplash.com/400x300/?cardiff,uk'],
    ['name' => 'Glasgow', 'lat' => 55.8642, 'lng' => -4.2518, 'image' => 'https://source.unsplash.com/400x300/?glasgow,uk']
];

// Tüm hastaları al
$sql = "SELECT p.patient_id, p.first_name, p.last_name, p.address 
        FROM patients p";

$result = $conn->query($sql);
if (!$result) {
    echo json_encode(['error' => "SQL Error: " . $conn->error]);
    exit;
}

$patients = [];

while ($row = $result->fetch_assoc()) {
    $patient_id = $row['patient_id'];
    
    // Bu hasta için mevcut konum var mı kontrol et
    $check_sql = "SELECT * FROM patient_locations WHERE patient_id = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("i", $patient_id);
    $check_stmt->execute();
    $location_result = $check_stmt->get_result();
    
    if ($location_result->num_rows > 0) {
        // Mevcut konum varsa onu kullan
        $location_data = $location_result->fetch_assoc();
        $row['latitude'] = $location_data['latitude'];
        $row['longitude'] = $location_data['longitude'];
        $row['timestamp'] = $location_data['timestamp'];
        $row['location_image'] = $location_data['image_url'];
        $row['location_name'] = "Location #" . $location_data['location_id'];
    } else {
        // Yeni rastgele konum üret
        $random_location = $uk_locations[array_rand($uk_locations)];
        
        // Küçük rastgele sapma ekle (aynı şehirde farklı noktalar)
        $lat_offset = (rand(-100, 100) / 1000); // ±0.1 derece
        $lng_offset = (rand(-100, 100) / 1000); // ±0.1 derece
        
        $final_lat = $random_location['lat'] + $lat_offset;
        $final_lng = $random_location['lng'] + $lng_offset;
        
        // Konumu veritabanına kaydet
        $insert_sql = "INSERT INTO patient_locations (patient_id, latitude, longitude, timestamp, image_url) 
                       VALUES (?, ?, ?, NOW(), ?)";
        
        $insert_stmt = $conn->prepare($insert_sql);
        if (!$insert_stmt) {
            echo json_encode(['error' => "Prepare failed: " . $conn->error]);
            exit;
        }
        
        $insert_stmt->bind_param("idds", $patient_id, $final_lat, $final_lng, $random_location['image']);
        
        if (!$insert_stmt->execute()) {
            echo json_encode(['error' => "Execute failed: " . $insert_stmt->error]);
            exit;
        }
        
        $row['latitude'] = $final_lat;
        $row['longitude'] = $final_lng;
        $row['timestamp'] = date('Y-m-d H:i:s');
        $row['location_image'] = $random_location['image'];
        $row['location_name'] = $random_location['name'];
    }
    
    $patients[] = $row;
}

echo json_encode($patients);
