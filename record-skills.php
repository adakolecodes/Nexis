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

$_SESSION['session'] = $_GET['session'];
$_SESSION['term'] = $_GET['term'];
$_SESSION['class_name'] = $_GET['class_name'];

// Create instances
$studentModel = new Student();
$resultModel = new Result();
//Get all students
$class_name = $_SESSION['class_name'];
$students = $studentModel->getStudentsByClass($class_name, $pdo);
$skillNames = $resultModel->getSkillNames($pdo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" href="assets/images/logo.jpg" type="image/png">
    <meta charset="UTF-8">
    <title>Record Skills for <?= htmlspecialchars($_SESSION['class_name']) ?></title>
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
            <h1 class="page-title">Record Skills for <?= htmlspecialchars($_SESSION['class_name']) ?></h1>
            <p>Session: <?= htmlspecialchars($_SESSION['session']) ?> | Term: <?= htmlspecialchars($_SESSION['term']) ?></p>
        </div>

        <!-- Alert Message -->
        <?php include 'components/AlertMessage.php'; ?>

        <!-- Skills Table -->
        <div class="table-container">
            <h3 class="mb-4">Student Skills</h3>
            <form action="processes/input-skills-process.php" method="POST">
                <div class="modal-body">
                    <div hidden>
                        <input type="hidden" name="session" value="<?= htmlspecialchars($_SESSION['session']) ?>" readonly>
                        <input type="hidden" name="term" value="<?= htmlspecialchars($_SESSION['term']) ?>" readonly>
                        <input type="hidden" name="class_name" value="<?= htmlspecialchars($_SESSION['class_name']) ?>" readonly>
                    </div>
                    <!-- Students Skills Table -->
                    <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                        <table class="table table-bordered table-hover">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th>Student Name</th>
                                    <th>Reg. Number</th>
                                    <?php foreach($skillNames as $index => $skillName): ?>
                                        <th><?= htmlspecialchars($skillName['skill_name']) ?></th>
                                    <?php endforeach; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($students as $student): 
                                    
                                    $skills = $resultModel->getIndividualSkills($pdo, $student['registration_number'], $_SESSION['session'], $_SESSION['term'], $_SESSION['class_name']);
                                    
                                    ?>
                                    <tr>
                                        <td><?= htmlspecialchars($student['first_name'] . ' ' . $student['surname']) ?></td>
                                        <td><?= htmlspecialchars($student['registration_number']) ?></td>

                                        <?php foreach($skillNames as $index => $skillName): 
                                            $skillColumn = 'skill' . ($index + 1);
                                            ?>
                                            <td>
                                                <input type="number" class="form-control form-control-sm" 
                                                       name="<?= $skillColumn ?>[<?= htmlspecialchars($student['registration_number']) ?>]" 
                                                       min="1" max="5" 
                                                       placeholder="<?= htmlspecialchars($skillName['skill_name']) ?>" 
                                                       value="<?= htmlspecialchars($skills[$skillColumn] ?? '') ?>">
                                            </td>
                                        <?php endforeach; ?>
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
                    <button type="submit" name="saveSkills" class="btn btn-primary-custom ms-2">
                        <i class="bi bi-save"></i> Save Skills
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
