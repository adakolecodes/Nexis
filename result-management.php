<?php
session_start();
require_once "config/db-connect.php";
require_once "models/Student.php";
require_once "models/ClassModel.php";
require_once "models/Result.php";

// Protect page from unauthorized access
if(!isset($_SESSION['id'])){
   header("Location: index.php");
   exit();
}

// Create instances
$studentModel = new Student();
$classModel = new ClassModel();
$resultModel = new Result();

//Get all classes
$classes = $classModel->getAllClasses($pdo);
//Get all scores
$scores = $resultModel->getAllScoresWithStudentNames($pdo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" href="assets/images/logo.jpg" type="image/png">
    <meta charset="UTF-8">
    <title>Results Management - Nexis School Admin</title>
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
            <h1 class="page-title">Results Management</h1>
            <div class="d-flex gap-2">
                <button class="btn btn-secondary-custom" data-bs-toggle="modal" data-bs-target="#viewResultsModal">
                    <i class="bi bi-clipboard-data"></i> View Single Result
                </button>
                <button class="btn btn-info text-white" data-bs-toggle="modal" data-bs-target="#viewAllResultsModal">
                    <i class="bi bi-printer"></i> Bulk Print Results
                </button>
                <button class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#inputScoresModal">
                    <i class="bi bi-pencil-square"></i> Input Scores
                </button>
                <button class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#inputSkillsModal">
                    <i class="bi bi-pencil-square"></i> Input Skills
                </button>
            </div>
        </div>

        <!-- Alert Message -->
        <?php include 'components/AlertMessage.php'; ?>

        <!-- Filter / Search Section -->
        <div class="table-container mb-4">
            <h3 class="mb-4"><i class="bi bi-funnel"></i> Filter / Search Scores</h3>
            <div class="row g-3">
                <div class="col-md-4 col-lg-2">
                    <label for="filter_session" class="form-label">Session</label>
                    <select id="filter_session" class="form-select">
                        <option value="">All Sessions</option>
                        <option value="2024/2025">2024/2025</option>
                        <option value="2023/2024">2023/2024</option>
                        <option value="2022/2023">2022/2023</option>
                    </select>
                </div>

                <div class="col-md-4 col-lg-2">
                    <label for="filter_term" class="form-label">Term</label>
                    <select id="filter_term" class="form-select">
                        <option value="">All Terms</option>
                        <option value="First Term">First Term</option>
                        <option value="Second Term">Second Term</option>
                        <option value="Third Term">Third Term</option>
                    </select>
                </div>

                <div class="col-md-4 col-lg-2">
                    <label for="filter_class" class="form-label">Class</label>
                    <select id="filter_class" class="form-select">
                        <option value="">All Classes</option>
                        <option value="SS1">SS1</option>
                        <option value="SS2">SS2</option>
                        <option value="SS3">SS3</option>
                    </select>
                </div>

                <div class="col-md-4 col-lg-2">
                    <label for="filter_branch" class="form-label">Branch</label>
                    <select id="filter_branch" class="form-select">
                        <option value="">All Branches</option>
                        <option value="Nursery">Nursery</option>
                        <option value="Primary">Primary</option>
                        <option value="Secondary">Secondary</option>
                    </select>
                </div>

                <div class="col-md-4 col-lg-2">
                    <label for="filter_subject" class="form-label">Subject</label>
                    <select id="filter_subject" class="form-select">
                        <option value="">All Subjects</option>
                        <option value="Mathematics">Mathematics</option>
                        <option value="English">English</option>
                        <option value="Physics">Physics</option>
                        <option value="Chemistry">Chemistry</option>
                    </select>
                </div>

                <div class="col-md-4 col-lg-2">
                    <label for="filter_assessment" class="form-label">Assessment Type</label>
                    <select id="filter_assessment" class="form-select">
                        <option value="">All Types</option>
                        <option value="1st CA">1st CA</option>
                        <option value="2nd CA">2nd CA</option>
                        <option value="Exam">Exam</option>
                    </select>
                </div>

                <div class="col-12">
                    <button class="btn btn-secondary-custom">
                        <i class="bi bi-search"></i> Search
                    </button>
                    <button class="btn btn-outline-secondary ms-2">
                        <i class="bi bi-arrow-clockwise"></i> Reset
                    </button>
                </div>
            </div>
        </div>

        <!-- Scores Table -->
        <div class="table-container">
            <h3 class="mb-4">Student Scores</h3>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Student Name</th>
                            <th>Reg. Number</th>
                            <th>Session</th>
                            <th>Term</th>
                            <th>Class</th>
                            <th>Subject</th>
                            <th class="text-center">1st CA</th>
                            <th class="text-center">2nd CA</th>
                            <th class="text-center">3rd CA</th>
                            <th class="text-center">Exam</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($scores as $score): ?>
                            <tr>
                                <td><?= htmlspecialchars($score['first_name'] . ' ' . $score['surname']) ?></td>
                                <td><?= htmlspecialchars($score['registration_number']) ?></td>
                                <td><?= htmlspecialchars($score['session']) ?></td>
                                <td><?= htmlspecialchars($score['term']) ?></td>
                                <td><?= htmlspecialchars($score['class_name']) ?></td>
                                <td><?= htmlspecialchars($score['subject_name']) ?></td>
                                <td><?= htmlspecialchars($score['first_ca'] ?? 'N/A') ?></td>
                                <td><?= htmlspecialchars($score['second_ca'] ?? 'N/A') ?></td>
                                <td><?= htmlspecialchars($score['third_ca'] ?? 'N/A') ?></td>
                                <td><?= htmlspecialchars($score['exam'] ?? 'N/A') ?></td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-primary-custom" data-bs-toggle="modal" data-bs-target="#editScoreModal1<?= $score['id'] ?>">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </button>
                                </td>
                            </tr>




                            <!-- EDIT SCORE MODAL 1 -->
                            <div class="modal fade" id="editScoreModal1<?= $score['id'] ?>" tabindex="-1" aria-labelledby="editScoreModalLabel1<?= $score['id'] ?>" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="editScoreModalLabel1<?= $score['id'] ?>">Edit Score</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form action="processes/update-scores-process.php" method="POST">
                                            <div class="modal-body">
                                                <div hidden>
                                                    <input type="hidden" name="registration_number" value="<?= htmlspecialchars($score['registration_number']) ?>" readonly>
                                                    <input type="hidden" name="session" value="<?= htmlspecialchars($score['session']) ?>" readonly>
                                                    <input type="hidden" name="term" value="<?= htmlspecialchars($score['term']) ?>" readonly>
                                                    <input type="hidden" name="class_name" value="<?= htmlspecialchars($score['class_name']) ?>" readonly>
                                                    <input type="hidden" name="subject_name" value="<?= htmlspecialchars($score['subject_name']) ?>" readonly>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="first_Ca<?= $score['id'] ?>" class="form-label">First CA</label>
                                                    <input type="number" id="first_Ca<?= $score['id'] ?>" name="first_ca" class="form-control" value="<?= htmlspecialchars($score['first_ca'] ?? '') ?>" min="0" max="100">
                                                </div>
                                                <div class="mb-3">
                                                    <label for="second_Ca<?= $score['id'] ?>" class="form-label">Second CA</label>
                                                    <input type="number" id="second_Ca<?= $score['id'] ?>" name="second_ca" class="form-control" value="<?= htmlspecialchars($score['second_ca'] ?? '') ?>" min="0" max="100">
                                                </div>
                                                <div class="mb-3">
                                                    <label for="third_Ca<?= $score['id'] ?>" class="form-label">Third CA</label>
                                                    <input type="number" id="third_Ca<?= $score['id'] ?>" name="third_ca" class="form-control" value="<?= htmlspecialchars($score['third_ca'] ?? '') ?>" min="0" max="100">
                                                </div>
                                                <div class="mb-3">
                                                    <label for="exam<?= $score['id'] ?>" class="form-label">Exam</label>
                                                    <input type="number" id="exam<?= $score['id'] ?>" name="exam" class="form-control" value="<?= htmlspecialchars($score['exam'] ?? '') ?>" min="0" max="100">
                                                </div>
                                            </div>

                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary-custom" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" name="updateScore" class="btn btn-primary-custom">
                                                    <i class="bi bi-save"></i> Update Score
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- GO TO RECORD SCORES MODAL -->
    <div class="modal fade" id="inputScoresModal" tabindex="-1" aria-labelledby="inputScoresModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="inputScoresModalLabel">
                        <i class="bi bi-pencil-square"></i> Input Student Scores
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="record-scores.php" method="GET">
                    <div class="modal-body">
                        <!-- Filters Section -->
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="session" class="form-label">Session</label>
                                <select class="form-select" id="session" name="session" required>
                                    <option value="" selected disabled>Select Session</option>
                                    <option value="2024/2025">2024/2025</option>
                                    <option value="2025/2026">2025/2026</option>
                                    <option value="2026/2027">2026/2027</option>
                                    <option value="2027/2028">2027/2028</option>
                                    <option value="2028/2029">2028/2029</option>
                                    <option value="2029/2030">2029/2030</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="term" class="form-label">Term</label>
                                <select class="form-select" id="term" name="term" required>
                                    <option value="" selected disabled>Select Term</option>
                                    <option value="First">First Term</option>
                                    <option value="Second">Second Term</option>
                                    <option value="Third">Third Term</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="class_name" class="form-label">Class</label>
                                <select class="form-select" id="class_name" name="class_name" required>
                                    <option value="" selected disabled>Select Class</option>
                                    <?php foreach($classes as $class): ?>
                                        <option value="<?= htmlspecialchars($class['class_name']) ?>"><?= htmlspecialchars($class['class_name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="subject_name" class="form-label">Subject</label>
                                <select class="form-select" id="subject_name" name="subject_name" required>
                                    <option value="">Select Subject</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary-custom" data-bs-dismiss="modal">
                            <i class="bi bi-x-circle"></i> Cancel
                        </button>
                        <button type="submit" name="saveScores" class="btn btn-primary-custom">
                            <i class="bi bi-save"></i> Continue to Input Scores
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- GO TO RECORD SKILLS MODAL -->
    <div class="modal fade" id="inputSkillsModal" tabindex="-1" aria-labelledby="inputSkillsModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="inputSkillsModalLabel">
                        <i class="bi bi-pencil-square"></i> Input Student Skills
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="record-skills.php" method="GET">
                    <div class="modal-body">
                        <!-- Filters Section -->
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="session" class="form-label">Session</label>
                                <select class="form-select" id="session" name="session" required>
                                    <option value="" selected disabled>Select Session</option>
                                    <option value="2024/2025">2024/2025</option>
                                    <option value="2025/2026">2025/2026</option>
                                    <option value="2026/2027">2026/2027</option>
                                    <option value="2027/2028">2027/2028</option>
                                    <option value="2028/2029">2028/2029</option>
                                    <option value="2029/2030">2029/2030</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="term" class="form-label">Term</label>
                                <select class="form-select" id="term" name="term" required>
                                    <option value="" selected disabled>Select Term</option>
                                    <option value="First">First Term</option>
                                    <option value="Second">Second Term</option>
                                    <option value="Third">Third Term</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="class_name" class="form-label">Class</label>
                                <select class="form-select" id="class_name" name="class_name" required>
                                    <option value="" selected disabled>Select Class</option>
                                    <?php foreach($classes as $class): ?>
                                        <option value="<?= htmlspecialchars($class['class_name']) ?>"><?= htmlspecialchars($class['class_name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary-custom" data-bs-dismiss="modal">
                            <i class="bi bi-x-circle"></i> Cancel
                        </button>
                        <button type="submit" name="saveSkills" class="btn btn-primary-custom">
                            <i class="bi bi-save"></i> Continue to Input Skills
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- VIEW RESULTS MODAL -->
    <div class="modal fade" id="viewResultsModal" tabindex="-1" aria-labelledby="viewResultsModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewResultsModalLabel">
                        <i class="bi bi-clipboard-data"></i> View Student Results
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="view-results.php" method="GET" target="_blank">
                    <div class="modal-body">
                        <!-- Filter Section -->
                        <div class="col-md-12 mb-3">
                            <label for="session" class="form-label">Session</label>
                            <select class="form-select" id="session" name="session" required>
                                <option value="" selected disabled>Select Session</option>
                                <option value="2024/2025">2024/2025</option>
                                    <option value="2025/2026">2025/2026</option>
                                    <option value="2026/2027">2026/2027</option>
                                    <option value="2027/2028">2027/2028</option>
                                    <option value="2028/2029">2028/2029</option>
                                    <option value="2029/2030">2029/2030</option>
                            </select>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label for="term" class="form-label">Term</label>
                            <select name="term" id="term" class="form-select" required>
                                <option value="" selected disabled>Select Term</option>
                                <option value="First">First</option>
                                <option value="Second">Second</option>
                                <option value="Third">Third</option>
                            </select>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label for="view_class_name" class="form-label">Class</label>
                            <select name="class_name" id="view_class_name" class="form-select" required>
                                <option value="" selected disabled>Select Class</option>
                                <?php foreach($classes as $class): ?>
                                    <option value="<?= htmlspecialchars($class['class_name']) ?>"><?= htmlspecialchars($class['class_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label for="registration_number" class="form-label">Student</label>
                            <select name="registration_number" id="registration_number" class="form-select" required>
                                <option value="" selected disabled>Select Class First</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <button class="btn btn-primary-custom" type="submit" name="viewResult">
                                <i class="bi bi-search"></i> View Result
                            </button>
                        </div>
                    </div>
                </form>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary-custom" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Close
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- VIEW ALL RESULTS MODAL (BULK PRINT) -->
    <div class="modal fade" id="viewAllResultsModal" tabindex="-1" aria-labelledby="viewAllResultsModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewAllResultsModalLabel">
                        <i class="bi bi-printer"></i> Bulk Print Student Results
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="view-all-results.php" method="GET" target="_blank">
                    <div class="modal-body">
                        <p class="text-muted mb-3">
                            <i class="bi bi-info-circle"></i> This will open all student results for the selected class in a single page for bulk printing.
                        </p>
                        <!-- Filter Section -->
                        <div class="col-md-12 mb-3">
                            <label for="bulk_session" class="form-label">Session</label>
                            <select class="form-select" id="bulk_session" name="session" required>
                                <option value="" selected disabled>Select Session</option>
                                <option value="2024/2025">2024/2025</option>
                                <option value="2025/2026">2025/2026</option>
                                <option value="2026/2027">2026/2027</option>
                                <option value="2027/2028">2027/2028</option>
                                <option value="2028/2029">2028/2029</option>
                                <option value="2029/2030">2029/2030</option>
                            </select>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label for="bulk_term" class="form-label">Term</label>
                            <select name="term" id="bulk_term" class="form-select" required>
                                <option value="" selected disabled>Select Term</option>
                                <option value="First">First</option>
                                <option value="Second">Second</option>
                                <option value="Third">Third</option>
                            </select>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label for="bulk_class_name" class="form-label">Class</label>
                            <select name="class_name" id="bulk_class_name" class="form-select" required>
                                <option value="" selected disabled>Select Class</option>
                                <?php foreach($classes as $class): ?>
                                    <option value="<?= htmlspecialchars($class['class_name']) ?>"><?= htmlspecialchars($class['class_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-12">
                            <button class="btn btn-primary-custom" type="submit">
                                <i class="bi bi-printer"></i> Open Bulk Print View
                            </button>
                        </div>
                    </div>
                </form>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary-custom" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Close
                    </button>
                </div>
            </div>
        </div>
    </div>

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

        // Load subjects dynamically when class is selected
        document.getElementById('class_name').addEventListener('change', function() {
            const className = this.value;
            const subjectSelect = document.getElementById('subject_name');
            
            // Clear existing options
            subjectSelect.innerHTML = '<option value="">Loading...</option>';
            
            if (className) {
                // Fetch subjects for the selected class
                fetch('processes/get-subjects-by-class.php?class_name=' + encodeURIComponent(className))
                    .then(response => response.json())
                    .then(data => {
                        subjectSelect.innerHTML = '<option value="">Select Subject</option>';
                        
                        if (data.success && data.subjects.length > 0) {
                            data.subjects.forEach(subject => {
                                const option = document.createElement('option');
                                option.value = subject.subject_name;
                                option.textContent = subject.subject_name;
                                subjectSelect.appendChild(option);
                            });
                        } else {
                            subjectSelect.innerHTML = '<option value="">No subjects found</option>';
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching subjects:', error);
                        subjectSelect.innerHTML = '<option value="">Error loading subjects</option>';
                    });
            } else {
                subjectSelect.innerHTML = '<option value="">Select Subject</option>';
            }
        });

        // Load students dynamically when class is selected in view results modal
        document.getElementById('view_class_name').addEventListener('change', function() {
            const className = this.value;
            const studentSelect = document.getElementById('registration_number');
            
            // Clear existing options
            studentSelect.innerHTML = '<option value="">Loading...</option>';
            
            if (className) {
                // Fetch students for the selected class
                fetch('processes/get-students-by-class.php?class_name=' + encodeURIComponent(className))
                    .then(response => response.json())
                    .then(data => {
                        studentSelect.innerHTML = '<option value="">Select Student</option>';
                        
                        if (data.length > 0) {
                            data.forEach(student => {
                                const option = document.createElement('option');
                                option.value = student.registration_number;
                                option.textContent = student.first_name + ' ' + student.surname + ' (' + student.registration_number + ')';
                                studentSelect.appendChild(option);
                            });
                        } else {
                            studentSelect.innerHTML = '<option value="">No students found</option>';
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching students:', error);
                        studentSelect.innerHTML = '<option value="">Error loading students</option>';
                    });
            } else {
                studentSelect.innerHTML = '<option value="">Select Class First</option>';
            }
        });
    </script>
</body>
</html>
