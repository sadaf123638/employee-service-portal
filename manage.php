<?php
include "header.php";
include "config.php";


/* Ticket ID check */

if (!isset($_GET['id'])) {
    die("Ticket ID not found.");
}

$id = $_GET['id'];


/* Get ticket details */

$sql = "SELECT 
            tickets.id,
            users.name,
            users.department,
            tickets.subject,
            tickets.category,
            tickets.priority,
            tickets.description,
            tickets.status
        FROM tickets
        INNER JOIN users
        ON tickets.user_id = users.id
        WHERE tickets.id = ?";

$stmt = $conn->prepare($sql);

$stmt->execute([$id]);

$request = $stmt->fetch(PDO::FETCH_ASSOC);


/* Check ticket */

if (!$request) {
    die("Service request not found.");
}

?>

<div class="container">

 <div class="back-btn">
        <a href="admin_dashboard.php" class="btn bkbtn"><i class="fa-solid fa-circle-arrow-left"></i></a>
    </div>

    <div class="row">

        <div class="col-xl-3 col-lg-3 col-md-3 col-12"></div>


        <div class="col-xl-6 col-lg-6 col-md-6 col-12">

            <h2>Manage Service Request</h2>

            <p>
                View request details and update the request status.
            </p>


            <form action="admin_connection.php" method="POST">


                <!-- Ticket ID -->

                <input type="hidden"
                       name="id"
                       value="<?php echo $request['id']; ?>">


                <!-- Employee Name -->

                <div class="mb-3">

                    <label>Employee Name</label>

                    <input type="text"
                           class="form-control"
                           value="<?php echo $request['name']; ?>"
                           readonly>

                </div>


                <!-- Department -->

                <div class="mb-3">

                    <label>Department</label>

                    <input type="text"
                           class="form-control"
                           value="<?php echo $request['department']; ?>"
                           readonly>

                </div>


                <!-- Subject -->

                <div class="mb-3">

                    <label>Subject</label>

                    <input type="text"
                           class="form-control"
                           value="<?php echo $request['subject']; ?>"
                           readonly>

                </div>


                <!-- Category -->

                <div class="mb-3">

                    <label>Category</label>

                    <input type="text"
                           class="form-control"
                           value="<?php echo $request['category']; ?>"
                           readonly>

                </div>


                <!-- Priority -->

                <div class="mb-3">

                    <label>Priority</label>

                    <input type="text"
                           class="form-control"
                           value="<?php echo $request['priority']; ?>"
                           readonly>

                </div>


                <!-- Description -->

                <div class="mb-3">

                    <label>Description</label>

                    <textarea class="form-control"
                              readonly><?php echo $request['description']; ?></textarea>

                </div>


                <!-- Status -->

                <div class="mb-3">

                    <label>Status</label>

                    <select name="status" class="form-control">

                        <option value="Pending"
                            <?php
                            if ($request['status'] == 'Pending') {
                                echo 'selected';
                            }
                            ?>>
                            Pending
                        </option>


                        <option value="In Progress"
                            <?php
                            if ($request['status'] == 'In Progress') {
                                echo 'selected';
                            }
                            ?>>
                            In Progress
                        </option>


                        <option value="Resolved"
                            <?php
                            if ($request['status'] == 'Resolved') {
                                echo 'selected';
                            }
                            ?>>
                            Resolved
                        </option>


                        <option value="Closed"
                            <?php
                            if ($request['status'] == 'Closed') {
                                echo 'selected';
                            }
                            ?>>
                            Closed
                        </option>

                    </select>

                </div>


                <!-- Update Button -->

                <button type="submit"
                        name="update_status_btn"
                        class="btn btn-success">

                    Update Status

                </button>

            </form>

        </div>


        <div class="col-xl-3 col-lg-3 col-md-3 col-12"></div>

    </div>

</div>


<?php
include "footer.php";
?>