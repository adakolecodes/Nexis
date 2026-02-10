<?php
if(isset($_POST['saveScores'])){

    session_start();
    require_once "../config/db-connect.php"; 
    require_once "../models/Result.php";

    $session = trim($_POST['session']);
    $term = trim($_POST['term']);
    $class_name = trim($_POST['class_name']);
    $subject_name = trim($_POST['subject_name']);
    
    // Get the arrays of scores
    $first_ca_array = $_POST['first_ca'] ?? [];
    $second_ca_array = $_POST['second_ca'] ?? [];
    $third_ca_array = $_POST['third_ca'] ?? [];
    $exam_array = $_POST['exam'] ?? [];
    
    $url = "Location: ../result-management.php";

    //DO YOUR VALIDATIONS
    //Check for empty fields
    if(empty($session) || empty($term) || empty($class_name) || empty($subject_name)){
        $_SESSION['error'] = "All fields are required";
        header($url);
        exit();
    }

    //Create an instance of Result class
    $resultInstance = new Result();
    $successCount = 0;
    $errorCount = 0;

    // Loop through all registration numbers from any of the arrays
    $registration_numbers = array_keys($first_ca_array + $second_ca_array + $third_ca_array + $exam_array);
    
    foreach($registration_numbers as $registration_number) {
        // Check if at least one score is entered for this student
        $has_score = !empty($first_ca_array[$registration_number]) || 
                     !empty($second_ca_array[$registration_number]) || 
                     !empty($third_ca_array[$registration_number]) || 
                     !empty($exam_array[$registration_number]);
        
        if(!$has_score) {
            continue; // Skip students with no scores entered
        }

        // Convert to int only if value is not empty, otherwise set to null
        $first_ca = (!empty($first_ca_array[$registration_number]) && $first_ca_array[$registration_number] !== '') 
                    ? (int)$first_ca_array[$registration_number] : null;
        $second_ca = (!empty($second_ca_array[$registration_number]) && $second_ca_array[$registration_number] !== '') 
                     ? (int)$second_ca_array[$registration_number] : null;
        $third_ca = (!empty($third_ca_array[$registration_number]) && $third_ca_array[$registration_number] !== '') 
                    ? (int)$third_ca_array[$registration_number] : null;
        $exam = (!empty($exam_array[$registration_number]) && $exam_array[$registration_number] !== '') 
                ? (int)$exam_array[$registration_number] : null;

        // Check if scores already exist for this student
        $scoresExist = $resultInstance->scoresExist($pdo, $registration_number, $session, $term, $class_name, $subject_name);
        
        if($scoresExist){
            // Update existing scores
            $result = $resultInstance->updateScores($pdo, $registration_number, $session, $term, $class_name, $subject_name, $first_ca, $second_ca, $third_ca, $exam);
        } else {
            // Add new scores
            $result = $resultInstance->addScores($pdo, $registration_number, $session, $term, $class_name, $subject_name, $first_ca, $second_ca, $third_ca, $exam);
        }

        if($result){
            $successCount++;
        } else {
            $errorCount++;
        }
    }

    //Set appropriate message based on results
    if($successCount > 0 && $errorCount == 0){
        $_SESSION['success'] = "Successfully saved scores for $successCount student(s).";
    } elseif($successCount > 0 && $errorCount > 0){
        $_SESSION['warning'] = "Saved scores for $successCount student(s), but failed for $errorCount student(s).";
    } else {
        $_SESSION['error'] = "Failed to save any scores. Please try again.";
    }

    header($url);
} else {
    //If the form was not submitted, redirect to index page
    header("Location: ../index.php");
    exit();
}