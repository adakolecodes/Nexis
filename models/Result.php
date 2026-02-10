<?php

class Result{
    
    //Add scores (registration_number	session	term	class_name	subject_name	first_ca	second_ca	third_ca	exam)
    function addScores($pdo, $registration_number, $session, $term, $class_name, $subject_name, $first_ca = null, $second_ca = null, $third_ca = null, $exam = null){
        $sql = "INSERT INTO scores (registration_number, session, term, class_name, subject_name, first_ca, second_ca, third_ca, exam) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $executed = $stmt->execute([
            $registration_number,
            $session,
            $term,
            $class_name,
            $subject_name,
            $first_ca,
            $second_ca,
            $third_ca,
            $exam
        ]);

        return $executed && $stmt->rowCount() > 0;
    }

    //Update scores for an existing record
    function updateScores($pdo, $registration_number, $session, $term, $class_name, $subject_name, $first_ca = null, $second_ca = null, $third_ca = null, $exam = null){
        $sql = "UPDATE scores SET first_ca = ?, second_ca = ?, third_ca = ?, exam = ? WHERE registration_number = ? AND session = ? AND term = ? AND class_name = ? AND subject_name = ?";
        $stmt = $pdo->prepare($sql);
        $executed = $stmt->execute([
            $first_ca,
            $second_ca,
            $third_ca,
            $exam,
            $registration_number,
            $session,
            $term,
            $class_name,
            $subject_name
        ]);

        return $executed && $stmt->rowCount() > 0;
    }

    function getIndividualScores($pdo, $registration_number, $session, $term, $class_name, $subject_name){
        $sql = "SELECT * FROM scores WHERE registration_number = ? AND session = ? AND term = ? AND class_name = ? AND subject_name = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $registration_number,
            $session,
            $term,
            $class_name,
            $subject_name
        ]);
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    //Get all scores for a specific session, term, class, and subject
    function getScoresBySessionTermClassSubject($pdo, $session, $term, $class_name, $subject_name){
        $sql = "SELECT * FROM scores WHERE session = ? AND term = ? AND class_name = ? AND subject_name = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $session,
            $term,
            $class_name,
            $subject_name
        ]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    //Get all scores
    function getAllScores($pdo){
        $sql = "SELECT * FROM scores";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    //Get all scores with student names
    function getAllScoresWithStudentNames($pdo){
        $sql = "SELECT scores.*, students.first_name, students.surname 
                FROM scores 
                INNER JOIN students ON scores.registration_number = students.registration_number";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    //Get scores with student names by session, term, class, and subject
    function getScoresWithStudentNamesBySessionTermClassSubject($pdo, $session, $term, $class_name, $subject_name){
        $sql = "SELECT scores.*, students.first_name, students.surname 
                FROM scores 
                INNER JOIN students ON scores.registration_number = students.registration_number 
                WHERE scores.session = ? AND scores.term = ? AND scores.class_name = ? AND scores.subject_name = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $session,
            $term,
            $class_name,
            $subject_name
        ]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    //Check if scores already exist for a student in a specific session, term, class, and subject
    function scoresExist($pdo, $registration_number, $session, $term, $class_name, $subject_name){
        $sql = "SELECT COUNT(*) FROM scores WHERE registration_number = ? AND session = ? AND term = ? AND class_name = ? AND subject_name = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $registration_number,
            $session,
            $term,
            $class_name,
            $subject_name
        ]);
        
        return $stmt->fetchColumn() > 0;
    }

    //Add skills (registration_number, session, term, class_name, skill1-skill11)
    function addSkills($pdo, $registration_number, $session, $term, $class_name, $skill1 = null, $skill2 = null, $skill3 = null, $skill4 = null, $skill5 = null, $skill6 = null, $skill7 = null, $skill8 = null, $skill9 = null, $skill10 = null, $skill11 = null){
        $sql = "INSERT INTO skills (registration_number, session, term, class_name, skill1, skill2, skill3, skill4, skill5, skill6, skill7, skill8, skill9, skill10, skill11) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $executed = $stmt->execute([
            $registration_number,
            $session,
            $term,
            $class_name,
            $skill1,
            $skill2,
            $skill3,
            $skill4,
            $skill5,
            $skill6,
            $skill7,
            $skill8,
            $skill9,
            $skill10,
            $skill11
        ]);

        return $executed && $stmt->rowCount() > 0;
    }

    //Create a function to update skills for an existing record
    function updateSkills($pdo, $registration_number, $session, $term, $class_name, $skill1 = null, $skill2 = null, $skill3 = null, $skill4 = null, $skill5 = null, $skill6 = null, $skill7 = null, $skill8 = null, $skill9 = null, $skill10 = null, $skill11 = null){
        $sql = "UPDATE skills SET skill1 = ?, skill2 = ?, skill3 = ?, skill4 = ?, skill5 = ?, skill6 = ?, skill7 = ?, skill8 = ?, skill9 = ?, skill10 = ?, skill11 = ? WHERE registration_number = ? AND session = ? AND term = ? AND class_name = ?";
        $stmt = $pdo->prepare($sql);
        $executed = $stmt->execute([
            $skill1,
            $skill2,
            $skill3,
            $skill4,
            $skill5,
            $skill6,
            $skill7,
            $skill8,
            $skill9,
            $skill10,
            $skill11,
            $registration_number,
            $session,
            $term,
            $class_name
        ]);

        return $executed && $stmt->rowCount() > 0;
    }

    //Create function to get skills list from skill_names table
    function getSkillNames($pdo){
        $sql = "SELECT * FROM skill_names";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    //Get individual skills for a student
    function getIndividualSkills($pdo, $registration_number, $session, $term, $class_name){
        $sql = "SELECT * FROM skills WHERE registration_number = ? AND session = ? AND term = ? AND class_name = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $registration_number,
            $session,
            $term,
            $class_name
        ]);
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    //Check if skills already exist for a student in a specific session, term, and class
    function skillsExist($pdo, $registration_number, $session, $term, $class_name){
        $sql = "SELECT COUNT(*) FROM skills WHERE registration_number = ? AND session = ? AND term = ? AND class_name = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $registration_number,
            $session,
            $term,
            $class_name
        ]);
        
        return $stmt->fetchColumn() > 0;
    }

    //Calculate grade based on total score
    function calculateGrade($total_score){
        if($total_score >= 75){
            return 'A1';
        } elseif($total_score >= 70){
            return 'B2';
        } elseif($total_score >= 65){
            return 'B3';
        } elseif($total_score >= 60){
            return 'C4';
        } elseif($total_score >= 55){
            return 'C5';
        }elseif($total_score >= 50){
            return 'C6';
        } elseif($total_score >= 45){
            return 'D7';
        } elseif($total_score >= 40){
            return 'E8';
        } elseif($total_score >= 0){
            return 'F9';
        } else {
            return 'Invalid Score';
        }
    }

    //Calculate remarks based on total score
    function calculateRemarks($total_score){
        if($total_score >= 75){
            return 'Excellent';
        } elseif($total_score >= 70){
            return 'Very Good';
        } elseif($total_score >= 65){
            return 'Good';
        } elseif($total_score >= 60){
            return 'Credit';
        } elseif($total_score >= 55){
            return 'Credit';
        }elseif($total_score >= 50){
            return 'Credit';
        } elseif($total_score >= 45){
            return 'Pass';
        } elseif($total_score >= 40){
            return 'Pass';
        } elseif($total_score >= 0){
            return 'Fail';
        } else {
            return 'Invalid Score';
        }
    }

    //Get all scores for a student by registration number, session, term, and class
    function getStudentAllScoresBySessionTermClass($pdo, $registration_number, $session, $term, $class_name){
        $sql = "SELECT * FROM scores WHERE registration_number = ? AND session = ? AND term = ? AND class_name = ? ORDER BY subject_name";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $registration_number,
            $session,
            $term,
            $class_name
        ]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    //Get student result summary (includes total average, position, etc.)
    function getStudentResultSummary($pdo, $registration_number, $session, $term, $class_name){
        // Get all scores for the student
        $scores = $this->getStudentAllScoresBySessionTermClass($pdo, $registration_number, $session, $term, $class_name);
        
        $total = 0;
        $count = 0;
        
        foreach($scores as $score){
            $subject_total = ($score['first_ca'] ?? 0) + ($score['second_ca'] ?? 0) + ($score['third_ca'] ?? 0) + ($score['exam'] ?? 0);
            $total += $subject_total;
            $count++;
        }
        
        $average = $count > 0 ? round($total / $count, 2) : 0;
        
        return [
            'total' => $total,
            'average' => $average,
            'subject_count' => $count
        ];
    }
}