<?php
require_once 'config.php';

echo "<h2>Adding Sample Appointments...</h2>";

try {

    global $conn;
    
  
    $result = $conn->query("SELECT doctor_id FROM doctors LIMIT 1");
    $doctor = $result->fetch_assoc();
    
    if (!$doctor) {
        echo "<p>❌ No doctor found. Please run setup_database.php first.</p>";
        exit;
    }
    
    $doctor_id = $doctor['doctor_id'];
    
   
    $result = $conn->query("SELECT user_id FROM patients LIMIT 1");
    $patient = $result->fetch_assoc();
    
    if (!$patient) {
        echo "<p>❌ No patient found. Please run setup_database.php first.</p>";
        exit;
    }
    
    $patient_id = $patient['user_id'];
    

    $appointments = [
        [
            'date' => date('Y-m-d', strtotime('+1 day')),
            'time' => '09:00:00',
            'reason' => 'Routine checkup and blood pressure monitoring',
            'status' => 'Scheduled'
        ],
        [
            'date' => date('Y-m-d', strtotime('+1 day')),
            'time' => '14:30:00',
            'reason' => 'Follow-up consultation for heart condition',
            'status' => 'Scheduled'
        ],
        [
            'date' => date('Y-m-d', strtotime('+2 days')),
            'time' => '10:15:00',
            'reason' => 'Urgent consultation - chest pain symptoms',
            'status' => 'Scheduled'
        ],
        [
            'date' => date('Y-m-d', strtotime('+3 days')),
            'time' => '11:00:00',
            'reason' => 'Regular diabetes check and medication review',
            'status' => 'Scheduled'
        ],
        [
            'date' => date('Y-m-d', strtotime('+4 days')),
            'time' => '15:45:00',
            'reason' => 'Follow-up appointment for recent surgery',
            'status' => 'Scheduled'
        ]
    ];
    

    foreach ($appointments as $appointment) {
        $sql = "INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, reason, status) 
                VALUES ($patient_id, $doctor_id, '{$appointment['date']}', '{$appointment['time']}', '{$appointment['reason']}', '{$appointment['status']}')";
        
        if ($conn->query($sql)) {
            echo "<p>✅ Added appointment: {$appointment['date']} at {$appointment['time']} - {$appointment['reason']}</p>";
        } else {
            echo "<p>❌ Failed to add appointment: " . $conn->error . "</p>";
        }
    }
    
    echo "<h3>🎉 Sample appointments added successfully!</h3>";
    echo "<p><a href='appointments_doctor_calendar.php'>View Calendar</a></p>";
    
} catch (Exception $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Sample Appointments</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        h2, h3 {
            color: #333;
        }
        p {
            margin: 10px 0;
            padding: 10px;
            background: white;
            border-radius: 5px;
            border-left: 4px solid #007cba;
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
