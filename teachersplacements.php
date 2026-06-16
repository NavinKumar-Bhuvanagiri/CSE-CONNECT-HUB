<?php
$servername = "localhost";
$username = "root";
$password = "navin"; // Your MySQL password
$database = "placement_system"; // Database name

// Connect to the database
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle Form Submission (Add Job)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_job'])) {
    $company_name = $_POST['company_name'];
    $job_role = $_POST['job_role'];
    $skills = $_POST['skills'];
    $apply_link = $_POST['apply_link'];

    // Use Prepared Statement to prevent SQL Injection
    $stmt = $conn->prepare("INSERT INTO placements (company_name, job_role, skills, apply_link) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $company_name, $job_role, $skills, $apply_link);

    if ($stmt->execute()) {
        echo "<script>alert('Job posting added successfully!');</script>";
    } else {
        echo "<script>alert('Error: " . $stmt->error . "');</script>";
    }

    $stmt->close();
}

// Handle Delete Request
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_job'])) {
    $delete_id = $_POST['delete_id'];

    // Delete the job posting using a prepared statement
    $stmt = $conn->prepare("DELETE FROM placements WHERE id = ?");
    $stmt->bind_param("i", $delete_id);

    if ($stmt->execute()) {
        echo "<script>alert('Job posting deleted successfully!'); window.location.href='';</script>";
    } else {
        echo "<script>alert('Error: " . $stmt->error . "');</script>";
    }

    $stmt->close();
}

// Fetch all placements from the database
$result = $conn->query("SELECT * FROM placements ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Placement Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: white;
            color: black;
        }
        .container {
            max-width: 900px;
            margin-top: 50px;
        }
        .card {
            margin-bottom: 15px;
        }
        .delete-btn {
            margin-top: 10px;
            width: 100%;
        }
    </style>
</head>
<body>

<div class="container">
    <h2 class="text-center mb-4">Teacher Placement Portal</h2>

    <!-- Placement Form -->
    <h4>Add New Job Posting</h4>
    <form action="" method="POST" class="mb-4">
        <input type="hidden" name="add_job" value="1">
        <div class="mb-3">
            <label for="company_name" class="form-label">Company Name</label>
            <input type="text" name="company_name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="job_role" class="form-label">Job Role</label>
            <input type="text" name="job_role" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="skills" class="form-label">Required Skills</label>
            <textarea name="skills" class="form-control" required></textarea>
        </div>
        <div class="mb-3">
            <label for="apply_link" class="form-label">Apply Link</label>
            <input type="url" name="apply_link" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Add Job Posting</button>
    </form>

    <!-- Display Job Postings -->
    <h4>Current Job Postings</h4>
    <div class="row">
        <?php while ($row = $result->fetch_assoc()) { ?>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($row['company_name']); ?></h5>
                        <h6 class="card-subtitle mb-2 text-muted"><?= htmlspecialchars($row['job_role']); ?></h6>
                        <p class="card-text"><strong>Skills:</strong> <?= nl2br(htmlspecialchars($row['skills'])); ?></p>
                        <a href="<?= htmlspecialchars($row['apply_link']); ?>" class="btn btn-info" target="_blank">Apply Now</a>

                        <!-- Delete Button -->
                        <form action="" method="POST">
                            <input type="hidden" name="delete_job" value="1">
                            <input type="hidden" name="delete_id" value="<?= $row['id']; ?>">
                            <button type="submit" class="btn btn-danger delete-btn">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php $conn->close(); ?>
