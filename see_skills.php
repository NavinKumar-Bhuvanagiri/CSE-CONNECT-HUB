<?php
$servername = "localhost";
$username = "root";
$password = "navin";
$dbname = "skill_swap";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM skills ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>See All Skills - Skill Swap</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css"
    rel="stylesheet"
  />
  <style>
    body {
        background-color: #ffe6f0;
        font-family: 'Segoe UI', sans-serif;
    }
    .heading {
        text-align: center;
        margin-top: 40px;
        color: #d63384;
        font-weight: bold;
    }
    .card {
        margin-bottom: 30px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        border-radius: 12px;
        border: none;
    }
    .card-title {
        color: #d63384;
        font-size: 1.3rem;
        font-weight: bold;
    }
    .card-body {
        background-color: #fff;
        border-radius: 12px;
    }
    .btn-link {
        color: #0d6efd;
        text-decoration: none;
    }
    .btn-link:hover {
        text-decoration: underline;
    }
  </style>
</head>
<body>

<div class="container mt-4">
    <h2 class="heading">Explore Shared Certifications & Internships</h2>

    <div class="row mt-5">
        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($row['skill_title']) ?></h5>
                            <p><strong>Type:</strong> <?= $row['type'] ?></p>
                            <p><strong>Mode:</strong> <?= $row['mode'] ?></p>
                            <p><strong>Duration:</strong> <?= $row['duration'] ?></p>
                            <p><strong>Description:</strong><br><?= nl2br(htmlspecialchars($row['description'])) ?></p>
                            <a class="btn btn-link" href="<?= htmlspecialchars($row['link']) ?>" target="_blank">🔗 Visit Link</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="text-center">No skills shared yet.</p>
        <?php endif; ?>
    </div>
</div>

</body>
</html>

<?php $conn->close(); ?>
