<?php
$servername = "localhost";
$username = "root";
$password = "navin";
$dbname = "academics";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $year = $_POST["year"];
    $subject = $_POST["subject"];
    $drive_link = $_POST["drive_link"];

    $sql = "INSERT INTO drive_links (name, year, subject, link) VALUES ('$name', '$year', '$subject', '$drive_link')";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Drive link uploaded successfully!');</script>";
    } else {
        echo "<script>alert('Error: " . $sql . "<br>" . $conn->error . "');</script>";
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Drive Link</title>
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
            <h2 class="text-center mb-4">Upload Drive Link</h2>
            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label">Submission</label>
                    <input type="text" name="name" class="form-control" placeholder="Enter material" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Select Year</label>
                    <select id="year" name="year" class="form-control" required onchange="updateSubjects()">
                        <option value="">-- Select Year --</option>
                        <option value="1st">1st Year</option>
                        <option value="2nd">2nd Year</option>
                        <option value="3rd">3rd Year</option>
                        <option value="4th">4th Year</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Select Subject</label>
                    <select id="subject" name="subject" class="form-control" required>
                        <option value="">-- Select Subject --</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Google Drive Link</label>
                    <input type="url" name="drive_link" class="form-control" placeholder="Enter Google Drive link" required>
                </div>
                <div class="text-center">
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
