<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "travel";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: {$conn->connect_error}");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") 
{
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $package = htmlspecialchars($_POST['package']);
    $message = htmlspecialchars($_POST['message']);

    echo "<div class='confirmation'>Thank you, $name. Your enquiry has been received. We will contact you shortly.</div>";
}
