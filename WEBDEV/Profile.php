<?php
session_start();

// If user not logged in → redirect
if (!isset($_SESSION["email"])) {
    header("Location: Login.html");
    exit();
}

$servername = "localhost";
$dbuser = "root";
$dbpass = "";
$dbname = "webdev";

$conn = new mysqli($servername, $dbuser, $dbpass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$email = $_SESSION["email"];

// Update profile if form submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $fullname = $_POST["name"];
    $phone = $_POST["phone"];
    $dob = $_POST["dob"];

    $update = $conn->prepare("UPDATE users SET fullname=?, phone=?, dob=? WHERE email=?");
    $update->bind_param("ssss", $fullname, $phone, $dob, $email);
    $update->execute();
}

// Fetch updated user data
$sql = $conn->prepare("SELECT fullname, phone, dob FROM users WHERE email=?");
$sql->bind_param("s", $email);
$sql->execute();
$data = $sql->get_result()->fetch_assoc();

$fullname = $data["fullname"];
$phone = $data["phone"];
$dob = $data["dob"];
?>

<!DOCTYPE html>
  <html>
    <head>
        <meta charset="UTF-8">

        <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=0.3, maximum-scale=5.0, user-scalable=yes, shrink-to-fit=yes">
        
        <title>Profile</title>
  
        <meta name="description" content="Quick, affordable, and convenient laundromat service for college students. Book slots online and get your clothes fresh and clean.">

        <meta name="keywords" content="laundry, laundromat, wash and go, college laundry, soak and spin, washing machine service, NIT Warangal">

        <meta name="author" content="Team Members: Aarushi Garg, Hithaishi U, Prajkta Patidar, Shrishti Rawat">

        <meta name="robots" content="index, follow">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta http-equiv="Content-Language" content="en">

        <link rel="icon" href="Logo.png" type="image/png">

        <link rel="apple-touch-icon" sizes="180x180" href="Logo.png">

        <meta name="theme-color" content="#8075FF">

        <!--<meta property="og:title" content="Soak & Spin - College Laundromat">
        <meta property="og:description" content="Affordable and convenient laundry service for students. Book a wash slot online.">
        <meta property="og:image" content="https://example.com/logo.png">
        <meta property="og:url" content="https://example.com">
        <meta property="og:type" content="website">

        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="Soak & Spin - College Laundromat">
        <meta name="twitter:description" content="Quick and clean laundry services for students. Book slots online now.">
        <meta name="twitter:image" content="https://example.com/logo.png">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

        -->
        <script src="OnSide.js" defer></script>

        <script src="OnSide.js" defer></script>

        <link rel="stylesheet" href="Profile.css">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <!--font special type-->
        <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">

        
    </head>
    <body>

  <!-- Navigation Bar -->
  <header>
    <nav class="navbar">
      <!-- Logo -->
      <div class="logo">
        <img src="logo.jpg" alt="Soak & Spin Logo">
        <span>Soak & Spin</span>
      </div>

      <!-- Menu -->
      <ul class="nav-links">
        <li><a href="Home.html" class="btn-outline">Home</a></li>
        <li><a href="AboutUs.html" class="btn-outline">About us</a></li>
        <li><a href="Services.html" class="btn-outline">Services</a></li>
        <li><a href="Pricing.html" class="btn-outline">Pricing</a></li>
        <!--<li><a href="#" class="btn-filled"></a></li>-->
      </ul>
    </nav>
  </header>

  <script src="Login.js"></script>

<!-- navigation bar ends here-->


<main class="profile-main">
    <aside class="profile-sidebar">
        <img src="logo.jpg" alt="Profile Picture" class="profile-picture">
        <nav class="profile-nav">
    <a href="#" class="active" data-tab="profile">My Profile</a>
    <a href="#" data-tab="orders">Order History</a>
    <a href="#" data-tab="address">Address Book</a>
    <a href="#" data-tab="settings">Settings</a>
    <a href="Delete.html">Delete Account</a>
    <a href="#" data-tab="logout">Log Out</a> <!-- No data-tab, normal link -->
</nav>

    </aside>

    <section class="profile-content">
        <!-- My Profile Tab Content -->
        <div class="tab-content" id="profile-tab">
            <h2>My Profile</h2>
            <form class="profile-form" method="POST" action="update_profile.php">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" value="<?php echo $fullname; ?>">

                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" value="<?php echo $email; ?>" readonly>

                <label for="phone">Phone Number</label>
                <input type="telephone" id="phone" name="phone" value="<?php echo $phone; ?>">

                <label for="dob">Date of Birth</label>
                <input type="date" id="dob" name="dob" value="<?php echo $dob; ?>">

                <button type="submit">Save Changes</button>
            </form>
        </div>

        <!-- Order History Tab Content -->
        <div class="tab-content" id="orders-tab" style="display: none;">
            <h2>Order History</h2>
            <p>Your past orders will be displayed here.</p>
        </div>

        <!-- Placeholder for other tabs -->
        <div class="tab-content" id="address-tab" style="display: none;">
            <h2>Address Book</h2>
            <p>Your saved addresses will be shown here.</p>
        </div>





        <!-- Settings Tab Content -->
