<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ptks"; 

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $stmt = $conn->prepare("INSERT INTO form (firstName, middleName, lastName, street, city, state, zip, email, phone) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    $stmt->bind_param("sssssssss", $firstName, $middleName, $lastName, $street, $city, $state, $zip, $email, $phone);

    $firstName  = $_POST['firstName'];
    $middleName = $_POST['middleName'];
    $lastName   = $_POST['lastName'];
    $street     = $_POST['street'];
    $city       = $_POST['city'];
    $state      = $_POST['state'];
    $zip        = $_POST['zip'];
    $email      = $_POST['email'];
    $phone      = $_POST['phone'];

    if ($stmt->execute()) {
        echo "<script>
                alert('Appointment submitted successfully! Redirecting to Thank You page.');
                // Redirect to ty2.html in the parent directory
                window.location.href = '../ty2.html'; 
              </script>";
    } else {
        echo "<script>
                alert('Database Error: " . $stmt->error . "');
                window.location.href = '../register.html';
              </script>";
    }

    $stmt->close();
}

$conn->close();
?>