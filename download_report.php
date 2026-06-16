<?php
$servername = "localhost";
$username = "root";
$password = "navin";
$database = "attendance";

// Create a connection
$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle CSV download request
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['year']) && isset($_POST['month'])) {
    $year_table = $_POST['year'] . "attendance";  // Example: 1styearattendance
    $month = $_POST['month'];
    
    // Get the number of days in the selected month
    $year = date("Y"); // Current year
    $days_in_month = cal_days_in_month(CAL_GREGORIAN, $month, $year);

    // Set headers for CSV download
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="attendance_report.csv"');
    header("Pragma: no-cache");
    header("Expires: 0");

    $output = fopen('php://output', 'w');
    if (!$output) {
        die("Unable to open output stream.");
    }

    // Generate the header row (Roll No, Name, then dates of the selected month)
    $header = ["Roll Number", "Name"];
    for ($day = 1; $day <= $days_in_month; $day++) {
        $header[] = "$day-" . date("M", mktime(0, 0, 0, $month, 1)); // e.g., 1-Mar, 2-Mar...
    }
    fputcsv($output, $header, ",", '"', "\\");

    // Get unique student list
    $students = [];
    $query = "SELECT DISTINCT roll_number, name FROM `$year_table`";
    $result = $conn->query($query);
    while ($row = $result->fetch_assoc()) {
        $students[$row['roll_number']] = ['name' => $row['name'], 'attendance' => array_fill(1, $days_in_month, "-")];
    }

    // Fetch attendance data
    $stmt = $conn->prepare("SELECT roll_number, DATE(date) AS date, status FROM `$year_table` WHERE MONTH(date) = ?");
    $stmt->bind_param("i", $month);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $day = (int)date("j", strtotime($row['date'])); // Extract day from date
        $students[$row['roll_number']]['attendance'][$day] = ($row['status'] === "Present") ? "P" : "A";
    }

    // Write student attendance data to CSV
    foreach ($students as $roll_number => $data) {
        $row = [$roll_number, $data['name']];
        for ($day = 1; $day <= $days_in_month; $day++) {
            $row[] = $data['attendance'][$day];
        }
        fputcsv($output, $row, ",", '"', "\\");
    }

    fclose($output);
    $stmt->close();
    $conn->close();
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Download Attendance Report</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #ffe6e6, #d4fc79);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card {
            border-radius: 15px;
            transition: transform 0.3s ease;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }
        .card:hover {
            transform: scale(1.05);
        }
        .btn-custom {
            background: #ff6f61;
            color: #fff;
            border: none;
        }
        .btn-custom:hover {
            background: #ff3d3d;
        }
    </style>
</head>
<body>

<div class="container text-center">
    <h2 class="mb-4 text-white fw-bold">Download Attendance Report</h2>
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card p-4">
                <h5 class="fw-bold">Select Year & Month</h5>
                <form action="" method="post">
                    <div class="mb-3">
                        <label for="year" class="form-label">Select Year</label>
                        <select class="form-select" name="year" id="year" required>
                            <option value="1styear">1st Year</option>
                            <option value="2ndyear">2nd Year</option>
                            <option value="3rdyear">3rd Year</option>
                            <option value="4thyear">4th Year</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="month" class="form-label">Select Month</label>
                        <select class="form-select" name="month" id="month" required>
                            <option value="1">January</option>
                            <option value="2">February</option>
                            <option value="3">March</option>
                            <option value="4">April</option>
                            <option value="5">May</option>
                            <option value="6">June</option>
                            <option value="7">July</option>
                            <option value="8">August</option>
                            <option value="9">September</option>
                            <option value="10">October</option>
                            <option value="11">November</option>
                            <option value="12">December</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-custom w-100">Download CSV</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
