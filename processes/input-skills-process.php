<?php
if(isset($_POST['saveSkills'])){

    session_start();
    require_once "../config/db-connect.php"; 
    require_once "../models/Result.php";

    $session = trim($_POST['session']);
    $term = trim($_POST['term']);
    $class_name = trim($_POST['class_name']);
    
    // Get the arrays of skills (skill1 to skill11)
    $skill1_array = $_POST['skill1'] ?? [];
    $skill2_array = $_POST['skill2'] ?? [];
    $skill3_array = $_POST['skill3'] ?? [];
    $skill4_array = $_POST['skill4'] ?? [];
    $skill5_array = $_POST['skill5'] ?? [];
    $skill6_array = $_POST['skill6'] ?? [];
    $skill7_array = $_POST['skill7'] ?? [];
    $skill8_array = $_POST['skill8'] ?? [];
    $skill9_array = $_POST['skill9'] ?? [];
    $skill10_array = $_POST['skill10'] ?? [];
    $skill11_array = $_POST['skill11'] ?? [];
    
    $url = "Location: ../result-management.php";

    //DO YOUR VALIDATIONS
    //Check for empty fields
    if(empty($session) || empty($term) || empty($class_name)){
        $_SESSION['error'] = "All fields are required";
        header($url);
        exit();
    }

    //Create an instance of Result class
    $resultInstance = new Result();
    $successCount = 0;
    $errorCount = 0;

    // Loop through all registration numbers from any of the arrays
    $registration_numbers = array_keys($skill1_array + $skill2_array + $skill3_array + $skill4_array + $skill5_array + $skill6_array + $skill7_array + $skill8_array + $skill9_array + $skill10_array + $skill11_array);
    
    foreach($registration_numbers as $registration_number) {
        // Check if at least one skill is entered for this student
        $has_skill = !empty($skill1_array[$registration_number]) || 
                     !empty($skill2_array[$registration_number]) || 
                     !empty($skill3_array[$registration_number]) || 
                     !empty($skill4_array[$registration_number]) || 
                     !empty($skill5_array[$registration_number]) || 
                     !empty($skill6_array[$registration_number]) || 
                     !empty($skill7_array[$registration_number]) || 
                     !empty($skill8_array[$registration_number]) || 
                     !empty($skill9_array[$registration_number]) || 
                     !empty($skill10_array[$registration_number]) || 
                     !empty($skill11_array[$registration_number]);
        
        if(!$has_skill) {
            continue; // Skip students with no skills entered
        }

        // Convert to int only if value is not empty, otherwise set to null
        $skill1 = (!empty($skill1_array[$registration_number]) && $skill1_array[$registration_number] !== '') 
                  ? (int)$skill1_array[$registration_number] : null;
        $skill2 = (!empty($skill2_array[$registration_number]) && $skill2_array[$registration_number] !== '') 
                  ? (int)$skill2_array[$registration_number] : null;
        $skill3 = (!empty($skill3_array[$registration_number]) && $skill3_array[$registration_number] !== '') 
                  ? (int)$skill3_array[$registration_number] : null;
        $skill4 = (!empty($skill4_array[$registration_number]) && $skill4_array[$registration_number] !== '') 
                  ? (int)$skill4_array[$registration_number] : null;
        $skill5 = (!empty($skill5_array[$registration_number]) && $skill5_array[$registration_number] !== '') 
                  ? (int)$skill5_array[$registration_number] : null;
        $skill6 = (!empty($skill6_array[$registration_number]) && $skill6_array[$registration_number] !== '') 
                  ? (int)$skill6_array[$registration_number] : null;
        $skill7 = (!empty($skill7_array[$registration_number]) && $skill7_array[$registration_number] !== '') 
                  ? (int)$skill7_array[$registration_number] : null;
        $skill8 = (!empty($skill8_array[$registration_number]) && $skill8_array[$registration_number] !== '') 
                  ? (int)$skill8_array[$registration_number] : null;
        $skill9 = (!empty($skill9_array[$registration_number]) && $skill9_array[$registration_number] !== '') 
                  ? (int)$skill9_array[$registration_number] : null;
        $skill10 = (!empty($skill10_array[$registration_number]) && $skill10_array[$registration_number] !== '') 
                   ? (int)$skill10_array[$registration_number] : null;
        $skill11 = (!empty($skill11_array[$registration_number]) && $skill11_array[$registration_number] !== '') 
                   ? (int)$skill11_array[$registration_number] : null;

        // Check if skills already exist for this student
        $skillsExist = $resultInstance->skillsExist($pdo, $registration_number, $session, $term, $class_name);
        
        if($skillsExist){
            // Update existing skills
            $result = $resultInstance->updateSkills($pdo, $registration_number, $session, $term, $class_name, $skill1, $skill2, $skill3, $skill4, $skill5, $skill6, $skill7, $skill8, $skill9, $skill10, $skill11);
        } else {
            // Add new skills
            $result = $resultInstance->addSkills($pdo, $registration_number, $session, $term, $class_name, $skill1, $skill2, $skill3, $skill4, $skill5, $skill6, $skill7, $skill8, $skill9, $skill10, $skill11);
        }

        if($result){
            $successCount++;
        } else {
            $errorCount++;
        }
    }

    //Set appropriate message based on results
    if($successCount > 0 && $errorCount == 0){
        $_SESSION['success'] = "Successfully saved skills for $successCount student(s).";
    } elseif($successCount > 0 && $errorCount > 0){
        $_SESSION['warning'] = "Saved skills for $successCount student(s), but failed for $errorCount student(s).";
    } else {
        $_SESSION['error'] = "Failed to save any skills. Please try again.";
    }

    header($url);
} else {
    //If the form was not submitted, redirect to index page
    header("Location: ../index.php");
    exit();
}