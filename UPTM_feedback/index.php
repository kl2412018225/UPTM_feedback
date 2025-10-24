<?php
session_start();
require_once 'config.php';

$course_options = '';
$sql = "SELECT course_id, course_name FROM courses ORDER BY course_name";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $course_options .= '<option value="' . htmlspecialchars($row['course_id']) . '">' . htmlspecialchars($row['course_name']) . '</option>';
    }
} else {
    $course_options = '<option value="">No courses available</option>';
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>UPTM Student Feedback Portal</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<header>
    <div class="header-wrapper">
        <div class="header-brand">
            <img src="Untitled_design-removebg-preview.png" width="796" height="313" alt="UPTM Logo"/>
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

<div class="container">
    <h2>Submit Your Course Feedback</h2>

    <p style="text-align: center; margin-bottom: 30px;">
        Your input is valuable! Please use this form to share your experience and provide constructive suggestions for improving our courses.
    </p>

    <?php 
    if (isset($_SESSION['message'])) {
        echo '<p style="color: green; text-align: center; font-weight: bold;">' . $_SESSION['message'] . '</p>';
        unset($_SESSION['message']);
    }
    if (isset($_SESSION['error'])) {
        echo '<p style="color: red; text-align: center; font-weight: bold;">' . $_SESSION['error'] . '</p>';
        unset($_SESSION['error']);
    }
    ?>

<form action="submit_feedback.php" method="post" class="feedback-form">
    <label for="student_name">Your Name:</label>
    <input type="text" id="student_name" name="student_name" required>

    <label for="student_id">Student ID (Optional if anonymous):</label>
    <input type="text" id="student_id" name="student_id"> 
    
    <label for="course_name">Select Course:</label>
    <select id="course_name" name="course_id" required> 
        <option value="">-- Choose a Course --</option>
        <?php echo $course_options; ?>
    </select>

    <label for="feedback_text">Feedback / Suggestions:</label>
    <textarea id="feedback_text" name="feedback_comment" rows="6" required></textarea>

    <button type="submit" name="submit_feedback">Submit Feedback</button> 
</form>
</div>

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
