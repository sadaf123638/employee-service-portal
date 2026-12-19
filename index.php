<?php
include "config.php";

?>
<?php
include "header.php";
?>
<div class="container">
    <div class="row">
        <div class="col-xl-3 col-lg-3 col-md-3 col-12"></div>
        <div class="col-xl-6 col-lg-6 col-md-6 col-12 form_design">
            <div class="login-box">
                <h2>Login</h2>
                <p>Welcome back! Please login to your account.</p>
                <form action="logindb.php" method="Post">
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" class="form-control" name="email" placeholder="Enter email">
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" class="form-control" name="password" placeholder="Password">
                    </div>

                    <button type="submit" name="log_btn" class="btn btn-primary">Submit</button>
                </form>
            </div>

        </div>
        <div class="col-xl-3 col-lg-3 col-md-3 col-12"></div>
    </div>
</div>

