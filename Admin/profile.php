<?php require_once 'sidebar.php'; ?>
<title><?= $system_info['system_name'] ?> | Profile settings</title>

        <!-- page content -->
        <div class="right_col" role="main">
          <div class="">
            <div class="page-title">
              <div class="title_left">
                <h3>Profile settings</h3>
              </div>
            </div>
            
            <div class="clearfix"></div>

            <div class="row">
              <div class="col-md-12 col-sm-12 ">
                <div class="x_panel">
                  <div class="x_title">
                    <h2>Manage Account Settings</h2>
                    <!-- <ul class="nav navbar-right panel_toolbox">
                      <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                      </li>
                      <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false"><i class="fa fa-wrench"></i></a>
                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                            <a class="dropdown-item" href="#">Settings 1</a>
                            <a class="dropdown-item" href="#">Settings 2</a>
                          </div>
                      </li>
                      <li><a class="close-link"><i class="fa fa-close"></i></a>
                      </li>
                    </ul> -->
                    <div class="clearfix"></div>
                  </div>
                  <div class="x_content">
                    <div class="col-md-3 col-sm-3  profile_left">
                      <div class="profile_img">
                        <div id="crop-avatar">
                          <!-- Current avatar -->
                          <img class="img-responsive avatar-view img-fluid d-block m-auto" src="../uploads/user-images/<?= $row['image'] ?>" alt="Avatar" title="Change the avatar">
                        </div>
                      </div>
                      <h3 class="text-center"><?= ucwords($row['firstname'].' '.$row['lastname']) ?></h3>
                      <p class="text-center"><?= $TypeName ?></p>

                      <br/>
                      <h4>Complete address</h4>
                      <ul class="list-unstyled user_data">
                        <li><i class="fa fa-map-marker user-profile-icon"></i> <?= ucwords($row['unit_street_num'].' '.$row['barangay'].' '.$row['city_municipality'].' '.$row['province'].' '.$row['zip_code']) ?>
                        </li>
                      </ul> 

                      <hr>
                      <h4>Contact details</h4>
                      <ul class="list-unstyled user_data">
                        <li>
                          <i class="fa fa-phone user-profile-icon"></i> +63 <?= $row['contact'] ?>
                        </li>
                        <li>
                          <i class="fa fa-envelope user-profile-icon"></i> <?= $row['email'] ?>
                        </li>
                      </ul> 

                      <?php if($user_type === 0): ?>
                      <hr>
                      <h4>Department designation</h4>
                      <ul class="list-unstyled user_data">
                        <li>
                          <i class="fa fa-building"></i> <?= $row['dept_name'] ?? 'N/A' ?>
                        </li>
                      </ul> 
                      <?php endif; ?>

                     <!--  <a class="btn btn-success"><i class="fa fa-edit m-right-xs"></i>Edit Profile</a>
                      <br /> -->

                      <!-- start skills -->
                      <!-- <h4>Skills</h4>
                      <ul class="list-unstyled user_data">
                        <li>
                          <p>Email</p>
                          <div class="progress progress_sm">
                            <div class="progress-bar bg-green" role="progressbar" data-transitiongoal="50"></div>
                          </div>
                        </li>
                        <li>
                          <p>Website Design</p>
                          <div class="progress progress_sm">
                            <div class="progress-bar bg-green" role="progressbar" data-transitiongoal="70"></div>
                          </div>
                        </li>
                        <li>
                          <p>Automation & Testing</p>
                          <div class="progress progress_sm">
                            <div class="progress-bar bg-green" role="progressbar" data-transitiongoal="30"></div>
                          </div>
                        </li>
                        <li>
                          <p>UI / UX</p>
                          <div class="progress progress_sm">
                            <div class="progress-bar bg-green" role="progressbar" data-transitiongoal="50"></div>
                          </div>
                        </li>
                      </ul> -->
                      <!-- end of skills -->

                    </div>
                    <div class="col-md-9 col-sm-9 ">

                      <div class="" role="tabpanel" data-example-id="togglable-tabs">
                        <ul id="myTab" class="nav nav-tabs bar_tabs" role="tablist">
                          <li role="presentation" class="active"><a href="#tab_content1" id="home-tab" role="tab" data-toggle="tab" aria-expanded="true">Account details</a>
                          </li>
                          <li role="presentation" class=""><a href="#tab_content2" role="tab" id="profile-tab" data-toggle="tab" aria-expanded="false">Manage profile</a>
                          </li>
                          <li role="presentation" class=""><a href="#tab_content3" role="tab" id="profile-tab2" data-toggle="tab" aria-expanded="false">Account security</a>
                          </li>
                        </ul>
                        <div id="myTabContent" class="tab-content">
                          <div role="tabpanel" class="tab-pane active " id="tab_content1" aria-labelledby="home-tab">

                            <form id="UpdateAdminDetails" method="POST">
                              <input type="hidden" class="form-control" name="user_ID" id="user_ID" value="<?= $row['user_ID'] ?>" required>

                              <div class="form-group row">
                                <div class="col-md-12">
                                  <h6><a href="#" class="text-primary">Basic information</a></h6>
                                </div>
                              </div>
                              <div class="form-group row">
                                <label for="firstname" class="col-sm-2 col-form-label">First name</label>
                                <div class="col-sm-10">
                                  <input type="text" class="form-control" name="firstname" id="firstname" placeholder="First name" value="<?= $row['firstname'] ?>" onkeyup="lettersOnly(this)" required>
                                </div>
                              </div>
                              <div class="form-group row">
                                <label for="middlename" class="col-sm-2 col-form-label">Middle name</label>
                                <div class="col-sm-10">
                                  <input type="text" class="form-control" name="middlename" id="middlename" placeholder="Middle name" value="<?= $row['middlename'] ?>" onkeyup="lettersOnly(this)">
                                </div>
                              </div>
                              <div class="form-group row">
                                <label for="lastname" class="col-sm-2 col-form-label">Last name</label>
                                <div class="col-sm-10">
                                  <input type="text" class="form-control" name="lastname" id="lastname" placeholder="Last name" value="<?= $row['lastname'] ?>" onkeyup="lettersOnly(this)" required>
                                </div>
                              </div>
                              <div class="form-group row">
                                <label for="suffix" class="col-sm-2 col-form-label">Suffix</label>
                                <div class="col-sm-10">
                                  <input type="text" class="form-control" name="suffix" id="suffix" placeholder="Suffix" value="<?= $row['suffix'] ?>">
                                </div>
                              </div>
                              <div class="form-group row">
                                <label for="birthplace" class="col-sm-2 col-form-label">Gender</label>
                                <div class="col-sm-10">
                                  <?php
                                  $genders = ['Male', 'Female', 'Other'];
                                  $selectedGender = $row['gender']; // Assuming $row contains the data for the current user
                                  ?>
                                  <select class="form-control" name="gender" id="gender" required>
                                    <option selected disabled value="">Select sex</option>
                                    <?php foreach ($genders as $gender): ?>
                                    <option value="<?= $gender ?>" <?php if ($selectedGender === $gender) { echo 'selected'; } ?>><?= $gender ?></option>
                                    <?php endforeach; ?>
                                  </select>
                                </div>
                              </div>
                              <div class="form-group row">
                                <label for="birthdate" class="col-sm-2 col-form-label">Date of Birth</label>
                                <div class="col-sm-10">
                                  <input type="date" class="form-control" name="birthdate" id="birthdate" value="<?= $row['birthdate'] ?>" required>
                                </div>
                              </div>

                              <div class="form-group row mt-4">
                                <div class="col-md-12">
                                  <h6><a href="#" class="text-primary">Complete address</a></h6>
                                </div>
                              </div>
                              <div class="form-group row">
                                <label for="unit_street_num" class="col-sm-2 col-form-label">Unit/Street number</label>
                                <div class="col-sm-10">
                                  <input type="text" class="form-control" name="unit_street_num" id="unit_street_num" value="<?= $row['unit_street_num'] ?>">
                                </div>
                              </div>
                              <div class="form-group row">
                                <label for="barangay" class="col-sm-2 col-form-label">Barangay</label>
                                <div class="col-sm-10">
                                  <input type="text" class="form-control" name="barangay" id="barangay" value="<?= $row['barangay'] ?>" required>
                                </div>
                              </div>
                              <div class="form-group row">
                                <label for="city_municipality" class="col-sm-2 col-form-label">City/Municipality</label>
                                <div class="col-sm-10">
                                  <input type="text" class="form-control" name="city_municipality" id="city_municipality" value="<?= $row['city_municipality'] ?>" required>
                                </div>
                              </div>
                              <div class="form-group row">
                                <label for="province" class="col-sm-2 col-form-label">Province</label>
                                <div class="col-sm-10">
                                  <input type="text" class="form-control" name="province" id="province" value="<?= $row['province'] ?>" required>
                                </div>
                              </div>
                              <div class="form-group row">
                                <label for="zip_code" class="col-sm-2 col-form-label">Zip Code</label>
                                <div class="col-sm-10">
                                  <input type="text" class="form-control" name="zip_code" id="zip_code" value="<?= $row['zip_code'] ?>" required>
                                </div>
                              </div>


                              <div class="form-group row mt-4">
                                <div class="col-md-12">
                                  <h6><a href="#" class="text-primary">Contact information</a></h6>
                                </div>
                              </div>
                              <div class="form-group row">
                                <label for="contact" class="col-sm-2 col-form-label">Contact number</label>
                                <div class="col-sm-10">
                                  <div class="input-group">
                                    <div class="input-group-text">+63</div>
                                    <input type="tel" class="form-control" pattern="[7-9]{1}[0-9]{9}" name="contact" id="contact" placeholder="9123456789" maxlength="10" value="<?= $row['contact'] ?>" required>
                                  </div>
                                </div>
                              </div>
                              <div class="form-group row">
                                <label for="email" class="col-sm-2 col-form-label">Email</label>
                                <div class="col-sm-10">
                                  <input type="email" class="form-control" name="email" id="email" placeholder="Email" value="<?= $row['email'] ?>" required>
                                </div>
                              </div>
                              <div class="form-group row">
                                <div class="col-sm-12 d-flex justify-content-end">
                                  <button type="submit" class="btn btn-success btn-sm"><i class="fa fa-save"></i> Submit</button>
                                </div>
                              </div>
                            </form>

                          </div>

                          <div role="tabpanel" class="tab-pane fade" id="tab_content2" aria-labelledby="profile-tab">
                            <form id="updateProfileForm" method="POST" enctype="multipart/form-data" class="p-4 rounded shadow-sm bg-white">
                              <input type="hidden" class="form-control" value="<?php echo $row['user_ID']; ?>" name="updateProfile_user_Id" id="updateProfile_user_Id">

                              <!-- Title Section -->
                              <div class="text-center mb-4">
                                  <h4 class="font-weight-bold text-primary">Update Your Profile</h4>
                                  <p class="text-muted">Make changes to your profile picture below</p>
                              </div>

                              <!-- Profile Picture and File Upload -->
                              <div class="row justify-content-center align-items-center mb-4">
                                  <!-- Profile Picture Preview -->
                                  <div class="col-lg-4 text-center mb-4">
                                      <label for="imagePreview" class="font-weight-bold text-dark">Profile Preview:</label>
                                      <div class="image-preview mx-auto" style="border: 2px solid #ddd; padding: 10px; border-radius: 50%; background-color: #f8f9fa; width: 150px; height: 150px;">
                                          <img id="imagePreview" src="../uploads/user-images/<?= $row['image'] ?>" alt="Image Preview" class="img-fluid rounded-circle" style="max-width: 100%; max-height: 100%; object-fit: cover;">
                                      </div>
                                  </div>

                                  <!-- File Upload Input -->
                                  <div class="col-lg-6">
                                      <div class="form-group">
                                          <label for="image" class="text-dark font-weight-bold">Profile picture</label>
                                          <div class="input-group">
                                              <div class="custom-file">
                                                  <input type="file" class="custom-file-input" id="image" name="image" onchange="getImagePreview(event)" required>
                                                  <label class="custom-file-label" for="image">Choose file</label>
                                              </div>
                                          </div>
                                          <small class="form-text text-danger">Max. 500KB. Only JPG/PNG allowed.</small>
                                      </div>
                                  </div>
                                  <div class="col-md-12">
                                    <div class="form-group d-flex justify-content-end">
                                      <button type="submit" class="btn btn-success btn-sm"> <i class="fa fa-save"></i> Save Changes </button>
                                    </div>
                                  </div>
                              </div>
                             
                          </form>

                          </div>

                          <div role="tabpanel" class="tab-pane fade" id="tab_content3" aria-labelledby="profile-tab">
                            <form id="updateAdminPassword" method="POST" enctype="multipart/form-data">
                                <input type="hidden" class="form-control" value="<?php echo $row['user_ID']; ?>" name="updatePassword_user_Id" id="updatePassword_user_Id">

                                <div class="mb-4">
                                    <h4 class="font-weight-bold text-primary">Change Password</h4>
                                    <p class="text-muted">Ensure your account is secure by updating your password below.</p>
                                </div>

                                <div class="form-group">
                                  <label for="OldPassword">Old password</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" id="OldPassword" placeholder="Old password" name="OldPassword" required minlength="8" style="text-transform: none;">
                                        <div class="input-group-append">
                                            <span class="input-group-text" id="toggleOldPassword">
                                                <i class="fa fa-eye" id="eyeOldPassword"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="password">New password</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" placeholder="Password" name="password" required id="password" minlength="8" style="text-transform: none;">
                                        <div class="input-group-append">
                                            <span class="input-group-text" id="togglePassword">
                                                <i class="fa fa-eye" id="eyePassword"></i>
                                            </span>
                                        </div>
                                    </div>
                                    <span id="password-message" class="text-bold" style="font-style: italic;font-size: 12px;color: #990000;"></span>
                                </div>

                                <div class="form-group">
                                  <label for="cpassword">Confirm password</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" name="cpassword" id="cpassword" placeholder="Confirm password" onkeyup="validate_confirm_password()" minlength="8" style="text-transform: none;" required>
                                        <div class="input-group-append">
                                            <span class="input-group-text" id="toggleConfirmPassword">
                                                <i class="fa fa-eye" id="eyeConfirmPassword"></i>
                                            </span>
                                        </div>
                                    </div>
                                    <small id="wrong_pass_alert" class="text-bold" style="font-style: italic; font-size: 12px;"></small>
                                </div>

                                <div class="form-group d-flex justify-content-end">
                                    <button type="submit" class="btn btn-success btn-sm mt-2" id="submit_button"><i class="fa fa-save"></i> Submit</button>
                                </div>
                            </form>
                          </div>

                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- /page content -->

