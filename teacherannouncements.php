<?php
$servername = "localhost";
$username = "root";
$password = "navin"; // Your provided MySQL password
$database = "events";

// Connect to the database
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle Announcement Submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $announcement_date = date('Y-m-d');

    // Insert Data into Database
    $sql = "INSERT INTO announcements_table (title, description, announcement_date) VALUES ('$title', '$description', '$announcement_date')";
    $conn->query($sql);
}

// Handle Announcement Deletion
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM announcements_table WHERE id=$id");
}

// Fetch Announcements
$result = $conn->query("SELECT * FROM announcements_table ORDER BY announcement_date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Announcements</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #ffebf0; /* Light Pink Background */
            color: black;
        }
        .container {
            max-width: 800px;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .btn-danger {
            font-size: 14px;
            padding: 5px 10px;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <h2 class="text-center">Manage Announcements</h2>

    <!-- Announcement Form -->
    <form action="" method="POST" class="mb-4">
        <div class="mb-3">
            <label class="form-label">Announcement Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary w-100">Add Announcement</button>
    </form>

    <!-- Announcements List -->
    <h4 class="mb-3">Recent Announcements</h4>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Title</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?= $row['title']; ?></td>
                    <td><?= $row['announcement_date']; ?></td>
                    <td>
                        <a href="?delete=<?= $row['id']; ?>" class="btn btn-danger">Delete</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

    <a href="index.php" class="btn btn-secondary w-100 mt-3">Back to Dashboard</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
