<?php
// PHP logic for inserting data into database
if ($_SERVER["REQUEST_METHOD"] == "POST") {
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

    $skill_title = $_POST['skill_title'];
    $type = $_POST['type'];
    $mode = $_POST['mode'];
    $duration = $_POST['duration'];
    $link = $_POST['link'];
    $description = $_POST['description'];

    $sql = "INSERT INTO skills (skill_title, type, mode, duration, link, description)
            VALUES ('$skill_title', '$type', '$mode', '$duration', '$link', '$description')";

    if ($conn->query($sql) === TRUE) {
        $success_message = "🎉 Skill shared successfully!";
    } else {
        $error_message = "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Share a Skill - Skill Swap</title>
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
        .container {
            margin-top: 60px;
            max-width: 600px;
            background: #ffffff;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }
        h1 {
            text-align: center;
            color: #d63384;
            margin-bottom: 30px;
        }
        .btn-primary {
            background-color: #d63384;
            border: none;
        }
        .btn-primary:hover {
            background-color: #c2185b;
        }
        .alert {
            margin-top: 20px;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Share Your Skill</h1>

    <?php if (!empty($success_message)): ?>
        <div class="alert alert-success"><?php echo $success_message; ?></div>
    <?php elseif (!empty($error_message)): ?>
        <div class="alert alert-danger"><?php echo $error_message; ?></div>
    <?php endif; ?>

    <form method="POST" action="share_skill.php">
        <div class="mb-3">
            <label for="skill_title" class="form-label">Skill Title</label>
            <input type="text" class="form-control" id="skill_title" name="skill_title" required>
        </div>

        <div class="mb-3">
            <label for="type" class="form-label">Type</label>
            <select class="form-select" id="type" name="type" required>
                <option value="">-- Select Type --</option>
                <option value="Certification">Certification</option>
                <option value="Internship">Internship</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="mode" class="form-label">Mode</label>
            <select class="form-select" id="mode" name="mode" required>
                <option value="">-- Select Mode --</option>
                <option value="Free">Free</option>
                <option value="Paid">Paid</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="duration" class="form-label">Duration</label>
            <input type="text" class="form-control" id="duration" name="duration" required>
        </div>

        <div class="mb-3">
            <label for="link" class="form-label">Link</label>
            <input type="url" class="form-control" id="link" name="link" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description" rows="4" required></textarea>
        </div>

        <button type="submit" class="btn btn-primary w-100">Share Skill</button>
    </form>
</div>

</body>
</html>
