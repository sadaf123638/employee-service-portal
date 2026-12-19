<?php
include "header.php";
?>

<?php
include "admin_navbar.php";
?>

<div class="container" id="admin">
    <div class="row">
        <div class="col-xl-4 col-lg-4 col-md-4 col-12 mb-3">
            <div class="card">
                <div class="card-title">
                    <h3>Employees</h3>
                </div>
                <div class="card-body">
                    <p>Manage employees and accounts</p>
                      <a href="add_employee.php" class="btn btn-primary">Manage</a>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-lg-4 col-md-4 col-12 mb-3">
             <div class="card">
                <div class="card-title">
                    <h3>Requests</h3>
                </div>
                <div class="card-body">
                    <p>Manage employee service requests</p>
                      <a href="admin_employe_request.php" class="btn btn-primary">View Requests</a>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-lg-4 col-md-4 col-12 mb-3">
             <div class="card">
                <div class="card-title">
                    <h3>Overview</h3>
                </div>
                <div class="card-body">
                    <p>View request statistics</p>
                      <a href="admin_overview.php" class="btn btn-primary">View</a>
                </div>
            </div>
        </div>
    </div>
</div>




<?php
include "footer.php";
?>