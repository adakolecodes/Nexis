<?php
session_start();
require_once "config/db-connect.php";
require_once "models/Student.php";
require_once "models/Result.php";

// Protect page from unauthorized access
if(!isset($_SESSION['id'])){
   header("Location: index.php");
   exit();
}

if(!isset($_GET['session']) || !isset($_GET['term']) || !isset($_GET['class_name'])){
    $_SESSION['error'] = "Missing required parameters.";
    header("Location: result-management.php");
    exit();
}

$session = $_GET['session'];
$term = $_GET['term'];
$class_name = $_GET['class_name'];

// Create instances
$studentModel = new Student();
$resultModel = new Result();

// Get all students in the class
$students = $studentModel->getStudentsByClass($class_name, $pdo);

if(empty($students)){
    $_SESSION['error'] = "No students found in this class.";
    header("Location: result-management.php");
    exit();
}

// Get skill names
$skillNames = $resultModel->getSkillNames($pdo);

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>All Students Results - <?= htmlspecialchars($class_name) ?></title>
  <link rel="stylesheet" href="assets/css/results.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    .print-btn {
      position: fixed;
      top: 20px;
      right: 20px;
      padding: 10px 20px;
      background-color: #007bff;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 16px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.2);
      z-index: 1000;
    }
    .print-btn:hover {
      background-color: #0056b3;
    }
    
    /* Page break for printing */
    @media print {
      .print-btn {
        display: none;
      }
      .results-container {
        page-break-after: always;
        margin-bottom: 0;
      }
      .results-container:last-child {
        page-break-after: auto;
      }
    }
    
    .results-container {
      margin-bottom: 50px;
    }
  </style>
</head>
<body>

<button class="print-btn" onclick="window.print()">
  <i class="fas fa-print"></i> Print All Results (<?= count($students) ?> Students)
</button>

<?php foreach($students as $student): 
    $registration_number = $student['registration_number'];
    
    // Get all scores for this student
    $scores = $resultModel->getStudentAllScoresBySessionTermClass($pdo, $registration_number, $session, $term, $class_name);
    
    // Get skills for this student
    $skills = $resultModel->getIndividualSkills($pdo, $registration_number, $session, $term, $class_name);
    
    // Get result summary
    $summary = $resultModel->getStudentResultSummary($pdo, $registration_number, $session, $term, $class_name);
?>

