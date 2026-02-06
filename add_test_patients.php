<?php
require_once 'config.php';

echo "<h2>🏥 Adding Test Patients</h2>";


$result = $conn->query("SHOW TABLES LIKE 'patients'");
if ($result && $result->num_rows > 0) {
    echo "<p>✅ patients table exists</p>";
    
   
    $result = $conn->query("SELECT COUNT(*) as count FROM patients");
    $count = $result->fetch_assoc()['count'];
    echo "<p><strong>Current patients in database:</strong> $count</p>";
    
    if ($count == 0) {
        echo "<p>❌ No patients found. Let's add some test patients...</p>";
        
     
        $test_patients = [
            [
                'first_name' => 'John',
                'last_name' => 'Smith',
                'date_of_birth' => '1985-03-15',
                'gender' => 'Male',
                'contact_number' => '555-0101',
                'email' => 'john.smith@example.com',
                'password' => password_hash('password123', PASSWORD_DEFAULT),
                'address' => '123 Main St, City, State',
                'medical_history' => 'Hypertension, Diabetes Type 2',
                'notes' => 'Regular checkups needed'
            ],
            [
                'first_name' => 'Sarah',
                'last_name' => 'Johnson',
                'date_of_birth' => '1990-07-22',
                'gender' => 'Female',
                'contact_number' => '555-0102',
                'email' => 'sarah.johnson@example.com',
                'password' => password_hash('password123', PASSWORD_DEFAULT),
                'address' => '456 Oak Ave, City, State',
                'medical_history' => 'Asthma, Allergies',
                'notes' => 'Seasonal allergy management'
            ],
            [
                'first_name' => 'Michael',
                'last_name' => 'Brown',
                'date_of_birth' => '1978-11-08',
                'gender' => 'Male',
                'contact_number' => '555-0103',
                'email' => 'michael.brown@example.com',
                'password' => password_hash('password123', PASSWORD_DEFAULT),
                'address' => '789 Pine Rd, City, State',
                'medical_history' => 'Heart condition, High cholesterol',
                'notes' => 'Cardiac monitoring required'
            ],
            [
                'first_name' => 'Emily',
                'last_name' => 'Davis',
                'date_of_birth' => '1995-04-30',
                'gender' => 'Female',
                'contact_number' => '555-0104',
                'email' => 'emily.davis@example.com',
                'password' => password_hash('password123', PASSWORD_DEFAULT),
                'address' => '321 Elm St, City, State',
                'medical_history' => 'Migraine, Anxiety',
                'notes' => 'Stress management therapy'
            ]
        ];
        
        $added_count = 0;
        foreach ($test_patients as $patient) {
            $sql = "INSERT INTO patients (first_name, last_name, date_of_birth, gender, contact_number, email, password, address, medical_history, notes) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssssssss", 
                $patient['first_name'], 
                $patient['last_name'], 
                $patient['date_of_birth'], 
                $patient['gender'], 
                $patient['contact_number'], 
                $patient['email'], 
                $patient['password'], 
                $patient['address'], 
                $patient['medical_history'], 
                $patient['notes']
            );
            
            if ($stmt->execute()) {
                $added_count++;
                echo "<p>✅ Added patient: " . $patient['first_name'] . " " . $patient['last_name'] . "</p>";
            } else {
                echo "<p>❌ Error adding patient " . $patient['first_name'] . ": " . $stmt->error . "</p>";
            }
        }
        
        echo "<p><strong>Total patients added:</strong> $added_count</p>";
        
     
        $result = $conn->query("SELECT COUNT(*) as count FROM patients");
        $new_count = $result->fetch_assoc()['count'];
        echo "<p><strong>New total patients:</strong> $new_count</p>";
        
    } else {
        echo "<p>✅ Patients already exist in the database</p>";
        
       
        echo "<h3>📋 Existing Patients:</h3>";
        $result = $conn->query("SELECT patient_id, first_name, last_name, gender, date_of_birth FROM patients LIMIT 10");
        if ($result) {
            echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
            echo "<tr><th>ID</th><th>Name</th><th>Gender</th><th>Date of Birth</th></tr>";
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['patient_id'] . "</td>";
                echo "<td>" . $row['first_name'] . " " . $row['last_name'] . "</td>";
                echo "<td>" . $row['gender'] . "</td>";
                echo "<td>" . $row['date_of_birth'] . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        }
    }
    
} else {
    echo "<p>❌ patients table does not exist!</p>";
}

echo "<hr>";
echo "<a href='family_member_dashboard.php'>Go to Family Member Dashboard</a><br>";
echo "<a href='test_family_members.php'>Test Family Members Table</a>";
?>
