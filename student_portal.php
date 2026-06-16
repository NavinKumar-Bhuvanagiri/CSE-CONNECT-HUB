<?php
$servername = "localhost";
$username = "root";
$password = "navin";
$database = "attendance";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$attendance_records = [];
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $year = $_POST['year'];
    $roll_number = $_POST['roll_number'];

    // Determine the attendance table based on the selected year
    $attendance_table = "";
    switch ($year) {
        case '1styear':
            $attendance_table = "1styearattendance";
            break;
        case '2ndyear':
            $attendance_table = "2ndyearattendance";
            break;
        case '3rdyear':
            $attendance_table = "3rdyearattendance";
            break;
        case '4thyear':
            $attendance_table = "4thyearattendance";
            break;
        default:
            $error = "Invalid year selected.";
    }

    if (empty($error)) {
        // Fetch attendance records for the given roll number
        $stmt = $conn->prepare("SELECT roll_number, date, status FROM `$attendance_table` WHERE roll_number = ?");
        $stmt->bind_param("s", $roll_number);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $attendance_records[] = $row;
            }
        } else {
            $error = "No attendance records found for Roll Number: $roll_number in $year.";
        }
        $stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Attendance Portal</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { background: #f8f9fa; }
        .container { margin-top: 50px; }
        .card { box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); border-radius: 10px; }
        .btn-custom { background: #007bff; color: white; }
        .btn-custom:hover { background: #0056b3; }
    </style>
</head>
<body>

<div class="container">
    <h2 class="text-center mb-4">Student Attendance Portal</h2>

    <div class="card p-4 mb-4">
        <form method="POST" action="">
            <div class="mb-3">
                <label for="year" class="form-label">Select Year:</label>
                <select name="year" id="year" class="form-select" required>
                    <option value="">--Select Year--</option>
                    <option value="1styear" <?= isset($year) && $year == "1styear" ? "selected" : "" ?>>1st Year</option>
                    <option value="2ndyear" <?= isset($year) && $year == "2ndyear" ? "selected" : "" ?>>2nd Year</option>
                    <option value="3rdyear" <?= isset($year) && $year == "3rdyear" ? "selected" : "" ?>>3rd Year</option>
                    <option value="4thyear" <?= isset($year) && $year == "4thyear" ? "selected" : "" ?>>4th Year</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="roll_number" class="form-label">Roll Number:</label>
                <input type="text" name="roll_number" id="roll_number" class="form-control" value="<?= isset($roll_number) ? htmlspecialchars($roll_number) : '' ?>" required>
            </div>
            <button type="submit" class="btn btn-custom">View Attendance</button>
        </form>
    </div>

    <?php if (!empty($attendance_records)): ?>
        <div class="card p-4">
            <h4>Attendance Records for Roll Number: <?= htmlspecialchars($roll_number) ?></h4>
            <table class="table table-bordered mt-3">
                <thead class="table-dark">
                    <tr>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($attendance_records as $record): ?>
                        <tr>
                            <td><?= htmlspecialchars($record['date']) ?></td>
                            <td><?= htmlspecialchars($record['status']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php elseif (!empty($error)): ?>
        <div class="alert alert-danger mt-4"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
</div>

</body>
</html>
