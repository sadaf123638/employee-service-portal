<?php
include "header.php";
?>

<div class="container">
     <div class="back-btn">
        <a href="admin_dashboard.php" class="btn bkbtn"><i class="fa-solid fa-circle-arrow-left"></i></a>
    </div>
<div class="row">
    <div class="col-xl-1 col-lg-1 col-md-1 col-12"></div>
     <div class="col-xl-9 col-lg-9 col-md-9 col-12 admin-view-emply">
        <?php
        include "config.php";
        $sql = "SELECT id, name, email, dob, department, phone FROM users WHERE  role = 'employee'";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $employee = $stmt->fetchAll(PDO::FETCH_ASSOC);
        ?>
        <div class="table-responsive">
        <table class="table table-success table-striped mt-5">
            <thead>
                <tr>
                <th>ID</th>
                <th>Employee Name</th>
                <th>Employee Email</th>
                <th>Employee DOB</th>
                <th>Employee Department</th>
                <th>Employee Phone</th>
                <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach($employee as $emp) {
                ?>
                <tr>
                    <td><?php echo $emp['id'];?></td>
                    <td><?php echo $emp['name'];?></td>
                    <td><?php echo $emp['email'];?></td>
                    <td><?php echo $emp['dob'];?></td>
                    <td><?php echo $emp['department'];?></td>
                    <td><?php echo $emp['phone'];?></td>
                    <td>
                        <a href="edit_employe.php?id=<?php echo $emp['id']?>" name="edit" class="btn btn-success">Edit</a>
                    </td>
                    <td>
                        <form action="admin_connection.php" method="Post">
                             <input type="hidden" name="id" value="<?php echo $emp['id'];?>">
                                    <button type="submit" name="delete_id" class="btn btn-danger">Delete</button>
                        </form>
                    </td>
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