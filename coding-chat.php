<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "navin";
$dbname = "clubs";  // Change this to your actual database name

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Determine if the user is a teacher or student (for simplicity, assuming this is hardcoded)
$current_user = "Teacher";  // Replace with actual user role logic from session or login system

// Insert message into chat
if (isset($_POST['submit_chat'])) {
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    $sender = $current_user;  // "Teacher" or "Student"
    $sender_type = ($sender == "Teacher") ? "Teacher" : "Student"; // Determine sender type
    $sql = "INSERT INTO coding_chat (sender_type, chat) VALUES ('$sender_type', '$message')";

    if ($conn->query($sql) === TRUE) {
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}

// Get all chat messages
$sql = "SELECT * FROM coding_chat ORDER BY id ASC";  // Order by id instead of timestamp
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coding Club - Chat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"> <!-- For Arrow Icon -->
    <style>
        body {
            background-color: #f8f9fa;
        }

        .chat-container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .message {
            padding: 10px 15px;
            border-radius: 20px;
            margin-bottom: 10px;
            max-width: 80%;
        }

        .message.our-message {
            background-color: #007bff;
            color: white;
            margin-left: auto;
            border-top-left-radius: 0;
        }

        .message.other-message {
            background-color: #e9ecef;
            color: black;
            margin-right: auto;
            border-top-right-radius: 0;
        }

        .sender-label {
            font-weight: bold;
            margin-bottom: 5px;
        }

        .input-group {
            display: flex;
            align-items: center;
        }

        .input-group input {
            border-radius: 50px;
            padding: 12px 20px;
            width: 90%;
            border: 1px solid #ccc;
            outline: none;
        }

        .input-group button {
            border-radius: 50%;
            background-color: #007bff;
            color: white;
            border: none;
            padding: 10px;
            margin-left: 10px;
            cursor: pointer;
        }

        .input-group button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center mb-4">Coding Club - Chat</h2>

        <div class="chat-container">
            <!-- Display messages -->
            <div class="chat-box">
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="message <?php echo ($row['sender_type'] == 'Teacher') ? 'our-message' : 'other-message'; ?>">
                        <div class="sender-label"><?php echo $row['sender_type']; ?></div>
                        <?php echo $row['chat']; ?>
                    </div>
                <?php endwhile; ?>
            </div>

            <!-- Chat input -->
            <form method="POST">
                <div class="input-group">
                    <input type="text" name="message" class="form-control" placeholder="Type your message" required>
                    <button type="submit" name="submit_chat">
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Scroll to the bottom of the chat box to show the latest message
        var chatBox = document.querySelector('.chat-box');
        chatBox.scrollTop = chatBox.scrollHeight;
    </script>
</body>
</html>
