<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Additional Features</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #f0f4fb;
      font-family: 'Segoe UI', sans-serif;
    }

    /* Sidebar */
    .sidebar {
      width: 300px;
      background-color: #ffffff;
      box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
      position: fixed;
      top: 0;
      left: -300px;
      height: 100%;
      overflow-y: auto;
      transition: all 0.3s ease;
      padding: 20px;
      z-index: 1000;
    }

    .sidebar.active {
      left: 0;
    }

    .sidebar h2 {
      font-size: 1.5rem;
      margin-bottom: 20px;
      text-align: center;
      color: #007bff;
    }

    .birthday-card {
      background-color: #eafaf1;
      border-left: 5px solid #28a745;
      padding: 10px 15px;
      margin-bottom: 15px;
      border-radius: 10px;
      transition: 0.3s;
    }

    .birthday-card:hover {
      background-color: #dff5ea;
    }

    .birthday-card h5 {
      margin: 0;
      font-weight: 600;
      color: #2f855a;
    }

    .birthday-card p {
      margin: 0;
      font-size: 0.9rem;
      color: #444;
    }

    .toggle-btn {
      position: fixed;
      top: 20px;
      left: 20px;
      z-index: 1100;
      border: none;
      background-color: #007bff;
      color: white;
      padding: 10px 15px;
      border-radius: 5px;
      font-weight: bold;
    }

    /* Main content */
    .main-content {
      margin-left: 0;
      padding: 50px 20px;
      transition: margin-left 0.3s ease;
    }

    .main-content.shifted {
      margin-left: 300px;
    }

    .card {
      border-radius: 12px;
      overflow: hidden;
      transition: 0.3s;
      cursor: pointer;
    }

    .card:hover {
      transform: scale(1.03);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    }

    .card img {
      width: 100%;
      height: 250px;
      object-fit: cover;
      border-bottom: 1px solid #ccc;
    }

    .congrats-msg {
      margin-top: 40px;
      font-size: 1.2rem;
      color: #155724;
      background: #d4edda;
      padding: 15px;
      border-radius: 10px;
    }

    @media screen and (max-width: 768px) {
      .sidebar {
        width: 100%;
        height: auto;
        position: fixed;
        top: 60px;
        left: -100%;
      }

      .sidebar.active {
        left: 0;
      }

      .main-content.shifted {
        margin-left: 0;
      }
    }
  </style>
</head>

<body>

  <!-- Toggle Button -->
  <button class="toggle-btn" onclick="toggleSidebar()">🎉 Birthdays</button>

  <!-- Sidebar -->
  <div id="sidebar" class="sidebar">
    <h2 style="margin-top: 60px;">Today's Birthdays</h2>
    <p class="congrats-msg">
      🎉 **Happy Birthday to Our Amazing Teachers and Students!** 🎉<br>
    <?php
    $conn = new mysqli("localhost", "root", "navin", "birthday");
    if ($conn->connect_error) {
      die("Connection failed: " . $conn->connect_error);
    }

    $today = date('m-d');

    $stu_sql = "SELECT name, year FROM stu_birthday WHERE DATE_FORMAT(dob, '%m-%d') = '$today'";
    $stu_result = $conn->query($stu_sql);

    $teach_sql = "SELECT name, role FROM teach_birthday WHERE DATE_FORMAT(dob, '%m-%d') = '$today'";
    $teach_result = $conn->query($teach_sql);

    $found = false;

    if ($stu_result->num_rows > 0) {
      while ($row = $stu_result->fetch_assoc()) {
        $found = true;
        echo "<div class='birthday-card'>
              <h5>🎓 {$row['name']}</h5>
              <p>Year: {$row['year']}</p>
            </div>";
      }
    }

    if ($teach_result->num_rows > 0) {
      while ($row = $teach_result->fetch_assoc()) {
        $found = true;
        echo "<div class='birthday-card'>
              <h5>👩‍🏫 {$row['name']}</h5>
              <p>Role: {$row['role']}</p>
            </div>";
      }
    }

    if (!$found) {
      echo "<p class='text-muted'>No birthdays today!</p>";
    }

    $conn->close();
    ?>
  </div>

  <!-- Main Content -->
  <div id="main" class="main-content text-center">
    <h1><u>Additional Features</u></h1>

    <div class="container mt-5">
      <div class="row g-4 justify-content-center">
        <div class="col-md-4">
          <div class="card" onclick="location.href='skillswap.html'">
            <img src="images/skill.png" class="card-img-top" alt="Skill Swap">
            <div class="card-body">
              <h5 class="card-title">Skill Swap</h5>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card" onclick="location.href='viewhero.php'">
            <img src="images/hh.png" class="card-img-top" alt="Hidden Hero">
            <div class="card-body">
              <h5 class="card-title">The Hidden Heroes</h5>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card" onclick="location.href='sow.html'">
            <img src="images/sow.png" class="card-img-top" alt="Student of the Week">
            <div class="card-body">
              <h5 class="card-title">Student of the Week</h5>
            </div>
          </div>
        </div>
        <a href="teacher.html">.</a>
      </div>
    </div>

    <script>
      function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('active');
        document.getElementById('main').classList.toggle('shifted');
      }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
