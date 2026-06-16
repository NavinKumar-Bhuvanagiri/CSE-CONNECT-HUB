<?php
$servername = "localhost";
$username = "root";
$password = "navin";
$dbname = "library";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all books safely
$books = $conn->query("SELECT book_name, author_name, category, copies FROM books");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Books</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow p-4">
            <h2 class="text-center mb-4">Library Books</h2>
            <input type="text" id="searchBook" class="form-control mb-3" placeholder="Search book, author, or category...">
            
            <table class="table table-bordered text-center">
                <thead class="table-dark">
                    <tr>
                        <th>Book Name</th>
                        <th>Author</th>
                        <th>Category</th>
                        <th>Copies Available</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="bookTable">
                    <?php while ($row = $books->fetch_assoc()) { 
                        // Ensure the correct column names are used
                        $bookName = isset($row['book_name']) ? $row['book_name'] : "Unknown";
                        $authorName = isset($row['author_name']) ? $row['author_name'] : "Unknown";
                        $category = isset($row['category']) ? $row['category'] : "Unknown";
                        $copies = isset($row['copies']) ? $row['copies'] : 0;
                    ?>
                        <tr>
                            <td><?php echo htmlspecialchars($bookName); ?></td>
                            <td><?php echo htmlspecialchars($authorName); ?></td>
                            <td><?php echo htmlspecialchars($category); ?></td>
                            <td><?php echo $copies; ?></td>
                            <td>
                                <?php if ($copies > 0) { ?>
                                    <span class="badge bg-success">Available</span>
                                <?php } else { ?>
                                    <span class="badge bg-danger">Not Available</span>
                                <?php } ?>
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
                $("#bookTable tr").filter(function () {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
                });
            });
        });
    </script>
</body>
</html>

<?php $conn->close(); ?>
