<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "navin";
$dbname = "reviews_db";  // Make sure this matches your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = ""; // Initialize a message variable to show success/error message

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the review input and sanitize it
    $review = mysqli_real_escape_string($conn, $_POST['review']);

    // Insert the review into the database
    $sql = "INSERT INTO reviews (review) VALUES ('$review')";
    
    if ($conn->query($sql) === TRUE) {
        // If the insert is successful, show the alert
        echo "<script>alert('Review submitted successfully!');</script>";
    } else {
        // If there's an error inserting the review
        echo "<script>alert('Error: " . $conn->error . "');</script>";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Write a Review</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">
    <h2 class="text-center mb-4">Write a Review</h2>

    <form action="studentreview.php" method="POST">
        <div class="mb-3">
            <label for="review" class="form-label">Your Review:</label>
            <textarea id="review" name="review" class="form-control" rows="4" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Submit Review</button>
    </form>
</div>

</body>
</html>
