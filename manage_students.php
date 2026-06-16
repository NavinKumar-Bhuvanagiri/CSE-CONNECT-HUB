<?php
$servername = "localhost";
$username = "root";
$password = "navin";
$database = "attendance";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$year_table = isset($_POST['year']) ? $_POST['year'] : "1styear";

// Handle Adding Students
if (isset($_POST['add_students'])) {
    $count = $_POST['student_count'];
    for ($i = 0; $i < $count; $i++) {
        $roll = $_POST["roll_number"][$i];
        $name = $_POST["name"][$i];
        $sql = "INSERT INTO `$year_table` (roll_number, name) VALUES ('$roll', '$name')";
        $conn->query($sql);
    }
}

// Handle Removing Student
if (isset($_POST['remove_student'])) {
    $roll_to_remove = $_POST['roll_remove'];

    // Delete the student
    $sql = "DELETE FROM `$year_table` WHERE roll_number = '$roll_to_remove'";
    $conn->query($sql);

    // Reset sno numbering
    $conn->query("SET @count = 0");
    $conn->query("UPDATE `$year_table` SET sno = @count:= @count + 1");
    $conn->query("ALTER TABLE `$year_table` AUTO_INCREMENT = 1");
}

// Fetch Students
$students = $conn->query("SELECT * FROM `$year_table` ORDER BY sno ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Students</title>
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
    <h2 class="text-center mb-4">Manage Students</h2>

    <!-- Select Year -->
    <form method="POST" class="mb-3">
        <label>Select Year:</label>
        <select name="year" class="form-select w-50 d-inline" required>
            <option value="1styear">1st Year</option>
            <option value="2ndyear">2nd Year</option>
            <option value="3rdyear">3rd Year</option>
            <option value="4thyear">4th Year</option>
        </select>
        <button type="submit" class="btn btn-custom">Load</button>
    </form>

    <!-- Add Students -->
    <form method="POST" class="card p-3 mb-4">
        <input type="hidden" name="year" value="<?php echo $year_table; ?>">
        <label>Number of Students to Add:</label>
        <select name="student_count" class="form-select w-25 d-inline" id="student_count">
            <option value="1">1</option>
            <option value="10">10</option>
            <option value="50">50</option>
        </select>
        <button type="button" class="btn btn-success" onclick="generateFields()">Generate Fields</button>

        <div id="student_fields" class="mt-3"></div>

        <button type="submit" name="add_students" class="btn btn-custom mt-3">Add Students</button>
    </form>

    <!-- Remove Student -->
    <form method="POST" class="card p-3 mb-4">
        <input type="hidden" name="year" value="<?php echo $year_table; ?>">
        <label>Remove Student (Enter Roll Number):</label>
        <input type="text" name="roll_remove" class="form-control w-50 d-inline" required>
        <button type="submit" name="remove_student" class="btn btn-danger">Remove</button>
    </form>

    <!-- Display Student List -->
    <div class="card p-3">
        <h4>Students List (<?php echo ucfirst($year_table); ?>)</h4>
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>S.No</th>
                    <th>Roll Number</th>
                    <th>Name</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $students->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['sno']; ?></td>
                        <td><?php echo $row['roll_number']; ?></td>
                        <td><?php echo $row['name']; ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function generateFields() {
    let count = document.getElementById("student_count").value;
    let fieldsDiv = document.getElementById("student_fields");
    fieldsDiv.innerHTML = "";
    
    for (let i = 0; i < count; i++) {
        fieldsDiv.innerHTML += `
            <div class="row mb-2">
                <div class="col-md-5">
                    <input type="text" name="roll_number[]" class="form-control" placeholder="Roll Number" required>
                </div>
                <div class="col-md-5">
                    <input type="text" name="name[]" class="form-control" placeholder="Student Name" required>
                </div>
            </div>
        `;
    }
}
</script>

</body>
</html>
<?php $conn->close(); ?>