<!-- Settings Tab Content -->
<div class="tab-content" id="settings-tab" style="display: none;">
    <h2>Settings</h2>

    <!-- Promos and Offers -->
    <div class="settings-option">
        <div class="settings-text">
            <h3>Promos and Offers</h3>
            <p>Receive coupons, promotions and money-saving offers</p>
        </div>
        <label class="switch">
            <input type="checkbox" checked>
            <span class="slider"></span>
        </label>
    </div>

    <!-- Orders and Purchases -->
    <div class="settings-option">
        <div class="settings-text">
            <h3>Orders and Purchases</h3>
            <p>Receive updates related to your order status, memberships and more</p>
        </div>
        <label class="switch">
            <input type="checkbox" checked>
            <span class="slider"></span>
        </label>
    </div>

    <!-- Email Notifications -->
    <div class="settings-option">
        <div class="settings-text">
            <h3>Email Notifications</h3>
            <p>Receive receipts, invoices and updates by email</p>
        </div>
        <label class="switch">
            <input type="checkbox" checked>
            <span class="slider"></span>
        </label>
    </div>

    <!-- SMS Notifications -->
    <div class="settings-option">
        <div class="settings-text">
            <h3>SMS Notifications</h3>
            <p>Get text alerts for order updates and reminders</p>
        </div>
        <label class="switch">
            <input type="checkbox">
            <span class="slider"></span>
        </label>
    </div>

    <!-- Dark Mode -->
    <div class="settings-option">
  <div class="settings-text">
    <h3>Dark Mode</h3>
    <p>Switch to a darker theme for better night-time use</p>
  </div>
  <label class="switch">
    <input type="checkbox" id="darkModeToggle">
    <span class="slider"></span>
  </label>
</div>



    <!-- Two Factor Authentication -->
    <div class="settings-option">
        <div class="settings-text">
            <h3>Two-Factor Authentication</h3>
            <p>Add an extra layer of security to your account</p>
        </div>
        <label class="switch">
            <input type="checkbox">
            <span class="slider"></span>
        </label>
    </div>
</div>

<!-- settings ends here -->




        <div class="tab-content" id="address-tab" style="display: none;">
            <h2>Log Out</h2>
        </div>

        
    </section>
</main>

<script>
    const navLinks = document.querySelectorAll('.profile-nav a[data-tab]');
    const tabs = document.querySelectorAll('.tab-content');

    navLinks.forEach(link => {
        link.addEventListener('click', e => {
            e.preventDefault();

            // Remove active class from all links
            navLinks.forEach(l => l.classList.remove('active'));

            // Add active class to clicked link
            link.classList.add('active');

            // Hide all tab contents
            tabs.forEach(tab => tab.style.display = 'none');

            // Show selected tab content
            const targetTab = document.getElementById(link.getAttribute('data-tab') + '-tab');
            if (targetTab) {
                targetTab.style.display = 'block';
            }
        });
    });
</script>

</main>


<!--main page screen ends here-->


    <!-- Footer starts here -->
<!-- Footer starts here -->
        <footer class="footer">
  <div class="footer-container">
    
    <!-- Left Section -->
    <div class="footer-section about">
      <img src="logo.jpg" alt="Soak & Spin Logo" class="footer-logo">
      <p class="tagline"><em>Because clean clothes matter</em></p>
      <p>
        Soak & Spin is NITW's only dry cleaning store accepting orders from 
        16+ HoRs inside the campus and providing services to 7000+ students.
      </p>
    </div>

    <!-- Middle Section -->
    <div class="footer-section links">
      <h3>Pages</h3>
      <ul>
        <li><a href="#">Home</a></li>
        <li><a href="#">About Us</a></li>
        <li><a href="#">Services</a></li>
        <li><a href="#">Pricing</a></li>
        <li><a href="#">FAQs</a></li>
      </ul>
    </div>

    <!-- Contact Section -->
    <div class="footer-section contact">
      <h3>Contact Us</h3>
      <ul>
        <li><i class="fas fa-envelope"></i> soak&spin25@gmail.com</li>
        <li><i class="fas fa-phone"></i> +91 9944001133</li>
        <li><i class="fas fa-map-marker-alt"></i> 
          13th Block, National Institute of Technology Warangal,<br>
          Hanamkonda, Telangana - 605004
        </li>
      </ul>
    </div>

    <!-- Social Section -->
    <div class="footer-section social">
      <h3>Follow Us</h3>
      <div class="social-icons">
        <a href="#"><i class="fab fa-facebook-f"></i></a>
        <a href="#"><i class="fab fa-twitter"></i></a>
        <a href="#"><i class="fab fa-instagram"></i></a>
        <a href="https://youtube.com/@soakandspin123?si=yZyK5H604MltOsl1"><i class="fab fa-youtube"></i></a>
      </div>

      <h3 class="social-subheading">Find our website from</h3>
      <div class="social-icons">
        <a href="#"><i class="fas fa-globe"></i></a>
        <a href="#"><i class="fab fa-chrome"></i></a>
        <a href="#"><i class="fab fa-edge"></i></a>
        <a href="#"><i class="fab fa-firefox"></i></a>
      </div>
    </div>
  </div>

                <div class="footer-bottom">
                    <p class="copyright">&copy; 2025 Your Company. <br> All rights reserved.</p>
                    <p class="policies">
                        <a href="#">Privacy Policy</a> <br>
                        <a href="#">Terms and Conditions</a>
                    </p>
                </div>
            </div>
        </footer>

    </body>
  </html>
