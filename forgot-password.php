<?php 
  require_once 'header.php';
?>

<section id="contact" class="contact section">
  <!-- Section Title -->
  <div class="container section-title text-center" data-aos="fade-up">
    

    <div class="row d-flex justify-content-center">
      <?php 
        if(isset($_GET['type'])) {
          $type = $_GET['type'];
          if($type === "Administrator" || $type === "Customer") {
            ?>
            <div class="col-lg-5 col-md-8 col-sm-10 col-12">
              <div class="row d-flex justify-content-center">
                <div class="col-lg-12 col-md-4 col-sm-6 col-8 text-center mb-4">
                  <img src="uploads/logo/<?= $system_info['logo'] ?>" alt="Logo" class="img-fluid d-block m-auto" style="max-width: 150px;">
                    <h2>Find your account</h2>
                    <p>Please enter your email to search for your account.</p>
                </div>
              </div>

              <form id="forgotPasswordForm" method="post" role="form" class="php-email-form" autocomplete="off">
                <input type="hidden" name="type" class="form-control" id="type" value="<?= $type ?>" required="">

                <div class="form-group">
                  <input type="email" name="email" class="form-control" id="email" placeholder="Enter email" onkeydown="validation()" onkeyup="validation()" required="">
                  <!-- FOR INVALID EMAIL -->
                  <div class="input-group mb-3">
                    <small id="text" style="font-style: italic;"></small>
                  </div>
                </div>

                <div class="text-center">
                  <button type="submit" class="btn btn-primary btn-block" style="width: 100%; padding: 12px;">Search</button>
                </div>

              </form>
            </div>
            <?php 
          } else {
            ?>
            <div class="col-lg-5 col-md-8 col-sm-10 col-12 bg-white p-4">
              <div class="row d-flex justify-content-center">
                  <div class="col-lg-12 col-md-4 col-sm-6 col-8 text-center mb-4">
                      <img src="uploads/logo/<?= $system_info['logo'] ?>" alt="Logo" class="img-fluid d-block m-auto" style="max-width: 150px;">
                      <h2 class="mt-4" style="font-size: 48px; font-weight: bold; color: #dc3545;">404</h2>
                      <p class="lead">Oops! The page you are looking for doesn't exist.</p>
                  </div>
              </div>

              <div class="row d-flex justify-content-center">
                  <div class="col-lg-12 text-center">
                      <p>It seems you may have taken a wrong turn. Don't worry, it happens to the best of us.</p>
                      <a href="index.php" class="btn btn-primary" style="width: 100%; padding: 12px;">Back to login page</a>
                      <!-- <p class="mt-3"><a href="contact.php">Contact Support</a> if you need help.</p> -->
                  </div>
              </div>
            </div>
            <?php
          }
        } else {
          ?>
          <div class="col-lg-5 col-md-8 col-sm-10 col-12 bg-white p-4">
            <div class="row d-flex justify-content-center">
                <div class="col-lg-12 col-md-4 col-sm-6 col-8 text-center mb-4">
                    <img src="uploads/logo/<?= $system_info['logo'] ?>" alt="Logo" class="img-fluid d-block m-auto" style="max-width: 150px;">
                    <h2 class="mt-4" style="font-size: 48px; font-weight: bold; color: #dc3545;">404</h2>
                    <p class="lead">Oops! The page you are looking for doesn't exist.</p>
                </div>
            </div>

            <div class="row d-flex justify-content-center">
                <div class="col-lg-12 text-center">
                    <p>It seems you may have taken a wrong turn. Don't worry, it happens to the best of us.</p>
                    <a href="index.php" class="btn btn-primary" style="width: 100%; padding: 12px;">Back to login page</a>
                    <!-- <p class="mt-3"><a href="contact.php">Contact Support</a> if you need help.</p> -->
                </div>
            </div>
          </div>
          <?php
        }
      ?>

    </div>

  </div>

</section>


<?php require_once 'footer.php'; ?>

<script>
  $(document).ready(function() {
    $('#forgotPasswordForm').submit(function(e) {
      e.preventDefault();
      
      var email = $('#email').val();
      var type = $('#type').val();

      $.ajax({
        type: 'POST',
        url: 'includes/processes.php',
        data: {
          action: 'checkEmail',
          email: email,
          type: type
        }, success: function(response) {
            console.log(response); // Log the response object to check its structure
            if (response.exists) {
              var id = response.id;
              window.location.href = 'send-code.php?email=' + encodeURIComponent(email) + '&id=' + id + '&type=' + encodeURIComponent(type);
            } else {
               showSweetAlert("Not Found", "Email does not exist", "error", response.redirect); //FORMAT: TITLE, TEXT, ICON, URL
            }
        }, error: function(xhr, status, error) {
          console.error(xhr.responseText);
        }
      });
    });
  });
</script>