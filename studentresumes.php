<?php
$servername = "localhost";
$username = "root";
$password = "navin";
$database = "placement_system";

// Connect to the database
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch Resume Data from the 'resume' table
$resume_query = "SELECT * FROM resume";
$resumes_result = $conn->query($resume_query);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Resume Templates</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, rgb(243, 152, 232), rgb(243, 152, 232));
            color: white;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .container {
            text-align: center;
            margin-top: 30px;
        }
        .card {
            background: white;
            color: black;
            border-radius: 10px;
            padding: 30px;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .card:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        .card-title {
            font-weight: bold;
        }
        .btn-primary {
            width: 100%;
        }
    </style>
</head>
<body>

<div class="container">
    <h2 class="mb-4">Student Resume Templates</h2>

    <!-- Resume Section -->
    <div class="row justify-content-center">
        <h4 class="text-white mb-4">Available Resume Templates</h4>
        <?php while ($row = $resumes_result->fetch_assoc()) { ?>
            <div class="col-md-5 mb-3">
                <div class="card">
                    <h5 class="card-title"><?= $row['title']; ?></h5>
                    <a href="<?= $row['resume_link']; ?>" class="btn btn-primary" target="_blank">Download Resume Template</a>
                </div>
            </div>
        <?php } ?>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
// Close the connection
$conn->close();
?>
