<?php 
  require_once 'header.php';
?>
<?php
     if(isset($_GET['email']) && isset($_GET['id']) && isset($_GET['type']) && isset($_GET['action'])) {
        $email = $_GET['email'];
        $id    = $_GET['id'];
        $type    = $_GET['type'];
        $action    = $_GET['action'];

        if($type === "Administrator") {
          $fetch_user = $db->getUserByType($email, $id);

          if ($fetch_user->num_rows > 0) {
            $user = $fetch_user->fetch_array();
            ?>
            <section id="contact" class="contact section">
              <!-- Section Title -->
              <div class="container section-title text-center" data-aos="fade-up">


                <div class="row d-flex justify-content-center">

                  <div class="col-lg-5 col-md-8 col-sm-10 col-12">
                    <div class="row d-flex justify-content-center">
                      <div class="col-lg-12 col-md-4 col-sm-6 col-8 text-center mb-4">
                        <img src="uploads/logo/<?= $system_info['logo'] ?>" alt="Logo" class="img-fluid d-block m-auto" style="max-width: 150px;">
                        <h2>Create new password</h2>
                        <p>Create a new password that is at least 6 characters long. <br> A strong password is combination of letters, numbers, and punctuation marks.</p>
                      </div>
                    </div>

                    <form id="changePasswordForm" method="post" role="form" class="php-email-form" autocomplete="off">
                      <input type="hidden" class="form-control" name="email" id="email" value="<?php echo $user['email']; ?>">
                      <input type="hidden" class="form-control" name="user_ID" id="user_ID" value="<?php echo $id; ?>">
                      <input type="hidden" class="form-control" name="type" id="type" value="<?php echo $type; ?>">
                      <input type="hidden" class="form-control" name="action" id="action" value="<?php echo $action; ?>">

                      <div class="form-group mb-3">
                        <input type="password" class="form-control" placeholder="New password" name="password" id="password" minlength="8">
                        <p id="password-message" class="text-bold" style="font-style: italic; font-size: 12px;color: #990000;"></p>
                      </div>

                      <div class="form-group">
                        <input type="password" class="form-control" placeholder="Confirm new password" name="cpassword" id="cpassword" onkeyup="validate_confirm_password()" minlength="8">
                        <p id="wrong_pass_alert" class="text-bold" style="font-style: italic; font-size: 12px;color: #990000;"></p>
                      </div>

                      <div class="form-check d-flex p-0 mb-3">
                        <input type="checkbox" id="remember" class="mt-2" onclick="showBothPassword()">
                        <label class="form-check-label" for="remember" style="margin-left: 5px; margin-top: 10px;">Show Password</label>
                      </div>

                      <div class="text-center mb-1">
                        <button type="submit" class="btn btn-primary btn-block" id="submit_button" style="width: 100%; padding: 12px;">Change password</button>
                      </div>

                      <div class="d-flex justify-content-between mt-3">
                        <a href="login-admin.php">Login</a>
                      </div>

                    </form>
                  </div>

                </div>

              </div>

            </section>
            <?php
          } else {
            ?>
            <section id="appointment" class="appointment section">
              <div class="container section-title" data-aos="fade-up">
                <h2>User Not Found</h2>
                <p class="mt-4">
                  The user you are looking for cannot be found.
                  Meanwhile, you may return to<a href="login.php"> login</a> page.
                </p>
              </div>
            </section>
            <br>
            <br>
            <br>
            <br>
            <br>
            <?php
          }

        } elseif($type === "Customer") {
          $fetch_student = $db->getCustomerRecords($id);

          if ($fetch_student->num_rows > 0) {
            $user = $fetch_student->fetch_array();
            ?>
            <section id="contact" class="contact section">
              <!-- Section Title -->
              <div class="container section-title text-center" data-aos="fade-up">


                <div class="row d-flex justify-content-center">

                  <div class="col-lg-5 col-md-8 col-sm-10 col-12">
                    <div class="row d-flex justify-content-center">
                      <div class="col-lg-12 col-md-4 col-sm-6 col-8 text-center mb-4">
                        <img src="uploads/logo/<?= $system_info['logo'] ?>" alt="Logo" class="img-fluid d-block m-auto" style="max-width: 150px;">
                        <h2>Create new password</h2>
                        <p>Create a new password that is at least 6 characters long. <br> A strong password is combination of letters, numbers, and punctuation marks.</p>
                      </div>
                    </div>

                    <form id="changePasswordForm" method="post" role="form" class="php-email-form" autocomplete="off">
                      <input type="hidden" class="form-control" name="email" id="email" value="<?php echo $user['email']; ?>">
                      <input type="hidden" class="form-control" name="user_ID" id="user_ID" value="<?php echo $id; ?>">
                      <input type="hidden" class="form-control" name="type" id="type" value="<?php echo $type; ?>">
                      <input type="hidden" class="form-control" name="action" id="action" value="<?php echo $action; ?>">

                      <div class="form-group mb-3">
                        <input type="password" class="form-control" placeholder="New password" name="password" id="password" minlength="8">
                        <p id="password-message" class="text-bold" style="font-style: italic; font-size: 12px;color: #990000;"></p>
                      </div>

                      <div class="form-group">
                        <input type="password" class="form-control" placeholder="Confirm new password" name="cpassword" id="cpassword" onkeyup="validate_confirm_password()" minlength="8">
                        <p id="wrong_pass_alert" class="text-bold" style="font-style: italic; font-size: 12px;color: #990000;"></p>
                      </div>

                      <div class="form-check d-flex p-0 mb-3">
                        <input type="checkbox" id="remember" class="mt-2" onclick="showBothPassword()">
                        <label class="form-check-label" for="remember" style="margin-left: 5px; margin-top: 10px;">Show Password</label>
                      </div>

                      <div class="text-center mb-1">
                        <button type="submit" class="btn btn-primary btn-block" id="submit_button" style="width: 100%; padding: 12px;">Change password</button>
                      </div>

                      <div class="d-flex justify-content-between mt-3">
                        <a href="login-student.php">Login</a>
                      </div>

                    </form>
                  </div>

                </div>

              </div>

            </section>
            <?php
          } else {
            ?>
            <section id="appointment" class="appointment section">
              <div class="container section-title" data-aos="fade-up">
                <h2>User Not Found</h2>
                <p class="mt-4">
                  The user you are looking for cannot be found.
                  Meanwhile, you may return to<a href="login.php"> login</a> page.
                </p>
              </div>
            </section>
            <br>
            <br>
            <br>
            <br>
            <br>
            <?php
          }

        } else {
          ?>
          <section id="appointment" class="appointment section">
            <div class="container section-title" data-aos="fade-up">
              <h2>User Not Found</h2>
              <p class="mt-4">
                The user you are looking for cannot be found.
                Meanwhile, you may return to<a href="login.php"> login</a> page.
              </p>
            </div>
          </section>
          <br>
          <br>
          <br>
          <br>
          <br>
          <?php
        }
      } else { ?>
      <section id="appointment" class="appointment section">
        <div class="container section-title" data-aos="fade-up">
          <h2>Page Not Found</h2>
          <p class="mt-4">
            The page you are looking for does not exists or has been removed.
            Meanwhile, you may return to<a href="login.php"> login</a> page.
          </p>
        </div>
      </section>  
      <br>
      <br>
      <br>
      <br>
      <br>
    <?php } ?>
<?php require_once 'footer.php'; ?>

<script>
  $(document).ready(function() {

    $('#changePasswordForm').submit(function(e) {
      e.preventDefault();
      
      var email = $('#email').val();
      var id    = $('#user_ID').val();
      var type = $('#type').val();
      var action = $('#action').val();
      var password  = $('#password').val();
      var cpassword  = $('#cpassword').val();
      
      $.ajax({
        type: 'POST',
        url: 'includes/processes.php',
        data: {
          action: 'changePassword',
          email: email,
          id: id,
          type: type,
          action_type: action,
          password: password,
          cpassword: cpassword
        }, success: function(response) {
          if (response.success) {
            showSweetAlert("Success", response.message, "success", response.redirect); //FORMAT: TITLE, TEXT, ICON, URL
          } else {
            showSweetAlert("Error", response.message, "error"); //FORMAT: TITLE, TEXT, ICON, URL
          }
        }, error: function(xhr, status, error) {
          console.error(xhr.responseText);
        }
      });
    });
  });
</script>