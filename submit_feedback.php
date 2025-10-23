<?php
    include('config.php');
session_start();

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $subject = $_POST['subject'] ?? '';
    $message = $_POST['message'] ?? '';
    
    // In real application, save to database and send email
    // For now, just redirect with success message
    
    $_SESSION['feedback_success'] = true;
    header("Location: index.php#feedback");
    exit();
}
?>