<?php
session_start();
require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $student_name       = trim($_POST['student_name']);
    $student_id         = trim($_POST['student_id']); 
    $course_id          = (int)trim($_POST['course_id']); 
    $feedback_comment   = trim($_POST['feedback_comment']);
    
    
    if (empty($student_name) || $course_id === 0 || empty($feedback_comment)) {
        $_SESSION['error'] = "ERROR: All required fields must be completed.";
        header("location: index.php");
        exit();
    }

    $safe_student_name = $conn->real_escape_string($student_name);
    $safe_feedback     = $conn->real_escape_string($feedback_comment);
    
    $param_id = !empty($student_id) ? $conn->real_escape_string($student_id) : NULL; 

    $sql = "INSERT INTO feedback (course_id, student_name, student_id, feedback_comment, submission_date) VALUES (?, ?, ?, ?, NOW())";

    if ($stmt = $conn->prepare($sql)) {
        
        $stmt->bind_param("isss", $course_id, $safe_student_name, $param_id, $safe_feedback);
        
        if ($stmt->execute()) {
            $_SESSION['message'] = "Thank you! Your feedback has been successfully submitted.";
            header("location: index.php");
            exit();
        } else {
            $_SESSION['error'] = "Error executing statement: " . $stmt->error;
            header("location: index.php");
            exit();
        }
        
        $stmt->close();
    } else {
        $_SESSION['error'] = "Error preparing statement: " . $conn->error;
        header("location: index.php");
        exit();
    }
} else {
    header("location: index.php");
    exit();
}

$conn->close();
?>
