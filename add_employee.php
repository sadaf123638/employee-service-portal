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
           <div class="add_employee">
              <h2>Add New Employee</h2>
                <p>Create an employee account</p>
           </div>
            <form action="admin_connection.php" method="Post">
                <div class="mb-3">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control" >
                </div>
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" >
                </div>
                 <div class="mb-3">
                    <label>DOB</label>
                    <input type="date" name="dob" class="form-control" >
                </div>
                 <div class="mb-3">
                    <label>Department</label>
                    <input type="text" name="department" class="form-control" >
                </div>
                 <div class="mb-3">
                    <label>Phone</label>
                    <input type="number" name="phone" class="form-control" >
                </div>
                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control">
                </div>
                 <div class="mb-3">
                    <label>Confirm Password</label>
                    <input type="password" name="cpassword" class="form-control">
                </div>
                <button type="submit" name="add_btn" class="btn btn-primary">Submit</button>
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