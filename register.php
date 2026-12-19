<?php
include "header.php";
?>

<div class="container">
    <div class="row">
        <div class="col-xl-3 col-lg-3 col-md-3 col-12"></div>
        <div class="col-xl-6 col-lg-6 col-md-6 col-12">

            <div class="register-box">

                <h2>HelpFlow</h2>
                <p>Register your account</p>
                <form action="" method="Post">
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" class="form-control" name="name" placeholder="Enter Name">
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" class="form-control" name="email" placeholder="Enter email">
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" class="form-control" name="password" placeholder="Enter Password">
                    </div>
                    <div class="form-group">
                        <label>Confirm Password</label>
                        <input type="password" class="form-control" name="cpassword"
                            placeholder="Enter Confirm Password">
                    </div>

                    <button type="submit" name="reg_btn" class="btn btn-primary">Submit</button>
                </form>
                <div class="login-link">
                    Already have an account?
                    <a href="index.php">Login</a>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-lg-3 col-md-3 col-12"></div>
    </div>
</div>


<?php
include "footer.php";
?>