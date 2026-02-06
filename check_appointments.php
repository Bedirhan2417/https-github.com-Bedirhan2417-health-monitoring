<?php
require_once 'config.php';

echo "<h2>Veritabanındaki Randevuları Kontrol Ediyorum...</h2>";

try {
    // Randevuları kontrol et
    $query = "SELECT * FROM appointments";
    $result = $conn->query($query);
    
    if (!$result) {
        echo "<p>❌ Sorgu hatası: " . $conn->error . "</p>";
        exit;
    }
    
    echo "<h3>📋 Tüm Randevular:</h3>";
    if ($result->num_rows > 0) {
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr><th>ID</th><th>Patient ID</th><th>Doctor ID</th><th>Date</th><th>Time</th><th>Reason</th><th>Status</th></tr>";
        
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['appointment_id'] . "</td>";
            echo "<td>" . $row['patient_id'] . "</td>";
            echo "<td>" . $row['doctor_id'] . "</td>";
            echo "<td>" . $row['appointment_date'] . "</td>";
            echo "<td>" . $row['appointment_time'] . "</td>";
            echo "<td>" . $row['reason'] . "</td>";
            echo "<td>" . $row['status'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>❌ Veritabanında hiç randevu bulunamadı!</p>";
    }
    
    echo "<hr>";
    
 
    echo "<h3>👥 Hastalar:</h3>";
    $query = "SELECT * FROM patients";
    $result = $conn->query($query);
    
    if ($result->num_rows > 0) {
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr><th>Patient ID</th><th>User ID</th><th>First Name</th><th>Last Name</th><th>Email</th></tr>";
        
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['patient_id'] . "</td>";
            echo "<td>" . $row['user_id'] . "</td>";
            echo "<td>" . $row['first_name'] . "</td>";
            echo "<td>" . $row['last_name'] . "</td>";
            echo "<td>" . $row['email'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>❌ Veritabanında hiç hasta bulunamadı!</p>";
    }
    
    echo "<hr>";
    
   
    echo "<h3>👨‍⚕️ Doktorlar:</h3>";
    $query = "SELECT * FROM doctors";
    $result = $conn->query($query);
    
    if ($result->num_rows > 0) {
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr><th>Doctor ID</th><th>User ID</th><th>First Name</th><th>Last Name</th><th>Email</th></tr>";
        
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['doctor_id'] . "</td>";
            echo "<td>" . $row['user_id'] . "</td>";
            echo "<td>" . $row['first_name'] . "</td>";
            echo "<td>" . $row['last_name'] . "</td>";
            echo "<td>" . $row['email'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>❌ Veritabanında hiç doktor bulunamadı!</p>";
    }
    
    echo "<hr>";
    

    echo "<h3>🔍 JOIN Sorgusu Testi:</h3>";
    $query = "
        SELECT 
            a.appointment_id as id,
            a.appointment_date,
            a.appointment_time,
            a.reason,
            a.status,
            CONCAT(p.first_name, ' ', p.last_name) as patient_name,
            p.contact_number as patient_phone
        FROM appointments a
        JOIN patients p ON a.patient_id = p.user_id
        WHERE a.status != 'Cancelled'
        ORDER BY a.appointment_date, a.appointment_time
    ";
    
    $result = $conn->query($query);
    
    if (!$result) {
        echo "<p>❌ JOIN sorgusu hatası: " . $conn->error . "</p>";
    } else {
        echo "<p>✅ JOIN sorgusu başarılı!</p>";
        echo "<p>📊 Bulunan randevu sayısı: " . $result->num_rows . "</p>";
        
        if ($result->num_rows > 0) {
            echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
            echo "<tr><th>ID</th><th>Date</th><th>Time</th><th>Patient Name</th><th>Reason</th><th>Status</th></tr>";
            
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['id'] . "</td>";
                echo "<td>" . $row['appointment_date'] . "</td>";
                echo "<td>" . $row['appointment_time'] . "</td>";
                echo "<td>" . $row['patient_name'] . "</td>";
                echo "<td>" . $row['reason'] . "</td>";
                echo "<td>" . $row['status'] . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        }
    }
    
} catch (Exception $e) {
    echo "<p>❌ Hata: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><a href='add_sample_appointments.php'>Örnek Randevular Ekle</a> | ";
echo "<a href='appointments_doctor_calendar.php'>Takvimi Görüntüle</a></p>";
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Randevu Kontrolü</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        h2, h3 {
            color: #333;
        }
        table {
            margin: 20px 0;
            background: white;
        }
        th, td {
            padding: 8px;
            text-align: left;
            border: 1px solid #ddd;
        }
        th {
            background: #007cba;
            color: white;
        }
        tr:nth-child(even) {
            background: #f2f2f2;
        }
        a {
            color: #007cba;
            text-decoration: none;
            font-weight: bold;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
</body>
</html>
