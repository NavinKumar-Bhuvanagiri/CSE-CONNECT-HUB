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

// Fetch Placements Data
$placement_query = "SELECT * FROM placements ORDER BY created_at DESC";
$placements_result = $conn->query($placement_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Placements</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, rgb(243, 152, 232), rgb(152, 152, 243));
            color: white;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items:start;
        }
        .container {
            max-width: 1000px;
            margin-top: 50px;
        }
        .card {
            background: white;
            color: black;
            border-radius: 10px;
            padding: 20px;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .card:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        .card-title {
            font-weight: bold;
            font-size: 1.2rem;
        }
        .apply-btn {
            width: 100%;
            background: #ff4081;
            border: none;
            padding: 8px;
            font-weight: bold;
            transition: 0.3s;
        }
        .apply-btn:hover {
            background: #d81b60;
        }
    </style>
</head>
<body>

<div class="container text-center">
    <h2 class="mb-4">🚀 Student Placements</h2>
    <h4 class="text-white mb-4">Available Placement Opportunities</h4>

    <div class="row justify-content-center">
        <?php while ($row = $placements_result->fetch_assoc()) { ?>
            <div class="col-md-5 mb-3">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($row['company_name']); ?></h5>
                        <p><strong>Role:</strong> <?= htmlspecialchars($row['job_role']); ?></p>
                        <p><strong>Skills Required:</strong> <?= nl2br(htmlspecialchars($row['skills'])); ?></p>
                        <a href="<?= htmlspecialchars($row['apply_link']); ?>" class="btn apply-btn" target="_blank">Apply Now</a>
                    </div>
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
