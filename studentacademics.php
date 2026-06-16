<?php
$servername = "localhost";
$username = "root";
$password = "navin";
$dbname = "academics";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$whereClause = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $year = $_POST["year"];
    $subject = $_POST["subject"];
    $whereClause = "WHERE year='$year' AND subject='$subject'";
}

$sql = "SELECT * FROM drive_links $whereClause";
$result = $conn->query($sql);
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Study Materials</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script>
        function updateSubjects() {
            var year = document.getElementById("year").value;
            var subjectSelect = document.getElementById("subject");
            subjectSelect.innerHTML = "";

            var subjects = {
                "1st": ["Mathematics", "Programming in C", "Physics", "Chemistry", "Basic Electrical Engineering"],
                "2nd": ["Data Structures", "Database Management Systems", "Digital Electronics", "Object-Oriented Programming", "Computer Networks"],
                "3rd": ["Operating Systems", "Software Engineering", "Web Technologies", "Artificial Intelligence", "Computer Organization"],
                "4th": ["Machine Learning", "Cloud Computing", "Cybersecurity", "Big Data Analytics", "Blockchain Technology"]
            };

            if (year in subjects) {
                subjects[year].forEach(function(subject) {
                    var option = document.createElement("option");
                    option.value = subject;
                    option.textContent = subject;
                    subjectSelect.appendChild(option);
                });
            }
        }
    </script>
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow p-4">
            <h2 class="text-center mb-4">View Study Materials</h2>
            <form method="POST" action="">
                <div class="row mb-3">
                    <div class="col-md-3">
                        <label class="form-label">Select Year</label>
                        <select id="year" name="year" class="form-control" required onchange="updateSubjects()">
                            <option value="">-- Select Year --</option>
                            <option value="1st">1st Year</option>
                            <option value="2nd">2nd Year</option>
                            <option value="3rd">3rd Year</option>
                            <option value="4th">4th Year</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Select Subject</label>
                        <select id="subject" name="subject" class="form-control" required>
                            <option value="">-- Select Subject --</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">Search</button>
                    </div>
                </div>
            </form>
            <table class="table table-striped table-bordered text-center mt-3">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Year</th>
                        <th>Subject</th>
                        <th>Drive Link</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo $row['name']; ?></td>
                            <td><?php echo $row['year']; ?></td>
                            <td><?php echo $row['subject']; ?></td>
                            <td><a href="<?php echo $row['link']; ?>" target="_blank" class="btn btn-info btn-sm">View File</a></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
