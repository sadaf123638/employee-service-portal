<?php
include "header.php";
?>

<div class="container">
     <div class="back-btn">
        <a href="employee_dashboard.php" class="btn bkbtn"><i class="fa-solid fa-circle-arrow-left"></i></a>
    </div>
<div class="row">
    <div class="col-xl-1 col-lg-1 col-md-1 col-12"></div>
     <div class="col-xl-9 col-lg-9 col-md-9 col-12 empolye-my-req">
        <?php
        session_start();
        include "config.php";
        $user_id = $_SESSION['user_id'];

        $sql = "SELECT * FROM tickets WHERE user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$user_id]);

        $request = $stmt->fetchAll(PDO::FETCH_ASSOC);
        ?>
        <div class="table-responsive">
           <table class="table table-success table-striped mt-5">
            <thead>
                <tr>
                <th>Ticket ID</th>
                <th>Subject</th>
                <th>Category</th>
                <th>Priority</th>
                <th>Description</th>
                <th>Status</th>
                <th>Created At</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach($request as $req) {
                ?>
                <tr>
                    <td><?php echo $req['user_id'];?></td>
                    <td><?php echo $req['subject'];?></td>
                    <td><?php echo $req['category'];?></td>
                    <td><?php echo $req['priority'];?></td>
                    <td><?php echo $req['description'];?></td>
                    <td><?php echo $req['status'];?></td>
                     <td><?php echo $req['created_at'];?></td>
                </tr>
                <?php }?>
            </tbody>
        </table>
        </div>
     </div>
        <div class="col-xl-1 col-lg-1 col-md-1 col-12"></div>
        </div>
</div>
<?php
include "footer.php";
?>