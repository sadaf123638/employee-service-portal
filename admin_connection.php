<?php

include "config.php";

if(isset($_POST['add_btn'])){
    $employe_name = $_POST['name'];
    $employe_email = $_POST['email'];
    $employe_dob = $_POST['dob'];
    $employe_department = $_POST['department'];
    $employe_phone = $_POST['phone'];
    $employe_password = $_POST['password'];
    $employe_cpassword = $_POST['cpassword'];

      if($employe_password != $employe_cpassword){
        echo "Password and Confirm Password do not match.";
      }else{
        $sql = "INSERT INTO users (name , email, dob, department, phone, password, role) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            $employe_name,
            $employe_email,
            $employe_dob,
            $employe_department,
            $employe_phone,
            $employe_password,
            'employee'
        ]);

        header('Location: admin_dashboard.php');
        exit;

      }

    


}

if(isset($_POST['update_btn'])){
  $id = $_POST['id'];
  $name = $_POST['name'];
  $email = $_POST['email'];
  $dob = $_POST['dob'];
  $department = $_POST['department'];
  $phone = $_POST['phone'];

  $query = "UPDATE users SET name =?, email = ?, dob = ?, department= ?, phone = ? Where id = ?";
  $stmt = $conn->prepare($query);
  if($stmt->execute([
        $name,
        $email,
        $dob,
        $department,
        $phone,
        $id
    ])){
        header('Location: admin_view_employe.php');
        exit;
    }else{
        echo "Records Not Updated";
    }
}

if(isset($_POST['delete_id'])){
  $delete_id = $_POST['id'];

  $sql = "DELETE FROM users WHERE id = ?";
  $stmt = $conn->prepare($sql);
  $stmt->execute([$delete_id]);

  header('Location: admin_view_employe.php');
  exit;
}





if (isset($_POST['update_status_btn'])) {

    $id = $_POST['id'];

    $status = $_POST['status'];


    $sql = "UPDATE tickets 
            SET status = ?
            WHERE id = ?";


    $stmt = $conn->prepare($sql);


    if ($stmt->execute([
        $status,
        $id
    ])) {

        header("Location: admin_employe_request.php");
        exit;

    } else {

        echo "Status Not Updated";

    }

}









?>