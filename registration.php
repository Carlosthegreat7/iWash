<?php 
  require_once 'header.php';
?>
<style>
form .form-control, form .form-select {
  border: 1px solid #ced4da !important;
  box-shadow: none !important;
}

form .form-control:focus, form .form-select:focus {
  border-color: #ced4da !important;
  outline: none !important;
  box-shadow: none !important;
}
</style>
<section id="testimonials" class="contact section bg-light">
  <div class="container section-title" data-aos="fade-up">
    <form id="SaveForm" method="post" role="form" class="php-email-form" autocomplete="off">
      <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10 col-sm-12 bg-white p-4">
          <h2>Customer Registration</h2>
          <p>Sign up to get started</p>
          <br>
          <div class="row mb-3">
            <div class="col-md-6">
              <input type="text" class="form-control" name="firstname" id="firstname" placeholder="First Name" required>
            </div>
            <div class="col-md-6">
              <input type="text" class="form-control" name="middlename" id="middlename" placeholder="Middle Name">
            </div>
          </div>
          <div class="row mb-3">
            <div class="col-md-6">
              <input type="text" class="form-control" name="lastname" id="lastname" placeholder="Last Name" required>
            </div>
            <div class="col-md-6">
              <input type="text" class="form-control" name="suffix" id="suffix" placeholder="Suffix (e.g., Jr., Sr.)">
            </div>
          </div>
          <div class="row mb-3">
            <div class="col-md-6">
              <select class="form-control form-select" name="gender" id="gender" required>
                <option value="" disabled selected>Select Gender</option>
                <option value="male">Male</option>
                <option value="female">Female</option>
              </select>
            </div>
            <div class="col-md-6 d-none">
              <input type="date" class="form-control" name="birthdate" id="birthdate" title="Birthday" onchange="edit_calculateAge()" max="<?php echo date('Y-m-d'); ?>">
            </div>
          </div>
          <div class="row mb-3">
            <div class="col-md-6">
              <input type="text" class="form-control" name="unit_street_num" id="unit_street_num" placeholder="Unit/Street Number" required>
            </div>
            <div class="col-md-6">
              <input type="text" class="form-control" name="barangay" id="barangay" placeholder="Barangay" required>
            </div>
          </div>
          <div class="row mb-3">
            <div class="col-md-6">
              <input type="text" class="form-control" name="city_municipality" id="city_municipality" placeholder="City/Municipality" required>
            </div>
            <div class="col-md-6">
              <input type="text" class="form-control" name="province" id="province" placeholder="Province" required>
            </div>
          </div>
          <div class="row mb-3">
            <div class="col-md-6 d-none">
              <input type="text" class="form-control" name="zip_code" id="zip_code" placeholder="ZIP Code">
            </div>
            <div class="col-md-6">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">+63</span>
                </div>
                <input type="tel" class="form-control" pattern="[7-9]{1}[0-9]{9}" name="contact" id="contact" placeholder="9123456789" maxlength="10" required>
              </div>
            </div>
            <div class="col-md-6">
              <input type="email" class="form-control" name="email" id="email" placeholder="Email" required>
            </div>
          </div>

          <div class="row gy-4 mb-3 text-start">
            <div class="col-md-6">
              <div class="input-group">
                  <input type="password" class="form-control" name="password" id="password" placeholder="Password" minlength="8" style="text-transform: none;" required>
                  <div class="input-group-append">
                      <span class="input-group-text" id="eye-toggle-password" onclick="togglePasswordVisibility('password')" style="padding: 10px;">
                          <i class="fa fa-eye" aria-hidden="true"></i>
                      </span>
                  </div>
              </div>
              <span id="password-message" class="text-bold text-danger" style="font-style: italic; font-size: 12px;"></span>
            </div>
            <div class="col-md-6">
              <div class="input-group">
                  <input type="password" class="form-control" name="cpassword" id="cpassword" placeholder="Retype password" onkeyup="validate_confirm_password()" minlength="8" style="text-transform: none;" required>
                  <div class="input-group-append">
                      <span class="input-group-text" id="eye-toggle-cpassword" onclick="togglePasswordVisibility('cpassword')" style="padding: 10px;">
                          <i class="fa fa-eye" aria-hidden="true"></i>
                      </span>
                  </div>
              </div>
              <small id="wrong_pass_alert" class="text-bold" style="font-style: italic; font-size: 12px;"></small>
            </div>
          </div>      
          <div class="text-center">
            <p>Already have an account? <a href="login-customer.php">Login here</a></p>
          </div>   
          <div class="text-center mt-4">
            <button type="submit" id="submit_button" class="btn btn-primary"><i class="fa fa-save"></i> Submit</button>
          </div>
          
        </div>
      </div>
    </form>
  </div>
</section>
<?php 
  require_once 'footer.php';
?>
<script>
  function togglePasswordVisibility(id) {
    const input = document.getElementById(id);
    if (input.type === "password") {
      input.type = "text";
    } else {
      input.type = "password";
    }
  }

  $(document).ready(function() {
    $('#SaveForm').submit(function(e) {
      e.preventDefault();
      showSweetAlert("Please wait", "An email message will be sent to the newly registered customer", "info"); //FORMAT: TITLE, TEXT, ICON
      const formData = new FormData($(this)[0]);
      formData.append('action', 'RegistrationForm');
      $.ajax({
        type: 'POST',
        url: 'includes/processes.php',
        data: formData,
        contentType: false,
        processData: false,
        success: function(response) {
          if (response.success) {
            showSweetAlert("Success", response.message, "success", "registration.php");
          } else {
            showSweetAlert("Error", response.message, "error");
          }
        },
        error: function(xhr) {
          console.error(xhr.responseText);
        }
      });
    });
  });
</script>
