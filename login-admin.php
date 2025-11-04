<?php include 'header.php'; ?>
<style>
  #appointment div.container {
    max-width: 440px; 
    background-color: white; 
    padding: 40px; 
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); 
    border-radius: 8px;
  }

  #appointment img {
    max-width: 120px;
  }
</style>

    <section id="appointment" class="appointment section p-4">

      <div class="container" data-aos="fade-up">
    
        <div class="text-center mb-4">
          <img src="uploads/logo/<?= $system_info['logo'] ?>" alt="Logo" >
        </div>

        <div class="text-center mb-3">
          <h2>Login</h2>
          <p class="text-muted">Enter your credentials to access your account</p>
        </div>

        <form id="loginForm" method="post" role="form" class="php-email-form" autocomplete="off">
          <div class="form-group mb-3">
            <input type="text" name="email" class="form-control" id="email" placeholder="Email" onkeydown="validation()" onkeyup="validation()" required="">
            <!-- FOR INVALID EMAIL -->
            <div class="input-group">
              <small id="text" style="font-style: italic;"></small>
            </div>
          </div>

          <div class="form-group mb-3">
            <input type="password" name="password" class="form-control" id="password" placeholder="Password" minlength="8" required="">
            <div class="form-check d-flex p-0">
              <input type="checkbox" id="remember" onclick="showPassword()">
              <label class="form-check-label" for="remember" style="margin-left: 5px; margin-top: 10px;">Show Password</label>
            </div>
          </div>

          <div class="form-group text-end mb-3">
            <a href="forgot-password.php?type=Administrator" class="forgot-password text-decoration-none">Forgot Password?</a>
          </div>

          <div class="text-center">
            <button type="submit" class="btn btn-primary w-100">Login</button>
          </div>
      </div>

    </section>

<?php include 'footer.php'; ?>
<script>
  document.addEventListener('DOMContentLoaded', function() {

    $('#loginForm').submit(function(e) {
        e.preventDefault();
        $.ajax({
            type: 'POST',
            url: 'includes/processes.php',
            data: {
                action: 'admin-login',
                email: $('#email').val(),
                password: $('#password').val()
            },
            success: function(response) {
                if (typeof response === 'string') {
                    try {
                        response = JSON.parse(response);
                    } catch (e) {
                        console.error('Invalid JSON response:', e);
                        return;
                    }
                }

                if (response.force_password_change) {
                    window.location.href = response.redirect;
                    return;
                }

                if (response.success) {
                    showSweetAlert("Sign in successful", response.message, "success");

                    setTimeout(function() {
                        if (response.redirect) {
                            window.location.href = response.redirect;
                        }
                    }, 2000);
                } else {
                    showSweetAlert("Login Error", response.message, "error");
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX error: ', xhr.responseText);
            }
        });
    });


  });
</script>