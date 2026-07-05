<?php
// Database connection details
$host = "localhost:3307";
$username = "root";
$password = "";
$database = "project2";

// Create a database connection
$conn = new mysqli($host, $username, $password, $database);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Process registration form data
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $Email = $_POST["Email"];
	$password = $_POST["password"];
	$phone=$_POST['phone']; 
	$country=$_POST['country'];
	
		// Insert user data into the database
	$sql = "INSERT INTO registration(username, Email, password,phone,country) VALUES ('$username', '$Email', '$password','$phone','$country')";
	
	if ($conn->query($sql) === TRUE) {
			echo "Registration successful!";
	} else {
			echo "Error: " . $sql . "<br>" . $conn->error;
		}
	}
	$conn->close();
?>
	
	