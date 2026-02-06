<?php
require_once 'config.php';


$first_names_male = ['James', 'John', 'Robert', 'Michael', 'William', 'David', 'Richard', 'Joseph', 'Thomas', 'Charles', 'Christopher', 'Daniel', 'Matthew', 'Anthony', 'Mark', 'Donald', 'Steven', 'Paul', 'Andrew', 'Joshua'];
$first_names_female = ['Mary', 'Patricia', 'Jennifer', 'Linda', 'Elizabeth', 'Barbara', 'Susan', 'Jessica', 'Sarah', 'Karen', 'Nancy', 'Lisa', 'Betty', 'Helen', 'Sandra', 'Donna', 'Carol', 'Ruth', 'Sharon', 'Michelle'];
$last_names = ['Smith', 'Johnson', 'Brown', 'Taylor', 'Anderson', 'Thomas', 'Jackson', 'White', 'Harris', 'Martin', 'Thompson', 'Garcia', 'Martinez', 'Robinson', 'Clark', 'Rodriguez', 'Lewis', 'Lee', 'Walker', 'Hall'];


$addresses = [
    '221B Baker Street, London, W1U 6AH',
    '10 Downing Street, London, SW1A 2AA',
    '5 Manchester Square, Manchester, M1 1AA',
    '1 Birmingham Street, Birmingham, B1 1AA',
    '50 Oxford Street, London, W1D 1BS',
    '123 High Street, Birmingham, B1 1AA',
    '15 Liverpool Road, Liverpool, L1 1AA',
    '25 Leeds Street, Leeds, LS1 1AA',
    '8 Edinburgh Way, Edinburgh, EH1 1AA',
    '12 Bristol Avenue, Bristol, BS1 1AA',
    '30 Cardiff Street, Cardiff, CF1 1AA',
    '45 Glasgow Road, Glasgow, G1 1AA',
    '7 Sheffield Lane, Sheffield, S1 1AA',
    '18 Newcastle Drive, Newcastle, NE1 1AA',
    '22 Nottingham Place, Nottingham, NG1 1AA'
];


$medical_histories = [
    'No significant medical history. Patient is generally healthy.',
    'Diabetes Type 2 diagnosed in 2015. Currently managed with diet and medication.',
    'History of hypertension and asthma. Regular medication required.',
    'Allergic to penicillin and shellfish. No other known allergies.',
    'Previous surgery: appendectomy in 2010. Recovery was uneventful.',
    'Chronic back pain reported. Under physiotherapy treatment.',
    'Undergoing treatment for thyroid disorder. Regular blood tests required.',
    'History of heart disease in family. Regular cardiac checkups.',
    'Mild arthritis in knees. Pain management with over-the-counter medication.',
    'Previous fracture of left wrist in 2018. Fully recovered.',
    'Seasonal allergies to pollen. Uses antihistamines as needed.',
    'Sleep apnea diagnosed in 2019. Uses CPAP machine.',
    'History of depression. Under psychiatric care.',
    'Mild hearing loss in right ear. No treatment required.',
    'Asthma since childhood. Uses inhaler as prescribed.'
];

function randomDate($start_date, $end_date) {
    $min = strtotime($start_date);
    $max = strtotime($end_date);
    $val = rand($min, $max);
    return date('Y-m-d', $val);
}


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

try {
  
    $conn->begin_transaction();

    
    $gender = rand(0, 1) ? 'Male' : 'Female';

   
    if ($gender == 'Male') {
        $first_name = $first_names_male[array_rand($first_names_male)];
    } else {
        $first_name = $first_names_female[array_rand($first_names_female)];
    }

    $last_name = $last_names[array_rand($last_names)];

   
    $date_of_birth = randomDate('1925-01-01', '1965-12-31');


    $uk_area_codes = ['20', '21', '24', '28', '29', '11', '12', '13', '14', '15', '16', '17', '18', '19'];
    $area_code = $uk_area_codes[array_rand($uk_area_codes)];
    $contact_number = '+44' . $area_code . rand(10000000, 99999999);

 
    $email = strtolower($first_name . '.' . $last_name . '@example.com');

    
    $address = $addresses[array_rand($addresses)];
    $medical_history = $medical_histories[array_rand($medical_histories)];

  
    $check_sql = "SELECT patient_id FROM patients WHERE email = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("s", $email);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();

    if ($check_result->num_rows > 0) {
        throw new Exception("Email already exists. Please try again.");
    }

   
    $user_id = 13;
    $patient_sql = "INSERT INTO patients (first_name, last_name, date_of_birth, gender, contact_number, email, address, medical_history, user_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $patient_stmt = $conn->prepare($patient_sql);
    $patient_stmt->bind_param("ssssssssi", $first_name, $last_name, $date_of_birth, $gender, $contact_number, $email, $address, $medical_history, $user_id);

    if (!$patient_stmt->execute()) {
        throw new Exception("Error adding patient: " . $patient_stmt->error);
    }

    $patient_id = $conn->insert_id;
    echo "✅ New patient added: $first_name $last_name (ID: $patient_id)\n";

    // Normal health data oluştur (alert oluşturmayacak)
    $heart_rate = rand(65, 95); // Normal aralık
    $blood_pressure_systolic = rand(100, 130); // Normal aralık
    $blood_pressure_diastolic = rand(65, 85); // Normal aralık
    $blood_pressure = $blood_pressure_systolic . '/' . $blood_pressure_diastolic . ' mmHg';
    $step_count = rand(8000, 15000); // Normal aralık
    $oxygen_level = rand(96, 99); // Normal aralık
    $body_temperature = rand(365, 375) / 10; // Normal aralık (36.5-37.5)
    $fall_detected = 0; // Normal

    
    $health_sql = "INSERT INTO health_data (patient_id, heart_rate, blood_pressure, step_count, oxygen_level, body_temperature, fall_detected, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), NOW())";
    $health_stmt = $conn->prepare($health_sql);
    $health_stmt->bind_param("isiiids", $patient_id, $heart_rate, $blood_pressure, $step_count, $oxygen_level, $body_temperature, $fall_detected);

    if (!$health_stmt->execute()) {
        throw new Exception("Error adding health data: " . $health_stmt->error);
    }

    echo "✅ Normal health data added for $first_name $last_name\n";

   
    $location = $uk_locations[array_rand($uk_locations)];
    $location_lat = $location['lat'] + (rand(-100, 100) / 1000); // Küçük sapma ekle
    $location_lng = $location['lng'] + (rand(-100, 100) / 1000);
    $location_image = $location['image'];

 
    $location_sql = "INSERT INTO patient_locations (patient_id, latitude, longitude, timestamp, image_url) VALUES (?, ?, ?, NOW(), ?)";
    $location_stmt = $conn->prepare($location_sql);
    $location_stmt->bind_param("idds", $patient_id, $location_lat, $location_lng, $location_image);

    if (!$location_stmt->execute()) {
        throw new Exception("Error adding location data: " . $location_stmt->error);
    }

    echo "✅ Location data added for $first_name $last_name\n";

    $conn->commit();
    echo "🎉 All data successfully added for $first_name $last_name!\n";

} catch (Exception $e) {

    $conn->rollback();
    echo "❌ Error: " . $e->getMessage() . "\n";
} finally {
    // Prepared statements'ları kapat
    if (isset($check_stmt)) $check_stmt->close();
    if (isset($patient_stmt)) $patient_stmt->close();
    if (isset($health_stmt)) $health_stmt->close();
    if (isset($location_stmt)) $location_stmt->close();
}
?>
