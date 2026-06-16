
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        
        @keyframes fadeIn {
            0% { opacity: 0; transform: translateY(-10px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        .animate-text {
            animation: fadeIn 1.5s ease-in-out;
        }
        
        
        @keyframes fadeInUp {
            0% { opacity: 0; transform: translateY(20px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        .animate-card {
            animation: fadeInUp 1.5s ease-in-out;
        }

        .custom-card {
            width: 320px; 
            border-radius: 10px;
            overflow: hidden;
            transition: transform 0.3s ease-in-out;
        }
        .custom-card:hover {
            transform: scale(1.05);
        }

       
        .card-img-top {
            height: 200px;
            object-fit: cover;
            border-radius: 10px 10px 0 0;
        }
    </style>
</head>
<body class="d-flex justify-content-center align-items-center vh-100" style="background-color: #f8f9fa;">
    <div class="container text-center">
        <h2 class="mb-2 animate-text">Welcome to College Portal</h2>
        <p class="mb-4 animate-text text-muted">Login to access your dashboard and manage your tasks.</p>
        <div class="row justify-content-center">
            
            <div class="col-md-4 d-flex justify-content-center">
                <div style="gap: 10px;" class="card p-4 shadow custom-card animate-card">
                    <img src="images/teacher.jpg" class="card-img-top mb-3" alt="Teacher Image">
                    <h4>Teacher Login</h4>
                    <a href="login.php?role=Teacher" class="btn btn-success w-100">Login as Teacher</a>
                    <p class="mb-2"><a href="teacherregister.php" class="text-primary text-decoration-none">Register if a new user</a></p>
                </div>
            </div>
         
            <div class="col-md-4 d-flex justify-content-center">
                <div style="gap: 10px;" class="card p-4 shadow custom-card animate-card">
                    <img src="images/student.jpg"  class="card-img-top mb-3" alt="Student Image">
                    <h4>Student Login</h4>
                    <a href="login.php?role=Student" class="btn btn-success w-100">Login as Student</a>
                    <p  class="mb-2"><a href="studentregister.php" class="text-primary text-decoration-none">Register if a new user</a></p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
