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

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $resume_link = $_POST['resume_link'];

    $sql = "INSERT INTO resume (title, resume_link) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $title, $resume_link);

    if ($stmt->execute()) {
        echo "<script>alert('Resume link added successfully!');</script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

// Fetch resumes
$resumes = $conn->query("SELECT * FROM resume ORDER BY id DESC");
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Resume Upload</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center">Upload Resume Links</h2>
        <form method="POST" class="mb-4">
            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Resume Link</label>
                <input type="url" name="resume_link" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Upload</button>
        </form>

        <h3 class="text-center">Uploaded Resumes</h3>
        <div class="row">
            <?php while ($row = $resumes->fetch_assoc()) { ?>
                <div class="col-md-6 mb-3">
                    <div class="card p-3">
                        <h5><?= htmlspecialchars($row['title']); ?></h5>
                        <a href="<?= htmlspecialchars($row['resume_link']); ?>" target="_blank" class="btn btn-success">View Resume</a>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</body>
</html>
