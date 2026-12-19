<?php
include "header.php";
?>

<div class="container">
     <div class="back-btn">
        <a href="admin_dashboard.php" class="btn bkbtn"><i class="fa-solid fa-circle-arrow-left"></i></a>
    </div>
    <div class="row">
        <div class="col-xl-12 col-lg-12 col-md-12 col-12"">
            <?php
            include "config.php";
            $sql = "SELECT tickets.id, users.name, users.department, tickets.subject, tickets.category, tickets.priority, tickets.description, tickets.status, tickets.created_at FROM tickets INNER JOIN users ON tickets.user_id = users.id ORDER BY tickets.id DESC";
            $stmt = $conn->prepare($sql);
            $stmt->execute();
            $requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
            ?>
            <div class="manage-employe-request">
                <h2>Manage Service Requests</h2>
                <p>View and manage service requests submitted by employees. Track request details, priorities, and
                    update their status.</p>
                    <div class="table-responsive">
                <table class="table table-success table-striped mt-5">
                    <thead>
                        <tr>
                            <th>Ticket ID</th>
                            <th>Employee Name</th>
                            <th>Department</th>
                            <th>Subject</th>
                            <th>Category</th>
                            <th>Priority</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($requests as $req) { ?>
                            <tr>
                                <td><?php echo $req['id']; ?></td>
                                <td><?php echo $req['name']; ?></td>
                                <td><?php echo $req['department']; ?></td>
                                <td><?php echo $req['subject']; ?></td>
                                <td><?php echo $req['category']; ?></td>
                                <td><?php echo $req['priority']; ?></td>
                                <td><?php echo $req['description']; ?></td>
                                <td><?php echo $req['status']; ?></td>
                                <td><?php echo $req['created_at']; ?></td>
                                <td>
                                    <a href="manage.php?id=<?php echo $req['id'];?>" class="btn btn-success">Manage</a>
                                </td>
                            </tr>
                        </tbody>
                        <?php
                        }
                        ?>
                </table>
                </div>
            </div>
</div>
    </div>
</div>


<?php
include "footer.php";
?> 


