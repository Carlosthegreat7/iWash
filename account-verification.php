<title>SEC MediConnect | Change password</title>
<?php include 'header.php'; ?>

  <main class="main">
    <?php
      if(isset($_GET['type']) && isset($_GET['user_ID'])) {
        $type = $_GET['type'];
        $user_ID = $_GET['user_ID'];

        if($type === 'Customer') {
          $fetch_user = $db->getCustomerRecords($user_ID);
        } else {
          $fetch_user = $db->getUsers($user_ID);
        }

        if ($fetch_user->num_rows > 0) {
          $user = $fetch_user->fetch_array();
          ?>
            <section id="contact" class="contact section">
              <form id="verifyAccountForm"role="form" class="php-email-form" autocomplete="off">
                <div class="container section-title" data-aos="fade-up">
                  <h2>Verify Your Account</h2>
                  <p>Please verify your account to proceed by clicking the button below</p>
                </div>
                <div class="container" data-aos="fade-up" data-aos-delay="100">
                  <div class="text-center mt-3">
                    <input type="hidden" class="form-control" name="user_ID" id="user_ID" value="<?= $user_ID ?>">
                    <input type="hidden" class="form-control" name="email" id="email" value="<?= $user['email'] ?>">
                    <input type="hidden" class="form-control" name="type" id="type" value="<?= $type ?>">
                    <button type="submit" class="btn btn-primary btn-block" name="verify_account" id="verify_button" onclick="verifyAccount()">Verify Account</button>
                  </div>
                </div>
                
              </form>
            </section>
            <?php
    ?>
    <?php } else { ?>

    <section id="contact" class="contact section">
      <div class="container section-title" data-aos="fade-up">
        <h2>User Not Found</h2>
        <p class="mt-4">
          The user you are looking for cannot be found.
          Meanwhile, you may return to<a href="login.php"> login</a> page.
        </p>
      </div>
    </section>

    <?php } } else { require_once '404.php'; } ?>

  </main>

<?php include 'footer.php'; ?>

<script>
  $(document).ready(function() {

    $('#verifyAccountForm').submit(function(e) {
      e.preventDefault();
      
      var user_ID = $('#user_ID').val();
      var email = $('#email').val();
      var type = $('#type').val();

      $.ajax({
        type: 'POST',
        url: 'includes/processes.php',
        data: {
          action: 'verifyAccountFromEmail',
          user_ID: user_ID, 
          email: email,
          type: type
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
