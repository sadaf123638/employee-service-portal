<?php
include "header.php";
?>

<div class="container mt-5">
    <div class="back-btn">
        <a href="employee_dashboard.php" class="btn bkbtn"><i class="fa-solid fa-circle-arrow-left"></i></a>
    </div>
    <div class="row">
        <div class="col-xl-1 col-lg-1 col-md-1 col-12"></div>
        <div class="col-xl-10 col-lg-10 col-md-10 col-12 employe-profile">
            <?php
            session_start();
            include "config.php";
            $id = $_SESSION['user_id'];
            $sql = "SELECT * FROM users WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$id]);
            $profile = $stmt->fetch(PDO::FETCH_ASSOC);
            ?>


            <div class="profile">
                <h1>My Profile</h1>
                <p>View and manage your personal information.</p>
                <div class="table-responsive">
                <table class="table table-primary table-striped mt-5">
                    <thead>

                        <tr>
                            <th>Employee ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>DOB</th>
                            <th>Department</th>
                            <th>Phone</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><?php echo $profile['id']; ?></td>
                            <td><?php echo $profile['name']; ?></td>
                            <td><?php echo $profile['email']; ?></td>
                            <td><?php echo $profile['dob']; ?></td>
                            <td><?php echo $profile['department']; ?></td>
                            <td><?php echo $profile['phone']; ?></td>
                            <td>
                                <a href="employe_edit_profile.php" name="edit"
                                    class="btn btn-success">Edit</a>
                            </td>
                        </tr>
                    </tbody>

                </table>
                </div>
            </div>
        </div>
        <div class="col-xl-1 col-lg-1 col-md-1 col-12"></div>
    </div>
</div>


<?php
include "footer.php";
?>