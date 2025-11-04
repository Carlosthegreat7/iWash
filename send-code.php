<?php 
  require_once 'header.php';
?>
<?php
      if(isset($_GET['email']) && isset($_GET['id']) && isset($_GET['type'])) {
        $email = $_GET['email'];
        $id    = $_GET['id'];
        $type = $_GET['type'];

        if($type === "Administrator") {
          $fetch_user = $db->getUserByType($email, $id);

          if ($fetch_user->num_rows > 0) {
            $user = $fetch_user->fetch_array();
            ?>
            <section id="contact" class="contact section">
              <div class="container section-title text-center" data-aos="fade-up">
                <div class="row d-flex justify-content-center">
                  <div class="col-lg-5 col-md-8 col-sm-10 col-12">
                    <div class="row d-flex justify-content-center">
                      <div class="col-lg-12 col-md-4 col-sm-6 col-8 text-center mb-4">
                        <img src="uploads/logo/<?= $system_info['logo'] ?>" alt="Logo" class="img-fluid d-block m-auto" style="max-width: 150px;">
                        <h2>Send code via email</h2>
                        <p>A verification code will be sent to your email to reset your password.</p>
                      </div>
                    </div>

                    <form id="sendCodeForm" method="post" role="form" class="php-email-form" autocomplete="off">
                      <input type="hidden" class="form-control mb-3" name="email" id="email" value="<?php echo $user['email']; ?>">
                      <input type="hidden" class="form-control mb-3" name="user_ID" id="user_ID" value="<?php echo $id; ?>">
                      <input type="hidden" class="form-control mb-3" name="type" id="type" value="<?php echo $type; ?>">

                      <div class="row">
                        <div class="col-md-12">
                          <div class="input-group mb-3">
                            <img src="uploads/user-images/<?php echo $user['image']; ?>" alt="" style="width: 60px;height: 60px; border-radius: 50%; display: block;margin-left: auto;margin-right: auto;margin-bottom: -12px;">
                          </div>
                          <p class="mb-4"><?= ucwords($user['firstname'].' '.$user['middlename'].' '.$user['lastname'].' '.$user['suffix']) ?></p>
                          <p class="mb-3">We can send a login code to: <strong><?php echo $user['email']; ?></strong></p>
                        </div>
                      </div>

                      <div class="text-center mb-1">
                        <button type="submit" class="btn btn-primary btn-block" id="submit_button" style="width: 100%; padding: 12px;">Continue</button>
                      </div>

                      <div>
                        <a href="forgot-password.php?type=Administrator">Not you?</a>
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
          $fetch_voter = $db->getCustomerRecords($id);

          if ($fetch_voter->num_rows > 0) {
            $user = $fetch_voter->fetch_array();
            ?>
            <section id="contact" class="contact section">
              <div class="container section-title text-center" data-aos="fade-up">
                <div class="row d-flex justify-content-center">
                  <div class="col-lg-5 col-md-8 col-sm-10 col-12">
                    <div class="row d-flex justify-content-center">
                      <div class="col-lg-12 col-md-4 col-sm-6 col-8 text-center mb-4">
                        <img src="uploads/logo/<?= $system_info['logo'] ?>" alt="Logo" class="img-fluid d-block m-auto" style="max-width: 150px;">
                        <h2>Send code via email</h2>
                        <p>A verification code will be sent to your email to reset your password.</p>
                      </div>
                    </div>

                    <form id="sendCodeForm" method="post" role="form" class="php-email-form" autocomplete="off">
                      <input type="hidden" class="form-control mb-3" name="email" id="email" value="<?php echo $user['email']; ?>">
                      <input type="hidden" class="form-control mb-3" name="user_ID" id="user_ID" value="<?php echo $id; ?>">
                      <input type="hidden" class="form-control mb-3" name="type" id="type" value="<?php echo $type; ?>">

                      <div class="row">
                        <div class="col-md-12">
                          <p class="mb-4"><?= ucwords($user['firstname'].' '.$user['middlename'].' '.$user['lastname'].' '.$user['suffix']) ?></p>
                          <p class="mb-3">We can send a login code to: <strong><?php echo $user['email']; ?></strong></p>
                        </div>
                      </div>

                      <div class="text-center mb-1">
                        <button type="submit" class="btn btn-primary btn-block" id="submit_button" style="width: 100%; padding: 12px;">Continue</button>
                      </div>

                      <div>
                        <a href="forgot-password.php?type=Customer">Not you?</a>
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
    $('#sendCodeForm').submit(function(e) {
      e.preventDefault();
      
      var email = $('#email').val();
      var id = $('#user_ID').val();
      var type = $('#type').val();
      showSweetAlert("Please wait", "An email message will be sent to your email shortly.", "info"); //FORMAT: TITLE, TEXT, ICON
      
      $.ajax({
        type: 'POST',
        url: 'includes/processes.php',
        data: {
          action: 'sendCode',
          email: email,
          id: id,
          type: type
        },
        success: function(response) {
          if (response.success) {
            showSweetAlert("Successfully sent", response.message, "success", response.redirect); //FORMAT: TITLE, TEXT, ICON, URL
          } else {
            showSweetAlert("Error", response.message, "error"); //FORMAT: TITLE, TEXT, ICON, URL
          }
        },
        error: function(xhr, status, error) {
          console.error(xhr.responseText);
        }
      });
    });
  });
</script>