<?php
include "header.php";
?>

<div class="container">
    <div class="back-btn">
        <a href="employee_dashboard.php" class="btn bkbtn"><i class="fa-solid fa-circle-arrow-left"></i></a>
    </div>
    <div class="row">
        <div class="col-xl-3 col-lg-3 col-md-3 col-12"></div>
        <div class="col-xl-6 col-lg-6 col-md-6 col-12">
            <?php
            session_start();
            include "config.php";

            $id = $_SESSION['user_id'];
            $sql = "SELECT * FROM users WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$id]);

            $data = $stmt->fetch(PDO::FETCH_ASSOC);
            ?>
           
            <div class="edit-profile-employe">
                <div class="edit-employe">
                 <h2>Edit Profile</h2>
                <p>Update your personal information below.</p>
                </div>
            
              <form action="employee_connection.php" method="Post">
                <div class="mb-3">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control" value="<?php echo $data['name'];?>" >
                </div>
                 <div class="mb-3">
                    <label>Phone</label>
                    <input type="number" name="phone" class="form-control" value="<?php echo $data['phone'];?>" >
                </div>
                <button type="submit" name="edit_btn" class="btn btn-primary">Update</button>
            </form>
       </div>
        </div>
        <div class="col-xl-3 col-lg-3 col-md-3 col-12"></div>

    </div>
</div>

<?php
include "footer.php";
?>