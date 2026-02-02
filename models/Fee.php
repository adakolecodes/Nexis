<?php

class Fee{
    function getTotalAmountPaid($pdo){
        $sql = "SELECT SUM(amount_paid) AS totalAmountPaid FROM fee_records";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        $totalAmountPaid = $stmt->fetch(PDO::FETCH_ASSOC);
        return (float)$totalAmountPaid['totalAmountPaid'];
    }

    //Create Fee Structure
    function createFeeStructure($term, $class_name, $division, $gender, $fee_amount, $pdo){
        $sql = "INSERT INTO fee_structure (term, class_name, division, gender, fee_amount) VALUES (?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$term, $class_name, $division, $gender, $fee_amount]);
        return $stmt->rowCount() > 0;
    }

    //Check if Fee Structure exists
    function feeStructureExists($term, $class_name, $division, $gender, $pdo){
        $sql = "SELECT COUNT(*) FROM fee_structure WHERE term = ? AND class_name = ? AND division = ? AND gender = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$term, $class_name, $division, $gender]);
        return $stmt->rowCount() > 0;
    }

    //Edit Fee Structure by ID
    function editFeeStructureById($id, $term, $class_name, $division, $gender, $fee_amount, $pdo){
        $sql = "UPDATE fee_structure SET term = ?, class_name = ?, division = ?, gender = ?, fee_amount = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$term, $class_name, $division, $gender, $fee_amount, $id]);
        return $stmt->rowCount() > 0;
    }

    //Get all Fee Structure
    function getAllFeeStructures($pdo){
        $sql = "SELECT * FROM fee_structure ORDER BY id DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        $feeStructures = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $feeStructures;
    }


    //Get fee structure by term and class
    function getFeeStructureByTermAndClass($term, $class_name, $pdo){
        $sql = "SELECT * FROM fee_structure WHERE term = ? AND class_name = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$term, $class_name]);
        $feeStructures = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $feeStructures;
    }


    //Create Fee Record
    function createFeeRecord($session, $term, $class_name, $fee_amount, $amount_paid, $date_of_payment, $discount, $payment_method, $bank, $pdo){
        $sql = "INSERT INTO fee_records (session, term, class_name, fee_amount, amount_paid, date_of_payment, discount, payment_method, bank)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$session, $term, $class_name, $fee_amount, $amount_paid, $date_of_payment, $discount, $payment_method, $bank]);
        return $stmt->rowCount() > 0;
    }


    //Get all fee records
    function getAllFeeRecords($pdo){
        $sql = "SELECT * FROM fee_records ORDER BY id DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        $feeRecords = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $feeRecords;
    }


    //Edit fee record by ID
    function editFeeRecordById($id, $session, $term, $class_name, $fee_amount, $amount_paid, $date_of_payment, $discount, $payment_method, $bank, $pdo){
        $sql = "UPDATE fee_records SET session = ?, term = ?, class_name = ?, fee_amount = ?, amount_paid = ?, date_of_payment = ?, discount = ?, payment_method = ?, bank = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$session, $term, $class_name, $fee_amount, $amount_paid, $date_of_payment, $discount, $payment_method, $bank, $id]);
        return $stmt->rowCount() > 0;
    }


    //Delete fee record by ID
    function deleteFeeRecordById($id, $pdo){
        $sql = "DELETE FROM fee_records WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->rowCount() > 0;
    }


    //Get view records by filter (session, term, class, gender, division, discount, payment_method, date_of_payment)
    function getFeeRecordsByFilter($filters, $pdo){
        $sql = "SELECT * FROM fee_records WHERE 1=1";
        $params = [];

        foreach($filters as $key => $value){
            if(!empty($value)){
                $sql .= " AND $key = ?";
                $params[] = $value;
            }
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $feeRecords = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $feeRecords;
    }
}