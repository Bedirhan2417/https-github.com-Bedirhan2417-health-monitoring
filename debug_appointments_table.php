<?php
include('config.php');

echo "<h2>Debug: Appointments Table Structure</h2>";


$result = $conn->query("DESCRIBE appointments");
if ($result) {
    echo "<h3>Table Structure:</h3>";
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['Field'] . "</td>";
        echo "<td>" . $row['Type'] . "</td>";
        echo "<td>" . $row['Null'] . "</td>";
        echo "<td>" . $row['Key'] . "</td>";
        echo "<td>" . $row['Default'] . "</td>";
        echo "<td>" . $row['Extra'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "Error describing table: " . $conn->error;
}

echo "<hr>";


echo "<h3>Test INSERT Query:</h3>";

$test_sql = "INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, reason, status, created_at, updated_at)
              VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

echo "SQL: " . $test_sql . "<br><br>";

$stmt = $conn->prepare($test_sql);
if ($stmt) {
    echo "✅ Prepare statement successful<br>";
    
 
    $test_patient_id = 1;
    $test_doctor_id = 1;
    $test_date = '2025-01-20';
    $test_time = '10:00:00';
    $test_reason = 'Test appointment';
    $test_status = 'Scheduled';
    $test_created = date('Y-m-d H:i:s');
    $test_updated = $test_created;
    
    echo "Test values:<br>";
    echo "patient_id: $test_patient_id<br>";
    echo "doctor_id: $test_doctor_id<br>";
    echo "appointment_date: $test_date<br>";
    echo "appointment_time: $test_time<br>";
    echo "reason: $test_reason<br>";
    echo "status: $test_status<br>";
    echo "created_at: $test_created<br>";
    echo "updated_at: $test_updated<br><br>";
    
    $stmt->bind_param("iissssss", $test_patient_id, $test_doctor_id, $test_date, $test_time, $test_reason, $test_status, $test_created, $test_updated);
    
    if ($stmt->execute()) {
        echo "✅ Test INSERT successful! New ID: " . $stmt->insert_id . "<br>";
        
        // Clean up test data
        $conn->query("DELETE FROM appointments WHERE appointment_id = " . $stmt->insert_id);
        echo "✅ Test data cleaned up<br>";
    } else {
        echo "❌ Test INSERT failed: " . $stmt->error . "<br>";
    }
    
    $stmt->close();
} else {
    echo "❌ Prepare statement failed: " . $conn->error . "<br>";
}

echo "<hr>";


echo "<h3>Check Related Tables:</h3>";

$patients_count = $conn->query("SELECT COUNT(*) as count FROM patients")->fetch_assoc()['count'];
$doctors_count = $conn->query("SELECT COUNT(*) as count FROM doctors")->fetch_assoc()['count'];

echo "Patients count: $patients_count<br>";
echo "Doctors count: $doctors_count<br>";

if ($patients_count > 0) {
    $sample_patient = $conn->query("SELECT patient_id, first_name, last_name FROM patients LIMIT 1")->fetch_assoc();
    echo "Sample patient: ID " . $sample_patient['patient_id'] . " - " . $sample_patient['first_name'] . " " . $sample_patient['last_name'] . "<br>";
}

if ($doctors_count > 0) {
    $sample_doctor = $conn->query("SELECT doctor_id, first_name, last_name FROM doctors LIMIT 1")->fetch_assoc();
    echo "Sample doctor: ID " . $sample_doctor['doctor_id'] . " - " . $sample_doctor['first_name'] . " " . $sample_doctor['last_name'] . "<br>";
}

echo "<hr>";


echo "<h3>Current Appointments:</h3>";
$appointments = $conn->query("SELECT * FROM appointments ORDER BY created_at DESC LIMIT 5");
if ($appointments && $appointments->num_rows > 0) {
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr><th>ID</th><th>Patient ID</th><th>Doctor ID</th><th>Date</th><th>Time</th><th>Status</th></tr>";
    while ($row = $appointments->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['appointment_id'] . "</td>";
        echo "<td>" . $row['patient_id'] . "</td>";
        echo "<td>" . $row['doctor_id'] . "</td>";
        echo "<td>" . $row['appointment_date'] . "</td>";
        echo "<td>" . $row['appointment_time'] . "</td>";
        echo "<td>" . $row['status'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "No appointments found<br>";
}
?>
