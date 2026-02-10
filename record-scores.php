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

if(!isset($_GET['session']) || !isset($_GET['term']) || !isset($_GET['class_name']) || !isset($_GET['subject_name'])){
    $_SESSION['error'] = "Missing required parameters.";
    header("Location: result-management.php");
    exit();
}

$_SESSION['session'] = $_GET['session'];
$_SESSION['term'] = $_GET['term'];
$_SESSION['class_name'] = $_GET['class_name'];
$_SESSION['subject_name'] = $_GET['subject_name'];


// Create instances
$studentModel = new Student();
$resultModel = new Result();
//Get all students
$class_name = $_SESSION['class_name'];
$students = $studentModel->getStudentsByClass($class_name, $pdo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" href="assets/images/logo.jpg" type="image/png">
    <meta charset="UTF-8">
    <title>Record Scores for <?= htmlspecialchars($_SESSION['class_name']) ?> - <?= htmlspecialchars($_SESSION['subject_name']) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="dashboard-page">
    <!-- Side Bar -->
    <?php include_once "components/SideBar.php"; ?>

    <!-- Main Content -->
    <main class="main-content">
        <div class="page-header d-flex justify-content-between align-items-center mb-4">
            <h1 class="page-title">Record Scores for <?= htmlspecialchars($_SESSION['class_name']) ?> - <?= htmlspecialchars($_SESSION['subject_name']) ?></h1>
            <p>Session: <?= htmlspecialchars($_SESSION['session']) ?> | Term: <?= htmlspecialchars($_SESSION['term']) ?></p>
        </div>

        <!-- Alert Message -->
        <?php include 'components/AlertMessage.php'; ?>

        <!-- Scores Table -->
        <div class="table-container">
            <h3 class="mb-4">Student Scores</h3>
            <form action="processes/input-scores-process.php" method="POST">
                <div class="modal-body">
                    <div hidden>
                        <input type="hidden" name="session" value="<?= htmlspecialchars($_SESSION['session']) ?>" readonly>
                        <input type="hidden" name="term" value="<?= htmlspecialchars($_SESSION['term']) ?>" readonly>
                        <input type="hidden" name="class_name" value="<?= htmlspecialchars($_SESSION['class_name']) ?>" readonly>
                        <input type="hidden" name="subject_name" value="<?= htmlspecialchars($_SESSION['subject_name']) ?>" readonly>
                    </div>
                    <!-- Students Scores Table -->
                    <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                        <table class="table table-bordered table-hover">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th>Student Name</th>
                                    <th>Reg. Number</th>
                                    <th>First CA</th>
                                    <th>Second CA</th>
                                    <th>Third CA</th>
                                    <th>Exam</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($students as $student): 
                                    
                                    $scores = $resultModel->getIndividualScores($pdo, $student['registration_number'], $_SESSION['session'], $_SESSION['term'], $_SESSION['class_name'], $_SESSION['subject_name']);
                                    
                                    ?>
                                    <tr>
                                        <td><?= htmlspecialchars($student['first_name'] . ' ' . $student['surname']) ?></td>
                                        <td><?= htmlspecialchars($student['registration_number']) ?></td>

                                        <td>
                                            <input type="number" class="form-control form-control-sm" name="first_ca[<?= htmlspecialchars($student['registration_number']) ?>]" min="0" max="10" placeholder="First CA" value="<?= htmlspecialchars($scores['first_ca'] ?? '') ?>">
                                        </td>
                                        <td>
                                            <input type="number" class="form-control form-control-sm" name="second_ca[<?= htmlspecialchars($student['registration_number']) ?>]" min="0" max="10" placeholder="Second CA" value="<?= htmlspecialchars($scores['second_ca'] ?? '') ?>">
                                        </td>
                                        <td>
                                            <input type="number" class="form-control form-control-sm" name="third_ca[<?= htmlspecialchars($student['registration_number']) ?>]" min="0" max="10" placeholder="Third CA" value="<?= htmlspecialchars($scores['third_ca'] ?? '') ?>">
                                        </td>
                                        <td>
                                            <input type="number" class="form-control form-control-sm" name="exam[<?= htmlspecialchars($student['registration_number']) ?>]" min="0" max="100" placeholder="Exam" value="<?= htmlspecialchars($scores['exam'] ?? '') ?>">
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer mt-3">
                    <a href="result-management.php" class="btn btn-secondary-custom">
                        <i class="bi bi-x-circle"></i> Cancel
                    </a>
                    <button type="submit" name="saveScores" class="btn btn-primary-custom ms-2">
                        <i class="bi bi-save"></i> Save Scores
                    </button>
                </div>
            </form>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('show');
        }

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const toggle = document.querySelector('.mobile-menu-toggle');
            
            if (window.innerWidth <= 991) {
                if (!sidebar.contains(event.target) && !toggle.contains(event.target)) {
                    sidebar.classList.remove('show');
                }
            }
        });

        // Handle active nav link
        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', function(e) {
                document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));
                this.classList.add('active');
            });
        });
    </script>
</body>
</html>
