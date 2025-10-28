<?php
// Database connection settings
$servername = "localhost";     
$username = "root";            
$password = "";                
$dbname = "sushiHolic";        

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data safely
$name   = isset($_POST['name']) ? trim($_POST['name']) : '';
$phone  = isset($_POST['phone']) ? trim($_POST['phone']) : '';
$people = isset($_POST['people']) ? trim($_POST['people']) : '';
$date   = isset($_POST['date']) ? trim($_POST['date']) : '';
$time   = isset($_POST['time']) ? trim($_POST['time']) : '';
$email  = isset($_POST['email']) ? trim($_POST['email']) : '';

// ✅ Convert date and time formats before inserting
if (!empty($date)) {
    $date = date('Y-m-d', strtotime($date)); // Convert MM/DD/YYYY → YYYY-MM-DD
}
if (!empty($time)) {
    $time = date('H:i:s', strtotime($time)); // Convert 12-hour → 24-hour (HH:MM:SS)
}

// Validate required fields
if (empty($name) || empty($phone) || empty($date) || empty($time) || empty($email)) {
    die("Please fill all required fields.");
}

// Prepare and bind SQL query
$stmt = $conn->prepare("INSERT INTO booking (name, phone, people, date, time, email) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssisss", $name, $phone, $people, $date, $time, $email);

// Execute query
if ($stmt->execute()) {
    // Redirect to thank you page
    header("Location: thankyou.html");
    exit();
} else {
    echo "Error: " . $stmt->error;
}

// Close connection
$stmt->close();
$conn->close();
?>
