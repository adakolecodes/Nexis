<?php
if(isset($_POST['updateScore'])){

    session_start();
    require_once "../config/db-connect.php"; 
    require_once "../models/Result.php";

    $registration_number = $_POST['registration_number'];
    $session = trim($_POST['session']);
    $term = trim($_POST['term']);
    $class_name = trim($_POST['class_name']);
    $subject_name = trim($_POST['subject_name']);
    $first_ca = empty($_POST['first_ca']) ? null : (int)$_POST['first_ca'];
    $second_ca = empty($_POST['second_ca']) ? null : (int)$_POST['second_ca'];
    $third_ca = empty($_POST['third_ca']) ? null : (int)$_POST['third_ca'];
    $exam = empty($_POST['exam']) ? null : (int)$_POST['exam'];
    
    $url = "Location: ../result-management.php";

    //DO YOUR VALIDATIONS
    //Check for empty fields
    if(empty($registration_number) || empty($session) || empty($term) || empty($class_name) || empty($subject_name)){
        $_SESSION['error'] = "All fields are required";
        header($url);
        exit();
    }

    //Create an instance of Result class
    $resultInstance = new Result();
    // Update scores
    $result = $resultInstance->updateScores($pdo, $registration_number, $session, $term, $class_name, $subject_name, $first_ca, $second_ca, $third_ca, $exam);

    if($result){
        $_SESSION['success'] = "Scores updated successfully.";
        header($url);
        exit();
    } else {
        $_SESSION['error'] = "Failed to update scores.";
        header($url);
        exit();
    }
} else {
    $_SESSION['error'] = "Failed to update scores.";
    header($url);
    exit();
}