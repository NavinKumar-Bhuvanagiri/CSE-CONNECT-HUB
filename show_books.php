<?php
$servername = "localhost";
$username = "root";
$password = "navin";
$dbname = "library";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle book deletion
if (isset($_POST['delete'])) {
    $book_id = $_POST['book_id'];
    $delete_sql = "DELETE FROM books WHERE id = $book_id";
    if ($conn->query($delete_sql) === TRUE) {
        echo "<script>alert('Book deleted successfully!'); window.location.href='show_books.php';</script>";
    } else {
        echo "Error deleting record: " . $conn->error;
    }
}

// Handle search query
$search_query = "";
if (isset($_GET['search'])) {
    $search_query = $_GET['search'];
    $sql = "SELECT * FROM books WHERE book_name LIKE '%$search_query%' OR author_name LIKE '%$search_query%' OR category LIKE '%$search_query%'";
} else {
    $sql = "SELECT * FROM books";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Show Books</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body {
            background-color: pink;
        }
        .container {
            max-width: 800px;
            margin-top: 50px;
        }
        .table-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
        }
        .search-box {
            width: 100%;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="table-container">
        <h2 class="text-center mb-4">Library Books</h2>
        
        <form method="GET" action="show_books.php" class="mb-3">
            <input type="text" name="search" id="searchInput" class="form-control search-box" placeholder="Search books by name, author, or category..." value="<?php echo htmlspecialchars($search_query); ?>" list="bookHints">
            <datalist id="bookHints"></datalist>
        </form>

        <table class="table table-bordered text-center">
            <thead class="table-dark">
                <tr>
                    <th>Book Name</th>
                    <th>Author</th>
                    <th>Category</th>
                    <th>Copies</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>
                                <td>{$row['book_name']}</td>
                                <td>{$row['author_name']}</td>
                                <td>{$row['category']}</td>
                                <td>{$row['copies']}</td>
                                <td>
                                    <form method='POST' action='show_books.php' onsubmit='return confirm(\"Are you sure you want to delete this book?\");'>
                                        <input type='hidden' name='book_id' value='{$row['id']}'>
                                        <button type='submit' name='delete' class='btn btn-danger btn-sm'>Delete</button>
                                    </form>
                                </td>
                            </tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>No books found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    // Fetch book suggestions for search hints (Book Name, Author, Category)
    $(document).ready(function() {
        $("#searchInput").on("input", function() {
            var query = $(this).val();
            if (query.length > 0) {
                $.ajax({
                    url: "show_books.php?action=search_hints",
                    method: "GET",
                    data: { q: query },
                    success: function(data) {
                        $("#bookHints").html(data);
                    }
                });
            }
        });
    });
</script>

</body>
</html>

<?php
// Search hints feature
if (isset($_GET['action']) && $_GET['action'] == "search_hints" && isset($_GET['q'])) {
    $search = $_GET['q'];
    $hint_sql = "SELECT DISTINCT book_name, author_name, category FROM books 
                 WHERE book_name LIKE '%$search%' 
                 OR author_name LIKE '%$search%' 
                 OR category LIKE '%$search%'
                 LIMIT 5";

    $hint_result = $conn->query($hint_sql);
    while ($row = $hint_result->fetch_assoc()) {
        echo "<option value='" . $row['book_name'] . "'>Book: " . $row['book_name'] . "</option>";
        echo "<option value='" . $row['author_name'] . "'>Author: " . $row['author_name'] . "</option>";
        echo "<option value='" . $row['category'] . "'>Category: " . $row['category'] . "</option>";
    }
    exit();
}

$conn->close();
?>