<div class="results-container">

  <!-- LETTERHEAD -->
  <div class="letterhead">
    <img src="assets/images/logo.jpg" alt="Logo">
    <div class="letterhead-center">
      <h1>Greenfield High School</h1>
      <p>P.O. Box 123, Lagos, Nigeria</p>
      <p>Phone: +234 800 123 4567 | Email: info@greenfieldhs.ng</p>
    </div>
    <?php if(!empty($student['profile_picture'])): ?>
      <img src="uploads/students/<?= htmlspecialchars($student['profile_picture']) ?>" alt="Student Photo" style="width: 100px; height: 100px; object-fit: cover;">
    <?php else: ?>
      <div class="student-photo">Passport</div>
    <?php endif; ?>
  </div>
  <div class="divider"></div>

  <!-- STUDENT INFO -->
  <div class="student-info">
    <div class="student-details">
      <div class="info-row">
        <div><span>Name:</span> <?= htmlspecialchars($student['first_name'] . ' ' . $student['other_names'] . ' ' . $student['surname']) ?></div>
        <div><span>Registration Number:</span> <?= htmlspecialchars($student['registration_number']) ?></div>
        <div><span>Average:</span> <?= htmlspecialchars($summary['average']) ?></div>
      </div>
      <div class="info-row">
        <div><span>Session:</span> <?= htmlspecialchars($session) ?></div>
        <div><span>Term:</span> <?= htmlspecialchars($term) ?></div> 
        <div><span>Class:</span> <?= htmlspecialchars($class_name) ?></div>
      </div>
    </div>
   
  </div>

  <!-- RESULTS TABLE -->
  <table class="results-table">
    <thead>
      <tr>
        <th>Subject</th>
        <th>1st CA</th>
        <th>2nd CA</th>
        <th>3rd CA</th>
        <th>Exam</th>
        <th>Total</th>
        <th>Grade</th>
        <th>Remark</th>
      </tr>
    </thead>
    <tbody>
      <?php if(empty($scores)): ?>
        <tr>
          <td colspan="8" style="text-align: center;">No scores recorded for this student.</td>
        </tr>
      <?php else: ?>
        <?php foreach($scores as $score): 
          $first_ca = $score['first_ca'] ?? 0;
          $second_ca = $score['second_ca'] ?? 0;
          $third_ca = $score['third_ca'] ?? 0;
          $exam = $score['exam'] ?? 0;
          $total = $first_ca + $second_ca + $third_ca + $exam;
          $grade = $resultModel->calculateGrade($total);
          $remark = $resultModel->calculateRemarks($total);
        ?>
        <tr>
          <td><?= htmlspecialchars($score['subject_name']) ?></td>
          <td><?= $first_ca > 0 ? htmlspecialchars($first_ca) : '-' ?></td>
          <td><?= $second_ca > 0 ? htmlspecialchars($second_ca) : '-' ?></td>
          <td><?= $third_ca > 0 ? htmlspecialchars($third_ca) : '-' ?></td>
          <td><?= $exam > 0 ? htmlspecialchars($exam) : '-' ?></td>
          <td><?= htmlspecialchars($total) ?></td>
          <td><?= htmlspecialchars($grade) ?></td>
          <td><?= htmlspecialchars($remark) ?></td>
        </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>

  <!-- SKILLS ASSESSMENT -->
  <?php if($skills): ?>
  <div class="assessment-section">
    <div class="assessment-title">Skills Assessment (Rating: 1-5)</div>
    <table class="assessment-table">
      <tr>
        <?php 
        $skillCount = 0;
        foreach($skillNames as $index => $skillName): 
          if($skillCount >= 6) break; // First 6 skills in first row
        ?>
          <th><?= htmlspecialchars($skillName['skill_name']) ?></th>
        <?php 
          $skillCount++;
        endforeach; 
        ?>
      </tr>
      <tr>
        <?php 
        for($i = 1; $i <= 6; $i++): 
          $skillColumn = 'skill' . $i;
          $skillValue = $skills[$skillColumn] ?? '-';
        ?>
          <td><?= htmlspecialchars($skillValue) ?></td>
        <?php endfor; ?>
      </tr>
    </table>
  </div>

  <div class="assessment-section">
    <table class="assessment-table">
      <tr>
        <?php 
        $skillCount = 0;
        foreach($skillNames as $index => $skillName): 
          if($index < 6) continue; // Skip first 6
          if($skillCount >= 5) break; // Next 5 skills
        ?>
          <th><?= htmlspecialchars($skillName['skill_name']) ?></th>
        <?php 
          $skillCount++;
        endforeach; 
        ?>
      </tr>
      <tr>
        <?php 
        for($i = 7; $i <= 11; $i++): 
          $skillColumn = 'skill' . $i;
          $skillValue = $skills[$skillColumn] ?? '-';
        ?>
          <td><?= htmlspecialchars($skillValue) ?></td>
        <?php endfor; ?>
      </tr>
    </table>
  </div>
  <?php endif; ?>

  <!-- COMMENTS -->
  <div class="comments">
    <div class="comment-box">
      <span>Principal's Comment:</span> An impressive performance. Keep striving for excellence.
    </div>
  </div>

  <!-- SIGNATURES -->
  <div class="signatures">
    <div class="signature-box">
      <div class="signature-line">Principal's Signature</div>
    </div>
  </div>

</div>

<?php endforeach; ?>

</body>
</html>