<?php require_once '../includes/footer.php'; ?>
<script>

  $(document).ready(function () {

    $('#toggleOldPassword').click(function () {
        var input = $('#OldPassword');
        var icon = $('#eyeOldPassword');
        togglePasswordVisibility(input, icon);
    });

    $('#togglePassword').click(function () {
        var input = $('#password');
        var icon = $('#eyePassword');
        togglePasswordVisibility(input, icon);
    });

    $('#toggleConfirmPassword').click(function () {
        var input = $('#cpassword');
        var icon = $('#eyeConfirmPassword');
        togglePasswordVisibility(input, icon);
    });

    function togglePasswordVisibility(input, icon) {
        var type = input.attr('type') === 'password' ? 'text' : 'password';
        input.attr('type', type);
        icon.toggleClass('fa-eye fa-eye-slash');
    }


    // Add event listener to form submission
    $('#UpdateAdminDetails').submit(function(e) {
        e.preventDefault();

        // Serialize form data into an object
        var formData = $(this).serializeArray().reduce(function(obj, item) {
            obj[item.name] = item.value;
            return obj;
        }, {});

        // Add custom action
        formData.action = 'UpdateAdminDetails';

        $.ajax({
            type: 'POST',
            url: '../includes/processes.php',
            data: formData,
            success: function(response) {
                if (response.success) {
                  showSweetAlert("Success", response.message, "success", "profile.php"); //FORMAT: TITLE, TEXT, ICON, URL
                } else {
                  showSweetAlert("Error", response.message, "error"); //FORMAT: TITLE, TEXT, ICON, URL
                }
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    });


    // Add event listener to form submission
    $('#updateAdminPassword').submit(function(e) {
        e.preventDefault();
        var user_Id = $('#updatePassword_user_Id').val();
        var OldPassword = $('#OldPassword').val();
        var password = $('#password').val();
        var cpassword = $('#cpassword').val();

        $.ajax({
            type: 'POST',
            url: '../includes/processes.php',
            data: {
                action: 'updateUserPassword',
                type: "Administrator",
                user_Id: user_Id,
                OldPassword: OldPassword,
                password: password,
                cpassword: cpassword
            },
            success: function(response) {
                if (response.success) {
                  showSweetAlert("Success", response.message, "success", "profile.php"); //FORMAT: TITLE, TEXT, ICON, URL
                } else {
                  showSweetAlert("Error", response.message, "error"); //FORMAT: TITLE, TEXT, ICON, URL
                }
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    });


    // Add event listener to form submission
    $('#updateProfileForm').submit(function(e) {
        e.preventDefault();

        // Get form data
        var formData = new FormData($(this)[0]);

        // Add action parameter
        formData.append('action', 'updateProfileForm');

        // Optional: Add image file to formData if it exists
        var imageFile = $('#image')[0].files[0];
        if (imageFile) {
            formData.append('image', imageFile);
        }

        $.ajax({
            type: 'POST',
            url: '../includes/processes.php',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                if (response.success) {
                  showSweetAlert("Success", response.message, "success", "profile.php"); //FORMAT: TITLE, TEXT, ICON, URL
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