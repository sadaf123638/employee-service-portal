<?php
include "header.php";
?>

<?php 

include "config.php";

// Totall Requests
$sql = "SELECT COUNT(*) FROM tickets";
$stmt = $conn->prepare($sql);
$stmt->execute();
$total_requests = $stmt->fetchColumn();


// Pending Requests
$sql = "SELECT COUNT(*) FROM tickets WHERE status = ?";
$stmt = $conn->prepare($sql);
$stmt->execute(['Pending']);
$pending = $stmt->fetchColumn();


// In Progress Requests
$sql = "SELECT COUNT(*) FROM tickets WHERE status = ?";
$stmt = $conn->prepare($sql);
$stmt->execute(['In Progress']);
$in_progress = $stmt->fetchColumn();



$sql = "SELECT COUNT(*) FROM tickets WHERE status = ?";
$stmt = $conn->prepare($sql);
$stmt->execute(['Resolved']);
$resolved = $stmt->fetchColumn();


// Closed Requests
$sql = "SELECT COUNT(*) FROM tickets WHERE status = ?";
$stmt = $conn->prepare($sql);
$stmt->execute(['Closed']);
$closed = $stmt->fetchColumn();


?>

<div class="container">
     <div class="back-btn">
        <a href="admin_dashboard.php" class="btn bkbtn"><i class="fa-solid fa-circle-arrow-left"></i></a>
    </div>
    <div class="overview">
        <h2>Request Overview</h2>
        <p>View request statistics and monitor the current
            status of employee service requests.</p>
            </div>
    <div class="row">
        <div class="col-xl col-lg-4 col-md-6 col-12">
          <div class="card">
            <div class="card-title">
                <h3>Total Requests</h3>
            </div>
            <div class="card-body">
              <?php echo $total_requests; ?>
            </div>
          </div>
        </div>

        <div class="col-xl col-lg-4 col-md-6 col-12">
          <div class="card">
            <div class="card-title">
                <h3>Pending</h3>
            </div>
            <div class="card-body">
                <?php echo $pending; ?>
            </div>
          </div>
        </div>

        <div class="col-xl col-lg-4 col-md-6 col-12">
          <div class="card">
            <div class="card-title">
                <h3>In Progress</h3>
            </div>
            <div class="card-body">
                <?php echo $in_progress; ?>
            </div>
          </div>
        </div>

        <div class="col-xl col-lg-4 col-md-6 col-12">
          <div class="card">
            <div class="card-title">
                <h3>Resolved</h3>
            </div>
            <div class="card-body">
                <?php echo $resolved; ?>
            </div>
          </div>
        </div>

        <div class="col-xl col-lg-4 col-md-6 col-12">
          <div class="card">
            <div class="card-title">
                <h3>Closed</h3>
            </div>
            <div class="card-body">
                <?php echo $closed; ?>
            </div>
          </div>
        </div>
    </div>
</div>

<?php
include "footer.php";
?>