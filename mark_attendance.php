<?php
$servername = "localhost";
$username = "root";
$password = "navin";
$database = "attendance";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Default Year & Date
$year_table = isset($_POST['year']) ? $_POST['year'] : "1styear";
$attendance_table = $year_table . "attendance";
$date = isset($_POST['date']) ? $_POST['date'] : date('Y-m-d');

// Fetch Students
$students = $conn->query("SELECT * FROM `$year_table`");

// Handle Attendance Submission
if (isset($_POST['submit_attendance'])) {
    foreach ($_POST['attendance'] as $roll => $status) {
        $sql = "INSERT INTO `$attendance_table` (roll_number, name, date, status)
                VALUES ('$roll', (SELECT name FROM `$year_table` WHERE roll_number='$roll'), '$date', '$status')
                ON DUPLICATE KEY UPDATE status='$status'";
        $conn->query($sql);
    }
    echo "<script>alert('Attendance Saved Successfully!');</script>";
}

// Fetch Existing Attendance for Selected Date
$attendance_data = [];
$existing = $conn->query("SELECT roll_number, status FROM `$attendance_table` WHERE date = '$date'");
while ($row = $existing->fetch_assoc()) {
    $attendance_data[$row['roll_number']] = $row['status'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mark Attendance</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { background: #f8f9fa; }
        .container { margin-top: 20px; }
        .card { box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); border-radius: 10px; }
        .btn-custom { background: #007bff; color: white; }
        .btn-custom:hover { background: #0056b3; }
    </style>
</head>
<body>

<div class="container">
    <h2 class="text-center mb-4">Mark Attendance</h2>

    <!-- Select Year and Date -->
    <form method="POST" class="mb-3">
        <label>Select Year:</label>
        <select name="year" class="form-select w-25 d-inline" required>
            <option value="1styear" <?= $year_table == "1styear" ? "selected" : "" ?>>1st Year</option>
            <option value="2ndyear" <?= $year_table == "2ndyear" ? "selected" : "" ?>>2nd Year</option>
            <option value="3rdyear" <?= $year_table == "3rdyear" ? "selected" : "" ?>>3rd Year</option>
            <option value="4thyear" <?= $year_table == "4thyear" ? "selected" : "" ?>>4th Year</option>
        </select>

        <label class="ms-3">Select Date:</label>
        <input type="date" name="date" class="form-control w-25 d-inline" value="<?= $date ?>" required>

        <button type="submit" class="btn btn-custom ms-3">Load Students</button>
    </form>

    <!-- Attendance Form -->
    <form method="POST" class="card p-3 mb-4">
        <input type="hidden" name="year" value="<?= $year_table; ?>">
        <input type="hidden" name="date" value="<?= $date; ?>">
        
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Roll Number</th>
                    <th>Name</th>
                    <th>Attendance</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $students->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['roll_number']; ?></td>
                        <td><?= $row['name']; ?></td>
                        <td>
                            <input type="radio" name="attendance[<?= $row['roll_number']; ?>]" value="Present"
                                <?= (isset($attendance_data[$row['roll_number']]) && $attendance_data[$row['roll_number']] == 'Present') ? 'checked' : ''; ?> required> Present
                            <input type="radio" name="attendance[<?= $row['roll_number']; ?>]" value="Absent"
                                <?= (isset($attendance_data[$row['roll_number']]) && $attendance_data[$row['roll_number']] == 'Absent') ? 'checked' : ''; ?> required> Absent
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <button type="submit" name="submit_attendance" class="btn btn-custom mt-3">Save Attendance</button>
    </form>

    

</body>
</html>
<?php $conn->close(); ?>
