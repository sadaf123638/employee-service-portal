<?php
include "header.php";
?>

<?php
include "employee_navbar.php";
?>

<div class="container" id="dashboard">
    <div class="row">
        <div class="col-xl-3 col-lg-3 col-md-3 col-12">
        <div class="card">
            <div class="card-title">
                <h3>Create Request</h3>
            </div>
            <div class="card-body">
                <p>Submit a new service request</p>
                <a href="create_request.php" class="btn btn-primary">Open</a>
            </div>
        </div>
        </div>
          <div class="col-xl-3 col-lg-3 col-md-3 col-12">
        <div class="card">
            <div class="card-title">
                <h3>My Request</h3>
            </div>
            <div class="card-body">
                <p>View Your Tickets</p>
                <a href="emp_my_request.php" class="btn btn-primary">View</a>
            </div>
        </div>
        </div>
          <div class="col-xl-3 col-lg-3 col-md-3 col-12">
        <div class="card">
            <div class="card-title">
                <h3>My Profile</h3>
            </div>
            <div class="card-body">
                <p>View & update your profile</p>
                <a href="employee_profile.php" class="btn btn-primary">Open</a>
            </div>
        </div>
        </div>
          <div class="col-xl-3 col-lg-3 col-md-3 col-12">
        <div class="card">
            <div class="card-title">
                <h3>Change Password</h3>
            </div>
            <div class="card-body">
                <p>Update your account password</p>
                <a href="employe_password.php" class="btn btn-primary">Change</a>
            </div>
        </div>
        </div>
    </div>

</div>

<?php
include "footer.php";
?>