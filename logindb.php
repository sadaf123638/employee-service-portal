<?php

include "config.php";

session_start();

if(isset($_POST['log_btn'])){
    $email = $_POST['email'];
    $password = $_POST['password'];


    $sql = "SELECT * FROM users WHERE email = ? AND password = ?";

    $stmt = $conn->prepare($sql);
    $stmt->execute([$email, $password]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if($user){
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];

        if($user['role'] == 'admin'){
            header("Location: admin_dashboard.php");
        }else{
             header("Location: employee_dashboard.php");
             exit;
        }

    }else{
        echo "Invalid email or password";
    }

}

?>