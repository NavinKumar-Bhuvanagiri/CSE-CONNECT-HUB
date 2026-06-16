<?php
session_start();
$servername = "localhost";
$username = "root"; 
$password = "navin"; 

// Get the role from URL
if (isset($_GET['role']) && ($_GET['role'] == "Teacher" || $_GET['role'] == "Student")) {
    $role = $_GET['role'];

    // Set the correct database based on role
    if ($role == "Teacher") {
        $database = "teachers";
    } else {
        $database = "students";
    }

    // Connect to the correct database
    $conn = new mysqli($servername, $username, $password, $database);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $gmail = $_POST['gmail'];
        $password = $_POST['password'];

        // Validate credentials
        $sql = "SELECT * FROM log WHERE user_name = ? AND password = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $gmail, $password);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $_SESSION['user'] = $gmail;
            $_SESSION['role'] = $role;

            // Redirect based on role
            if ($role == "Teacher") {
                echo "<script>alert('Login Successful!'); window.location.href='teacher.html';</script>";
            } else {
                echo "<script>alert('Login Successful!'); window.location.href='student.html';</script>";
            }
        } else {
            echo "<script>alert('Invalid Gmail or Password');</script>";
        }
    }

    $conn->close();
} else {
    die("Invalid role selection.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?php echo $role; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea, #764ba2);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .login-container {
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
        .login-icon {
            width: 100px;
            height: 100px;
            margin-bottom: 5px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <img src="images/login.png"  alt="Login Icon" class="login-icon"> 
        <h2 class="mb-3">Login as <?php echo $role; ?></h2>
        <form method="POST">
            <p>* use Email as your user name</p>
            <div class="mb-3">
                <input type="email" name="gmail" class="form-control" placeholder="Username" required>
            </div>
            <div class="mb-3">
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>
    </div>
</body>
</html>
