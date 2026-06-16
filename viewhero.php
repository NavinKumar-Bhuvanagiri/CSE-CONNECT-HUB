<?php
// Include database connection
$servername = "localhost";
$username = "root";
$password = "navin";
$dbname = "hiddenheros";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch heroes data from the database
$sql = "SELECT * FROM heroes";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Heroes</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            padding: 20px;
        }
        .hero-card {
            margin-bottom: 20px;
            padding: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>

    <h1 class="text-center mb-4">Hidden Heroes</h1>

    <div class="container">
        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo '<div class="card hero-card">';
                echo '<h4>' . $row['name'] . '</h4>';
                echo '<p><strong>Department:</strong> ' . $row['department'] . '</p>';
                echo '<p><strong>Role:</strong> ' . $row['role'] . '</p>';
                echo '<p><strong>Contribution:</strong> ' . $row['contribution'] . '</p>';
                echo '</div>';
            }
        } else {
            echo "<p>No heroes found!</p>";
        }
        ?>

    </div>

</body>
</html>

<?php
$conn->close();
?>
