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

// Fetch students and scores for the selected year
if (isset($_POST['fetch_scores'])) {
    $year = $_POST['year'];
    $allowed_years = ['1', '2', '3', '4'];  // Valid years
    
    // Ensure valid year is selected
    if (in_array($year, $allowed_years)) {
        // Correct table name generation for each year
        switch ($year) {
            case '1':
                $table = "sow1st";
                break;
            case '2':
                $table = "sow2nd";
                break;
            case '3':
                $table = "sow3rd";
                break;
            case '4':
                $table = "sow4th";
                break;
            default:
                $table = ''; // Invalid case
                break;
        }

        // Fetch students sorted by scores (highest to lowest)
        if ($table != '') {
            $result = $conn->query("SELECT * FROM `$table` ORDER BY score DESC");
            if ($result) {
                while ($row = $result->fetch_assoc()) {
                    $students[] = $row;
                }
            }
        }
    } else {
        echo "<script>alert('Invalid Year selected!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Student Marks</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="text-center mb-4">View Student Marks</h2>

    <form method="POST" class="text-center mb-4">
        <label for="year">Select Year:</label>
        <select name="year" class="form-select d-inline-block w-auto mx-2" required>
            <option value="">--Select--</option>
            <option value="1" <?= ($year == '1') ? 'selected' : '' ?>>1st Year</option>
            <option value="2" <?= ($year == '2') ? 'selected' : '' ?>>2nd Year</option>
            <option value="3" <?= ($year == '3') ? 'selected' : '' ?>>3rd Year</option>
            <option value="4" <?= ($year == '4') ? 'selected' : '' ?>>4th Year</option>
        </select>
        <button type="submit" name="fetch_scores" class="btn btn-primary">Fetch Scores</button>
        <a href="sow.html"><p>home</p></a>
    </form>

    <?php if (!empty($students)): ?>
    <h3 class="text-center mb-4">Scores for Year <?= $year ?>:</h3>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Student Name</th>
                <th>Score</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($students as $stu): ?>
            <tr>
                <td><?= htmlspecialchars($stu['student_name']) ?></td>
                <td><?= htmlspecialchars($stu['score']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

</body>
</html>
