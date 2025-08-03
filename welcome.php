<?php

// welcome.php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $number = $_POST['number'] ?? '';
    // set DB
    $host = "localhost";
    $username = "root";
    $password = "";
    $dbname = "form_handling"; //db

    //connect DB

    $conn = new mysqli($host, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed:" . $conn->connect_error);
    }


    //insert table 
    $sql = "INSERT INTO test (name, email, number) VALUES ('$name', '$email','$number')";

    if ($conn->query($sql) === TRUE) {
        echo '<div class = "success-message">New Record created Successfully!</div>';
        echo '<style>
            .success-message {
            padding: 15px;
            margin: 20px auto;
            width: 60%;
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            border-radius: 5px;
            font-family: Arial, sans-serif;
            text-align: center;
            }
            </style>';
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
