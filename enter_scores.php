<?php
$host = "localhost";
$user = "root";
$password = "navin";
$dbname = "sow";

// Connect to the database
$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$year = '';
$students = [];

// Handle year selection and fetch students
if (isset($_POST['fetch_students'])) {
    $year = $_POST['year'];
    $allowed_years = ['1', '2', '3', '4'];  // Valid years
    
    // Ensure valid year is selected
    if (in_array($year, $allowed_years)) {
        // Correct table name generation
        if ($year == '1') {
            $table = "sow1st";
        } elseif ($year == '2') {
            $table = "sow2nd";
        } elseif ($year == '3') {
            $table = "sow3rd";
        } elseif ($year == '4') {
            $table = "sow4th";
        }

        // Fetch students from the selected year table
        $result = $conn->query("SELECT * FROM `$table`");
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $students[] = $row;
            }
        }
    } else {
        echo "<script>alert('Invalid Year selected!');</script>";
    }
}

// Handle score submission
if (isset($_POST['submit_scores'])) {
    $year = $_POST['year'];
    $allowed_years = ['1', '2', '3', '4'];

    if (in_array($year, $allowed_years)) {
        if ($year == '1') {
            $table = "sow1st";
        } elseif ($year == '2') {
            $table = "sow2nd";
        } elseif ($year == '3') {
            $table = "sow3rd";
        } elseif ($year == '4') {
            $table = "sow4th";
        }

        // Update the scores for each student
        foreach ($_POST['scores'] as $id => $score) {
            if (is_numeric($score) && $score !== '') {
                $score = intval($score);
                $id = intval($id);
                $stmt = $conn->prepare("UPDATE `$table` SET score = score + ? WHERE id = ?");
                $stmt->bind_param("ii", $score, $id);
                $stmt->execute();
                $stmt->close();
            }
        }
        echo "<script>alert('Scores updated successfully!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student of the Week - Score Entry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="text-center mb-4">Student of the Week - Score Entry</h2>

    <form method="POST" class="text-center mb-4">
        <label for="year">Select Year:</label>
        <select name="year" class="form-select d-inline-block w-auto mx-2" required>
            <option value="">--Select--</option>
            <option value="1" <?= ($year == '1') ? 'selected' : '' ?>>1st Year</option>
            <option value="2" <?= ($year == '2') ? 'selected' : '' ?>>2nd Year</option>
            <option value="3" <?= ($year == '3') ? 'selected' : '' ?>>3rd Year</option>
            <option value="4" <?= ($year == '4') ? 'selected' : '' ?>>4th Year</option>
        </select>
        <button type="submit" name="fetch_students" class="btn btn-primary">Fetch Students</button>
        <a href="sow.html"><p>home</p></a>
    </form>

    <?php if (!empty($students)): ?>
    <form method="POST">
        <input type="hidden" name="year" value="<?= htmlspecialchars($year) ?>">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Student Name</th>
                    <th>Current Score</th>
                    <th>Add Score</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($students as $stu): ?>
                <tr>
                    <td><?= htmlspecialchars($stu['student_name']) ?></td>
                    <td><?= htmlspecialchars($stu['score']) ?></td>
                    <td>
                        <input type="number" name="scores[<?= $stu['id'] ?>]" class="form-control" placeholder="Optional score">
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <div class="text-center">
            <button type="submit" name="submit_scores" class="btn btn-success">Submit Scores</button>
        </div>
    </form>
    <?php endif; ?>
</div>

</body>
</html>
