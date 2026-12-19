<?php
include "header.php";
?>

<div class="container">
     <div class="back-btn">
        <a href="admin_dashboard.php" class="btn bkbtn"><i class="fa-solid fa-circle-arrow-left"></i></a>
    </div>
    <div class="row">
        <div class="col-xl-3 col-lg-3 col-md-3 col-12"></div>
        <div class="col-xl-6 col-lg-6 col-md-6 col-12">
           <?php
           include "config.php";
           $id = $_GET['id'];
           $sql = "SELECT * FROM users WHERE id = ?";
           $stmt = $conn->prepare($sql);
           $stmt->execute([$id]);
           $result = $stmt->fetch(PDO::FETCH_ASSOC);

           ?>
           <div class="add_employee">
              <h2>Add New Employee</h2>
                <p>Create an employee account</p>
           </div>
            <form action="admin_connection.php" method="Post">
                <input type="hidden" class="form-control" name="id" value="<?php echo $result['id']; ?>">
                <div class="mb-3">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control" value="<?php echo $result['name'];?>" >
                </div>
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="<?php echo $result['email'];?>" >
                </div>
                 <div class="mb-3">
                    <label>DOB</label>
                    <input type="date" name="dob" class="form-control" value="<?php echo $result['dob'];?>" >
                </div>
                 <div class="mb-3">
                    <label>Department</label>
                    <input type="text" name="department" class="form-control" value="<?php echo $result['department'];?>" >
                </div>
                 <div class="mb-3">
                    <label>Phone</label>
                    <input type="number" name="phone" class="form-control" value="<?php echo $result['phone'];?>" >
                </div>
               
                <button type="submit" name="update_btn" class="btn btn-primary">Update</button>
            </form>
               <div class="view_data">
            <a href="admin_view_employe.php" class="btn btn-success">View Employee Records</a>
        </div>
        </div>
       
        <div class="col-xl-3 col-lg-3 col-md-3 col-12"></div>
    </div>
</div>


<?php
include "footer.php";
?>