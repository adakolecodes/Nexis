<?php
session_start();
require_once "../config/db-connect.php";
require_once "../models/Student.php";

// Set header to return JSON
header('Content-Type: application/json');

if(!isset($_GET['class_name']) || empty($_GET['class_name'])){
    echo json_encode([]);
    exit();
}

$class_name = $_GET['class_name'];
$studentModel = new Student();

// Get students by class
$students = $studentModel->getStudentsByClass($class_name, $pdo);

// Return students as JSON
echo json_encode($students);
