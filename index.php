<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>College Website</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body { 
            font-family: Arial, sans-serif;
            
        }
        #collegeCarousel{
            margin-top: 10px;
        }
        .carousel-item img
        {
            height: 600px; object-fit: cover;
        }
         .card img 
         { 
            height: 400px; object-fit: cover; 
        }

         @keyframes scroll {
        from { transform: translateX(0); }
        to { transform: translateX(-50%); }
    }

    .feature-card {
    height: 200px;
    border-radius: 15px;
    color: black;
    text-align: center;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    font-weight: bold;
    border: 2px blue solid;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    box-shadow: 0px 10px 20px rgba(0, 0, 0, 0.3);

}

.feature-card:hover {
    transform: scale(1.05);
    box-shadow: 0px 10px 20px rgba(0, 0, 0, 0.3);
}

.achievement-card {
        background:rgba(6, 115, 183, 0.63);

        color: #fff;
        padding: 20px;
        border-radius: 10px;
        text-align: center;
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        margin-bottom: 30px;
    }

    .achievement-card:hover {
        transform: translateY(-5px);
        box-shadow: 0px 6px 15px rgba(0, 0, 0, 0.3);
    }

    .achievement-card i {
        font-size: 40px;
        margin-bottom: 15px;
    }

    .achievement-card h4 {
        font-size: 22px;
        margin-bottom: 15px;
        font-weight: bold;
    }

    .achievement-card p {
        font-size: 16px;
        line-height: 1.5;
    }

    .achievements-section {
        padding: 60px 0;
    }

    .achievements-section h2 {
        font-size: 36px;
        font-weight: bold;
        margin-bottom: 50px;
        color: #333;
    }

    .gallery-section {
        padding: 60px 0;
    }

    .gallery-section h2 {
        font-size: 36px;
        font-weight: bold;
        margin-bottom: 40px;
        color: #333;
        text-align: center;
    }

    .gallery-item {
        overflow: hidden;
        border-radius: 10px;
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        margin-bottom: 30px;
    }

    .gallery-item img {
        width: 100%;
        height: 250px;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .gallery-item:hover {
        transform: translateY(-5px);
        box-shadow: 0px 6px 15px rgba(0, 0, 0, 0.3);
    }

    .gallery-item:hover img {
        transform: scale(1.1);
    }
         
    </style>


</head>
<body>
    
<nav class="navbar navbar-dark bg-black py-3">
    <div class="container d-flex justify-content-between align-items-center">

    <div class="text-center my-4">
    <button class="btn btn-primary shadow" data-bs-toggle="collapse" data-bs-target="#contactDetails">
         Contact Us
    </button>

    <div class="collapse mt-3" id="contactDetails">
        <p style="color: azure;"><strong>Phone:</strong> +91 98765 43210</p>
        <p style="color: azure;"><strong>Email:</strong> contact@college.com</p>
    </div>
</div>

        <!-- College Name -->

        <a class="navbar-brand fw-bold fs-4 text-uppercase" href="#">CSE CONNECT HUB</a>

        <!-- Login Button -->
        <a style="background-color:  rgb(35, 127, 185);" href="welcome.php" class="btn btn-outline-light px-4  rounded-pill">Login</a>
        
    </div>
</nav>



    <!-- Carousel -->
    <div id="collegeCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
        <div class="carousel-item active">
                <img src="images/clg1" class="d-block w-100 " alt="Campus">
            </div>

            <div class="carousel-item">
                <img src="images/clg2" class="d-block w-100" alt="Students">
            </div>
            <div class="carousel-item">
                <img src="images/clg3" class="d-block w-100" alt="Classroom">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#collegeCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#collegeCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>
    

    <!-- About Us Section -->
<section id="about" class="container my-5">
    
    <h2 class="text-center mb-4 fw-bold">About Us</h2>
    <div class="row align-items-center">
        <div class="col-md-6">
            <img src="images/cse.jpeg" height="500px" width="500px" class="img-fluid rounded" alt="About Our College">
        </div>
        <div class="col-md-6">
            <p>Welcome to <strong>CSE</strong>, a branch of academic excellence and innovation. Our institution is dedicated to providing top-quality education, fostering research, and shaping future leaders.</p>
            <p>With a strong focus on skill development and industry collaboration, we ensure that our students are well-equipped for their careers. Our modern infrastructure, experienced faculty, and student-centric approach make us one of the best choices for higher education.</p>
            <p>Join us to experience a vibrant campus life, cutting-edge learning facilities, and a commitment to holistic education.</p>
        </div>
    </div>
</section>

 <!-- available features -->

<div class="container my-5">
<h2 class="text-center mb-4 fw-bold">What We Provide</h2>
    <div class="row g-4">
        <div class="col-md-4">
            <a href="welcome.php" class="text-decoration-none">
                <div class="feature-card feature-1">Attendance Management System</div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="welcome.php" class="text-decoration-none">
                <div class="feature-card feature-2">Library Management System</div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="welcome.php" class="text-decoration-none">
                <div class="feature-card feature-3">Academics</div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="welcome.php" class="text-decoration-none">
                <div class="feature-card feature-4">Drives</div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="welcome.php" class="text-decoration-none">
                <div class="feature-card feature-5">Events & Announcements</div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="welcome.php" class="text-decoration-none">
                <div class="feature-card feature-6">Clubs</div>
            </a>
        </div>
    </div>
</div>

<!--gallery -->


<div class="container gallery-section">
    <h2>📸 Our Branch Gallery</h2>
    <div class="row">
        
        <div class="col-md-3">
            <div class="gallery-item">
                <img src="images/img1.png" alt="Branch Image 1">
            </div>
        </div>

        <div class="col-md-3">
            <div class="gallery-item">
                <img src="images/img2.png" alt="Branch Image 2">
            </div>
        </div>

        <div class="col-md-3">
            <div class="gallery-item">
                <img src="images/img3.png" alt="Branch Image 3">
            </div>
        </div>

        <div class="col-md-3">
            <div class="gallery-item">
                <img src="images/img4.png" alt="Branch Image 4">
            </div>
        </div>

        <div class="col-md-3">
            <div class="gallery-item">
                <img src="images/img5.png" alt="Branch Image 5">
            </div>
        </div>

        <div class="col-md-3">
            <div class="gallery-item">
                <img src="images/img6.png" alt="Branch Image 6">
            </div>
        </div>

        <div class="col-md-3">
            <div class="gallery-item">
                <img src="images/img7.png" alt="Branch Image 7">
            </div>
        </div>

        <div class="col-md-3">
            <div class="gallery-item">
                <img src="images/img8.png" alt="Branch Image 8">
            </div>
        </div>

        <div class="col-md-3">
            <div class="gallery-item">
                <img src="images/img9.png" alt="Branch Image 9">
            </div>
        </div>

        <div class="col-md-3">
            <div class="gallery-item">
                <img src="images/img10.png" alt="Branch Image 10">
            </div>
        </div>

        <div class="col-md-3">
            <div class="gallery-item">
                <img src="images/img11.png" alt="Branch Image 11">
            </div>
        </div>

        <div class="col-md-3">
            <div class="gallery-item">
                <img src="images/img12.png" alt="Branch Image 12">
            </div>
        </div>

    </div>
</div>


<!-- achivements -->
<div class="container achievements-section">
    <h2 class="text-center">🏆 Our Achievements</h2>
    <div class="row justify-content-center">

        <div class="col-md-4">
            <div class="achievement-card">
                <i class="fas fa-user-tie"></i>
                <h4>💼 Placements & Internships</h4>
                <p>90% placement rate with top companies like Google, Microsoft, and Amazon.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="achievement-card">
                <i class="fas fa-code"></i>
                <h4>💻 Hackathons & Competitions</h4>
                <p>Winners of National Level Hackathons & Coding Contests.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="achievement-card">
                <i class="fas fa-flask"></i>
                <h4>📚 Research & Innovation</h4>
                <p>Published 20+ research papers in AI & Machine Learning.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="achievement-card">
                <i class="fas fa-lightbulb"></i>
                <h4>🚀 Student Startups</h4>
                <p>Students launched 5+ tech startups in AI, Blockchain & IoT.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="achievement-card">
                <i class="fas fa-award"></i>
                <h4>🎓 Faculty Excellence</h4>
                <p>Professors awarded for research in Cybersecurity & Cloud Computing.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="achievement-card">
                <i class="fas fa-globe"></i>
                <h4>🌍 Alumni Success</h4>
                <p>Our alumni are working at top MNCs & leading startups globally.</p>
            </div>
        </div>

    </div>
</div>

<!--recuiters -->
    <div class="container my-5">
    <h3 class="text-center mb-4 fw-bold">Top Recruiters</h3>
    <div class="logo-slider overflow-hidden" style="white-space: nowrap; display: flex; align-items: center;">
        <div class="logo-track" style="display: flex; gap: 20px; animation: scroll 10s linear infinite;">
            <img src="images/google.png" style="width: 80px; height: auto; " alt="Google">
            <img src="images/microsoft.png" style="width: 80px; height: auto; " alt="Microsoft">
            <img src="images/amazon.png" style="width: 80px; height: auto; " alt="Amazon">
            <img src="images/apple.png" style="width: 80px; height: auto; " alt="Apple">
            <img src="images/meta.png" style="width: 80px; height: auto; " alt="Meta">
            <img src="images/tesla.png" style="width: 80px; height: auto; " alt="Tesla">
            <img src="images/ibm.png" style="width: 80px; height: auto; " alt="IBM">
            <img src="images/intel.png" style="width: 80px; height: auto; " alt="Intel">
            <img src="images/cisco.png" style="width: 80px; height: auto; " alt="Cisco">
            <img src="images/oracle.png" style="width: 80px; height: auto; " alt="Oracle">
            <img src="images/tcs.png" style="width: 80px; height: auto; " alt="tcs">
            <img src="images/wipro.png" style="width: 80px; height: auto; " alt="wipro">
            <img src="images/infosys.png" style="width: 80px; height: auto; " alt="infosys">
            <img src="images/hcl.png" style="width: 80px; height: auto; " alt="HCL">
            <img src="images/cognizant.jpeg" style="width: 80px; height: auto; " alt="cognizant">


            <!-- Duplicate logos for infinite effect -->
            <img src="images/google.png" style="width: 80px; height: auto; " alt="Google">
            <img src="images/microsoft.png" style="width: 80px; height: auto; " alt="Microsoft">
            <img src="images/amazon.png" style="width: 80px; height: auto; " alt="Amazon">
            <img src="images/apple.png" style="width: 80px; height: auto; " alt="Apple">
            <img src="images/meta.png" style="width: 80px; height: auto; " alt="Meta">
            <img src="images/tesla.png" style="width: 80px; height: auto; " alt="Tesla">
            <img src="images/ibm.png" style="width: 80px; height: auto; " alt="IBM">
            <img src="images/intel.png" style="width: 80px; height: auto; " alt="Intel">
            <img src="images/cisco.png" style="width: 80px; height: auto; " alt="Cisco">
            <img src="images/oracle.png" style="width: 80px; height: auto; " alt="Oracle">
            <img src="images/tcs.png" style="width: 80px; height: auto; " alt="tcs">
            <img src="images/wipro.png" style="width: 80px; height: auto; " alt="wipro">
            <img src="images/infosys.png" style="width: 80px; height: auto; " alt="infosys">
            <img src="images/hcl.png" style="width: 80px; height: auto; " alt="HCL">
            <img src="images/cognizant.jpeg" style="width: 80px; height: auto; " alt="cognizant">
        </div>
    </div>
</div>


    

    <!-- Accordion for FAQs -->
    <div class="container my-4">
    <h3 class="text-center fw-bold">CSE Department - Frequently Asked Questions</h3>
    <div class="accordion" id="faqAccordion">

        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                    What specializations are available in the CSE department?
                </button>
            </h2>
            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                <div class="accordion-body">The CSE department offers specializations in Artificial Intelligence, Machine Learning, Cybersecurity, Data Science, and Cloud Computing.</div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                    What programming languages will I learn in CSE?
                </button>
            </h2>
            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">Students will learn Python, Java, C, C++, JavaScript, SQL, and other emerging technologies.</div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                    Are there any industry collaborations or internships?
                </button>
            </h2>
            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">Yes, we have collaborations with top companies like Google, Microsoft, TCS, and Infosys. Internship opportunities are available from the second year onwards.</div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                    What are the career opportunities after completing CSE?
                </button>
            </h2>
            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">Graduates can pursue careers as Software Engineers, Data Scientists, AI/ML Engineers, Cybersecurity Analysts, Cloud Architects, and Full-Stack Developers.</div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                    What labs and facilities are available for CSE students?
                </button>
            </h2>
            <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">The department has dedicated labs for AI, IoT, Cybersecurity, Cloud Computing, and Software Development, equipped with high-end computing systems.</div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq6">
                    What are the placement opportunities for CSE students?
                </button>
            </h2>
            <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">Our placement cell ensures job offers from top companies like Amazon, Google, Infosys, TCS, Wipro, and IBM, with competitive salary packages.</div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq7">
                    Are there any coding clubs or technical events?
                </button>
            </h2>
            <div id="faq7" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">Yes, we have coding clubs, hackathons, and technical fests to enhance programming and problem-solving skills.</div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq8">
                    Does the department offer online learning resources?
                </button>
            </h2>
            <div id="faq8" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">Yes, students get access to online platforms like Coursera, Udemy, and NPTEL for additional learning.</div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq9">
                    What is the eligibility for enrolling in the CSE program?
                </button>
            </h2>
            <div id="faq9" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">Admission is based on entrance exams like JEE, state-level CETs, or direct admission based on merit.</div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq10">
                    How can I get guidance on projects and research?
                </button>
            </h2>
            <div id="faq10" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">Faculty members and research labs provide guidance on project development and research in various domains like AI, Blockchain, and IoT.</div>
            </div>
        </div>

    </div>
</div>



  

    <!-- Footer -->
    <footer class="bg-dark text-white pt-4 pb-2">
    <div class="container text-center">
        <div class="row">
            <!-- College Info -->
            <div class="col-md-4">
                <h5>College Name</h5>
                <p>123 College Street, City, State - ZIP Code</p>
                <p>Email: contact@college.edu</p>
                <p>Phone: +123 456 7890</p>
            </div>

            <!-- Quick Links -->
            <div class="col-md-4">
                <h5>Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="#" class="text-white text-decoration-none">Home</a></li>
                    <li><a href="#" class="text-white text-decoration-none">About Us</a></li>
                    <li><a href="#" class="text-white text-decoration-none">Courses</a></li>
                    <li><a href="#" class="text-white text-decoration-none">Contact</a></li>
                </ul>
            </div>

            <!-- Social Media -->
            <div class="col-md-4">
                <h5>Follow Us</h5>
                <a href="#" class="text-white me-3"><i class="fab fa-facebook-f">facebook</i></a>
                <a href="#" class="text-white me-3"><i class="fab fa-twitter">twitter</i></a>
                <a href="#" class="text-white me-3"><i class="fab fa-instagram">instagram</i></a>
                <a href="#" class="text-white"><i class="fab fa-linkedin-in"></i>linkedin</a>
            </div>
        </div>

        <hr class="mt-4 mb-2 border-light">
        <p class="mb-0">&copy; CSE CONNECT HUB. All Rights Reserved.</p>
    </div>
</footer>

<!-- Add FontAwesome for icons -->
<script src="https://kit.fontawesome.com/YOUR_KIT_CODE.js" crossorigin="anonymous"></script>

</body>
</html>
