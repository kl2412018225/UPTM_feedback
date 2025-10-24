<?php
// Start the session
session_start();

if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: admin_login.php");
    exit;
}

require_once "config.php";

$feedback_data = [];
$error_message = "";

$sql = "
    SELECT 
        f.feedback_id, 
        f.student_name,
        f.student_id, 
        f.feedback_comment, 
        f.submission_date,
        c.course_name
    FROM 
        feedback f
    JOIN 
        courses c ON f.course_id = c.course_id
    ORDER BY 
        f.submission_date DESC
";

if ($result = $conn->query($sql)) {
    if ($result->num_rows > 0) {
        $feedback_data = $result->fetch_all(MYSQLI_ASSOC);
    } else {
        $error_message = "No feedback submissions found yet.";
    }
} else {
    $error_message = "ERROR: Could not execute query. " . $conn->error;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - UPTM</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .dashboard-container {
            max-width: 95%; 
            margin: 40px auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #004d99;
            color: white;
            text-transform: uppercase;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        .welcome-msg {
            text-align: center;
            margin-bottom: 25px;
            font-size: 1.2em;
            color: #333;
        }
    </style>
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
            <a href="logout.php" style="background-color: #ED1C24;">🚪 Logout</a>
        </nav>
    </div>
</header>

    <main class="dashboard-container">
        <h2 style="text-align: center; border-bottom: none;">Feedback Dashboard</h2>
        <p class="welcome-msg">Welcome, *<?php echo htmlspecialchars($_SESSION["username"]); ?>*</p>

        <?php if (!empty($error_message)): ?>
            <div style="color: red; text-align: center; font-weight: bold; padding: 20px; border: 1px solid red; background-color: #fdd;"><?php echo $error_message; ?></div>
        <?php elseif (!empty($feedback_data)): ?>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Student Name</th>
                        <th>Student ID</th> 
                        <th>Course</th>
                        <th>Feedback Comment</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($feedback_data as $row): ?>
                    <tr>
                        <td><?php echo date('Y-m-d H:i', strtotime($row['submission_date'])); ?></td>
                        <td><?php echo htmlspecialchars($row['student_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['student_id']); ?></td> 
                        <td><?php echo htmlspecialchars($row['course_name']); ?></td>
                        <td><?php echo nl2br(htmlspecialchars($row['feedback_comment'])); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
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