<?php
session_start();
include "config.php";



if(isset($_POST['request_btn'])){
   $user_id = $_SESSION['user_id'];
    $subject = $_POST['subject'];
    $category = $_POST['category'];
    $priority = $_POST['priority'];
    $description = $_POST['description'];

    $sql = "INSERT INTO tickets (user_id, subject, category, priority, description) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        $user_id,
        $subject,
        $category,
        $priority,
        $description
    ]);

    header('Location: employee_dashboard.php');
    exit;
}


if(isset($_POST['edit_btn'])){
    $id = $_SESSION['user_id'];
    $name = $_POST['name'];
    $phone = $_POST['phone'];

    $sql = "UPDATE users SET name = ?, phone = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    if($stmt->execute(
        [
            $name,
            $phone, 
            $id
        ]
    )){
        header('Location: employee_Profile.php');
        exit;

    }else{
        echo " Record Not Updated";
    }
}


if(isset($_POST['change_password_btn'])){
    $id = $_SESSION['user_id'];
    $password = $_POST['password'];
    $confirm_password = $_POST['cpassword'];

    if($password != $confirm_password){
        echo "Password and Confirm Password do not match.";
        exit;
    }

    $sql = "UPDATE users SET password = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    if($stmt->execute([
        $password,
        $id
    ])){
        header('Location: employee_dashboard.php');
        exit;
    }else{
          echo "Password Not Updated";
    }
}

?>