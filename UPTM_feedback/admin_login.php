<?php
session_start();

if(isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true){
    header("location: admin_dashboard.php");
    exit;
}

require_once "config.php";

$username = $password = "";
$username_err = $password_err = $login_err = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    if(empty(trim($_POST["username"]))){
        $username_err = "Please enter username.";
    } else{
        $username = trim($_POST["username"]);
    }
    
    if(empty(trim($_POST["password"]))){
        $password_err = "Please enter your password.";
    } else{
        $password = trim($_POST["password"]);
    }

    if(empty($username_err) && empty($password_err)){
        
        if ($username === ADMIN_USER && $password === ADMIN_PASS) {
            
            session_start();
            
            $_SESSION["loggedin"] = true;
            $_SESSION["username"] = $username;                   
            
            header("location: admin_dashboard.php");
            exit;

        } else {
            $login_err = "Invalid username or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - UPTM</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .container {
            max-width: 400px;
            margin-top: 80px;
            padding: 30px;
        }
        .error-message {
            color: red;
            font-size: 0.9em;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<header>
    <div class="header-wrapper">
        <div class="header-brand">
            <img src="Untitled_design-removebg-preview.png" width="796" height="313" alt=""/>
            <h1>UPTM Student Feedback Portal</h1>
        </div>
        <nav>
            <a href="index.php">👤 Student Form</a>
            <a href="about.htm">ⓘ About Us</a>
            <a href="contact.htm">☏ Contact Us</a>
            <a href="admin_login.php">🛡️ Admin Login</a>
        </nav>
    </div>
</header>

    <main class="container">
        <h2>Admin Login</h2>

        <?php 
        if(!empty($login_err)){
            echo '<div class="error-message" style="text-align: center;">' . $login_err . '</div>';
        }       
        ?>

   <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" class="feedback-form">
        
        <div class="login-form-group">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Login</button>
        </div>
    </form>
</div>
    </main>

<footer>
    <div class="footer-content">
        <div class="footer-contact">
            <h3>Connect with us</h3>
            <p style="margin: 0; padding: 0;">
                <strong>UNIVERSITI POLY-TECH MALAYSIA DU060 (W)</strong><br>
                Jalan 6/91, Taman Shamelin Perkasa, 56100 Cheras, Kuala Lumpur<br>
                General Line: +603 9206 9700<br>
                Tel : +603 92837186 (Marketing)<br>
                Fax : +603 92810475<br>
                General Enquiry : <a href="mailto:enquiry@uptm.edu.my">enquiry@uptm.edu.my</a><br>
                Admission Enquiry: <a href="mailto:marketing@uptm.edu.my">marketing@uptm.edu.my</a>
            </p>
        </div>

        <div class="footer-social">
            <h3>Follow Us</h3>
            <p>
                <a href="https://www.instagram.com/uptm_official/" target="_blank">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/9/95/Instagram_logo_2022.svg/1000px-Instagram_logo_2022.svg.png" alt="Instagram" class="social-icon">
                </a>
                <a href="https://www.facebook.com/uptm.official/" target="_blank">
                    <img src="https://static.vecteezy.com/system/resources/thumbnails/053/986/346/small/facebook-icon-logo-symbol-free-png.png" alt="Facebook" class="social-icon">
                </a>
                <a href="https://www.youtube.com/@uptm_official" target="_blank">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/e/ef/Youtube_logo.png" alt="YouTube" class="social-icon">
                </a>
            </p>
        </div>
    </div>
    <div class="copyright">
        <p>&copy; 2025 UPTM Student Feedback Portal</p>
    </div>
</footer>

</body>
</html>
