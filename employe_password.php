<?php
session_start();
include "header.php";
?>

<div class="container">
    <div class="back-btn">
        <a href="employee_dashboard.php" class="btn bkbtn"><i class="fa-solid fa-circle-arrow-left"></i></a>
    </div>
    <div class="row">
        <div class="col-xl-3 col-lg-3 col-md-3 col-12"></div>
        <div class="col-xl-6 col-lg-6 col-md-6 col-12">
            <div class="change-password">
                <div class="password">
                    <h2>Change Password</h2>
                    <p>Update your account password below</p>
                </div>
                <form action="employee_connection.php" method="Post">
                    <div class="mb-3">
                        <label>New Password</label>
                        <input type="password" name="password" class="form-control"
                            placeholder="Enter Your New Password">
                    </div>
                    <div class="mb-3">
                        <label>Confirm Password</label>
                        <input type="password" name="cpassword" class="form-control"
                            placeholder="Enter Your Confirm Password">
                    </div>
                    <button type="submit" name="change_password_btn" class="btn btn-primary">Update Password</button>
                </form>
            </div>
        </div>
        <div class="col-xl-3 col-lg-3 col-md-3 col-12"></div>
    </div>
</div>

<?php
include "footer.php";
?>