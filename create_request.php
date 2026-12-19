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
            <div class="employe-req">
                <div class="create-request">
                    <h1>Create Service Request</h1>
                    <p>Raise a request for IT, HR, maintenance or other employee services.</p>
                </div>
                <form action="employee_connection.php" method="Post">
                    <div class="mb-3">
                        <label>Subject</label>
                        <input type="text" name="subject" class="form-control">
                    </div>
                    <div class="mb-3">
                        <select class="form-select" name="category">
                            <option value="" selected>Select Category</option>
                            <option value="Hardware">Hardware</option>
                            <option value="Software">Software</option>
                            <option value="IT Support">IT Support</option>
                            <option value="HR">HR</option>
                            <option value="Payroll">Payroll</option>
                            <option value="Leave">Leave</option>
                            <option value="Maintenance">Maintenance</option>
                            <option value="General Query">General Query</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <select class="form-select" name="priority">
                            <option value="" selected>Select Priority</option>
                            <option value="Low">Low</option>
                            <option value="Medium">Medium</option>
                            <option value="High">High</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="3"></textarea>
                    </div>
                    <button type="submit" name="request_btn" class="btn">Submit</button>
                </form>
            </div>
        </div>

        <div class="col-xl-3 col-lg-3 col-md-3 col-12"></div>
    </div>
</div>

<?php
include "footer.php";
?>