<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $servername = "localhost";
    $username = "root";
    $password = "navin"; 
    $database = "teachers"; 

    $conn = new mysqli($servername, $username, $password, $database);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $name = $_POST['name'];
    $contact = $_POST['contact'];
    $gmail = $_POST['gmail'];
    $pass = $_POST['password'];

    // Check if Gmail already exists
    $check_sql = "SELECT * FROM reg WHERE gmail = ?";
    $stmt = $conn->prepare($check_sql);
    $stmt->bind_param("s", $gmail);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "<script>alert('Gmail already exists! Please use a different one.');</script>";
    } else {
        // Insert into reg table
        $insert_sql = "INSERT INTO reg (name, contact, gmail, password) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($insert_sql);
        $stmt->bind_param("ssss", $name, $contact, $gmail, $pass);
        
        if ($stmt->execute()) {
            // Insert into log table
            $log_sql = "INSERT INTO log (user_name, password) VALUES (?, ?)";
            $stmt = $conn->prepare($log_sql);
            $stmt->bind_param("ss", $gmail, $pass);
            $stmt->execute();

            echo "<script>alert('Registration successful!'); window.location.href='index.php';</script>";
        } else {
            echo "<script>alert('Error in registration.');</script>";
        }
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Registration</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea, #764ba2);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .register-container {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
            width: 400px;
            text-align: center;
            animation: fadeIn 1s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .form-control {
            border-radius: 8px;
            border: 2px solid #ddd;
            transition: 0.3s ease;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 5px rgba(102, 126, 234, 0.5);
        }
        .btn-primary {
            background: #667eea;
            border: none;
            border-radius: 8px;
            transition: 0.3s ease;
        }
        .btn-primary:hover {
            background: #5a67d8;
            transform: scale(1.05);
        }
    </style>
</head>
<body>
    <div class="register-container">
        <h2 class="mb-3">Teacher Registration</h2>
        <form method="POST">
            <input type="text" name="name" class="form-control mb-3" placeholder="Name" required>
            <input type="text" name="contact" class="form-control mb-3" placeholder="Contact" required>
            <input type="email" name="gmail" class="form-control mb-3" placeholder="Email" required>
            <input type="password" name="password" class="form-control mb-3" placeholder="Create Password" required>
            <button type="submit" class="btn btn-primary w-100">Register</button>
        </form>
    </div>
</body>
</html>
