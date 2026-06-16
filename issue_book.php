<?php
$servername = "localhost";
$username = "root";
$password = "navin";
$dbname = "library";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch available books (copies > 0)
$availableBooks = $conn->query("SELECT book_name FROM books WHERE copies > 0");

// Handle Book Issue
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["issue_book"])) {
    $student_name = $_POST["student_name"];
    $year = $_POST["year"];
    $roll_number = $_POST["roll_number"];
    $book_name = $_POST["book_name"];

    // Check book availability
    $checkBook = $conn->query("SELECT * FROM books WHERE book_name = '$book_name'");
    if ($checkBook->num_rows > 0) {
        $book = $checkBook->fetch_assoc();
        if ($book["copies"] > 0) {
            // Issue Book
            $conn->query("INSERT INTO issued_books (student_name, year, roll_number, book_name) VALUES ('$student_name', '$year', '$roll_number', '$book_name')");

            // Decrease Book Count
            $conn->query("UPDATE books SET copies = copies - 1 WHERE book_name = '$book_name'");
            echo "<script>alert('Book Issued Successfully!'); window.location.href='issue_book.php';</script>";
        } else {
            echo "<script>alert('Book is Unavailable!');</script>";
        }
    } else {
        echo "<script>alert('Book Not Found!');</script>";
    }
}

// Handle Book Return (Delete Entry & Increase Count)
if (isset($_GET["delete_id"])) {
    $delete_id = $_GET["delete_id"];
    
    // Get the book name before deleting
    $getBook = $conn->query("SELECT book_name FROM issued_books WHERE id = $delete_id");
    if ($getBook->num_rows > 0) {
        $book = $getBook->fetch_assoc();
        $book_name = $book["book_name"];
        
        // Delete issued book entry
        $conn->query("DELETE FROM issued_books WHERE id = $delete_id");

        // Increase Book Count
        $conn->query("UPDATE books SET copies = copies + 1 WHERE book_name = '$book_name'");
        echo "<script>alert('Book Returned Successfully!'); window.location.href='issue_book.php';</script>";
    }
}

// Fetch Issued Books
$issuedBooks = $conn->query("SELECT * FROM issued_books");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Issue Books</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-light">
    <a href="teacherlibdashboard.html">home</a>
    <div class="container mt-5">
        <div class="card shadow p-4">
            <h2 class="text-center mb-4">Issue a Book</h2>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Student Name</label>
                    <input type="text" name="student_name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Year</label>
                    <input type="number" name="year" class="form-control" required min="1" max="4">
                </div>
                <div class="mb-3">
                    <label class="form-label">Roll Number</label>
                    <input type="text" name="roll_number" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Book Name</label>
                    <select name="book_name" id="bookDropdown" class="form-select mt-2" required>
                        <option value="">Select a Book</option>
                        <?php while ($row = $availableBooks->fetch_assoc()) { ?>
                            <option value="<?php echo $row['book_name']; ?>"><?php echo $row['book_name']; ?></option>
                        <?php } ?>
                    </select>
                </div>
                <button type="submit" name="issue_book" class="btn btn-primary w-100">Issue Book</button>
            </form>
        </div>

        <div class="card shadow p-4 mt-5">
            <h2 class="text-center mb-4">Issued Books</h2>
            <table class="table table-bordered text-center">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Student Name</th>
                        <th>Year</th>
                        <th>Roll Number</th>
                        <th>Book Name</th>
                        <th>Issue Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $issuedBooks->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo $row['student_name']; ?></td>
                            <td><?php echo $row['year']; ?></td>
                            <td><?php echo $row['roll_number']; ?></td>
                            <td><?php echo $row['book_name']; ?></td>
                            <td><?php echo $row['issue_date']; ?></td>
                            <td>
                                <a href="?delete_id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm">Return Book</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        $(document).ready(function () {
            $("#searchBook").on("keyup", function () {
                var value = $(this).val().toLowerCase();
                $("#bookDropdown option").filter(function () {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
                });
            });
        });
    </script>
</body>
</html>

<?php $conn->close(); ?>
