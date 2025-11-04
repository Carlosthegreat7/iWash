<?php require_once 'sidebar.php'; ?>
<title><?= $system_info['system_name'] ?> | Admin roles</title>

        <!-- page content -->
        <div class="right_col" role="main">
          <div class="">
            <div class="page-title">
              <div class="title_left">
                <h3>Admin roles</h3>
              </div>
            </div>
            
            <div class="clearfix"></div>

            <div class="row">
              <div class="col-md-12 col-sm-12 ">
                <div class="x_panel">
                  <div class="x_title">
                    <h2>Manage Admin roles</h2>
                    
                    <div class="clearfix"></div>
                  </div>
                  <div class="x_content">
                    <!-- ADD MODAL -->
                    <div class="modal fade" id="AddNew" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg"> <!-- Changed to modal-lg for larger size -->
                            <form id="SaveForm" autocomplete="off" enctype="multipart/form-data">
                                <div class="modal-content">
                                    <div class="modal-header bg-light">
                                        <h5 class="modal-title" id="exampleModalLabel">New Account</h5>
                                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true"><i class="fa-solid fa-circle-xmark"></i></span>
                                        </button>
                                    </div>
                                    <div class="modal-body">

                                        <div class="row">
                                            <div class="col-md-12">
                                              <h6><a href="#" class="text-primary">Basic information</a></h6>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-md-6">
                                                <label for="user_type">Role</label>
                                                <select class="form-control" name="user_type" id="user_type" required>
                                                    <option value="" selected disabled>Select role</option>
                                                    <option value="Administrator">Administrator</option>
                                                    <option value="Staff">Staff</option>
                                                    <option value="Owner">Owner</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row gy-4 mt-2">
                                            <div class="form-group col-md-6">
                                              <label for="firstname">First name</label>
                                              <input type="text" class="form-control" name="firstname" id="firstname" placeholder="First name" onkeyup="lettersOnly(this)" required>
                                            </div>
                                            <div class="form-group col-md-6">
                                              <label for="middlename">Middle name</label>
                                              <input type="text" class="form-control"  name="middlename" id="middlename" placeholder="Middle name" onkeyup="lettersOnly(this)">
                                            </div>
                                            <div class="form-group col-md-6">
                                              <label for="lastname">Last name</label>
                                              <input type="text" class="form-control" name="lastname" id="lastname" placeholder="Last name" required>
                                            </div>
                                            <div class="form-group col-md-3">
                                              <label for="suffix">Suffix</label>
                                              <input type="text" class="form-control" name="suffix" id="suffix" placeholder="Jr., Sr., I, II, III">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-md-6">
                                              <label for="gender">Gender</label>
                                              <select class="form-control form-select" name="gender" id="gender" required>
                                                <option selected disabled value="">Select gender</option>
                                                <option value="Male">Male</option>
                                                <option value="Female">Female</option>
                                                <option value="Other">Other</option>
                                              </select>
                                            </div>
                                            <div class="form-group col-md-6">
                                              <label for="birthdate">Date of birth</label>
                                              <input type="date" class="form-control" name="birthdate" id="birthdate" data-toggle="birthday" title="Date of birth" onchange="calculateAge()" max="<?php echo date('Y-m-d'); ?>" required>
                                            </div>
                                          </div>
                              

                                        <div class="row mt-3">
                                            <div class="col-md-12">
                                              <h6><a href="#" class="text-primary">Complete address</a></h6>
                                            </div>
                                        </div>

                                        <div class="row gy-4 mt-2">
                                            <div class="form-group col-md-6">
                                              <label for="unit_street_num">Unit/Street number</label>
                                              <input type="text" class="form-control" name="unit_street_num" id="unit_street_num" placeholder="Unit/Street number">
                                            </div>
                                            <div class="form-group col-md-6">
                                              <label for="barangay">Barangay</label>
                                              <input type="text" class="form-control" name="barangay" id="barangay" placeholder="Barangay" required>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-md-6">
                                              <label for="city_municipality">City/Municipality</label>
                                              <input type="text" class="form-control" name="city_municipality" id="city_municipality" placeholder="City/Municipality" required>
                                            </div>
                                            <div class="form-group col-md-6">
                                              <label for="province">Province</label>
                                              <input type="text" class="form-control" name="province" id="province" placeholder="Province" required>
                                            </div>
                                            <div class="form-group col-md-6">
                                              <label for="zip_code">Zip Code</label>
                                              <input type="text" class="form-control" name="zip_code" id="zip_code" placeholder="Zip Code" required>
                                            </div>
                                        </div>


                                          <div class="row mt-3">
                                            <div class="col-md-12">
                                              <h6><a href="#" class="text-primary">Contant details</a></h6>
                                            </div>
                                        </div>

                                            <div class="row mt-2">
                                            <div class="form-group col-md-6">
                                              <label for="contact">Mobile number</label>
                                              <div class="input-group">
                                                <div class="input-group-text">+63</div>
                                                <input type="tel" class="form-control" pattern="[7-9]{1}[0-9]{9}" name="contact" id="contact" placeholder="9123456789" maxlength="10" required>
                                                 <!-- FOR INVALID CONTACT -->
                                                  <div class="input-group">
                                                    <small class="text-danger" id="contact_error" style="font-style: italic;"></small>
                                                  </div>
                                              </div>
                                            </div>
                                            <div class="form-group col-md-6">
                                              <label for="email">Email address</label>
                                              <input type="email" class="form-control" name="email" id="email" placeholder="Email address" onkeydown="validation()" onkeyup="validation()" required>
                                              <!-- FOR INVALID EMAIL -->
                                              <div class="input-group">
                                                <small class="text-danger" id="text" style="font-style: italic;"></small>
                                              </div>
                                            </div>
                                          </div>

                                          <div class="row mt-3">
                                            <div class="col-md-12">
                                              <h6><a href="#" class="text-primary">Account password</a></h6>
                                            </div>
                                        </div>

                                            <div class="row mt-2">
                                            <div class="form-group col-md-6">
                                              <label for="password">Password</label>
                                              <div class="input-group">
                                                  <input type="password" class="form-control" name="password" id="password" placeholder="Password" minlength="8" style="text-transform: none;" required>
                                                  <div class="input-group-append">
                                                      <span class="input-group-text" id="eye-toggle-password" onclick="togglePasswordVisibility('password')">
                                                          <i class="fa fa-eye" aria-hidden="true"></i>
                                                      </span>
                                                  </div>
                                              </div>
                                              <span id="password-message" class="text-bold" style="font-style: italic; font-size: 12px; color: #990000;"></span>
                                            </div>
                                            <div class="form-group col-md-6">
                                              <label for="cpassword">Confirm password</label>
                                              <div class="input-group">
                                                  <input type="password" class="form-control" name="cpassword" id="cpassword" placeholder="Retype password" onkeyup="validate_confirm_password()" minlength="8" style="text-transform: none;" required>
                                                  <div class="input-group-append">
                                                      <span class="input-group-text" id="eye-toggle-cpassword" onclick="togglePasswordVisibility('cpassword')">
                                                          <i class="fa fa-eye" aria-hidden="true"></i>
                                                      </span>
                                                  </div>
                                              </div>
                                              <small id="wrong_pass_alert" class="text-bold" style="font-style: italic; font-size: 12px;"></small>
                                            </div>
                                          </div>
                                    </div>  
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal"><i class="fa fa-times"></i> Cancel</button>
                                        <button type="submit" class="btn btn-primary btn-sm" id="submit_button"><i class="fa fa-save"></i> Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- UPDATE MODAL -->
                    <div class="modal fade" id="UpdateModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg"> <!-- Changed to modal-lg for larger size -->
                            <form id="UpdateForm" autocomplete="off" enctype="multipart/form-data">
                                <div class="modal-content">
                                    <div class="modal-header bg-light">
                                        <h5 class="modal-title" id="exampleModalLabel">Update Account</h5>
                                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true"><i class="fa-solid fa-circle-xmark"></i></span>
                                        </button>
                                    </div>
                                    <div class="modal-body">

                                        <input type="hidden" class="form-control" name="user_ID" id="edit_user_ID" required>

                                        <div class="row">
                                            <div class="col-md-12">
                                              <h6><a href="#" class="text-primary">Basic information</a></h6>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-md-6">
                                                <label for="user_type">Role</label>
                                                <select class="form-control" name="user_type" id="edit_user_type" required>
                                                    <option value="" selected disabled>Select role</option>
                                                    <option value="Administrator">Administrator</option>
                                                    <option value="Staff">Staff</option>
                                                    <option value="Owner">Owner</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row gy-4 mt-2">
                                            <div class="form-group col-md-6">
                                              <label for="firstname">First name</label>
                                              <input type="text" class="form-control" name="firstname" id="edit_firstname" placeholder="First name" onkeyup="edit_lettersOnly(this)" required>
                                            </div>
                                            <div class="form-group col-md-6">
                                              <label for="middlename">Middle name</label>
                                              <input type="text" class="form-control"  name="middlename" id="edit_middlename" placeholder="Middle name" onkeyup="edit_lettersOnly(this)">
                                            </div>
                                            <div class="form-group col-md-6">
                                              <label for="lastname">Last name</label>
                                              <input type="text" class="form-control" name="lastname" id="edit_lastname" placeholder="Last name" required>
                                            </div>
                                            <div class="form-group col-md-3">
                                              <label for="suffix">Suffix</label>
                                              <input type="text" class="form-control" name="suffix" id="edit_suffix" placeholder="Jr., Sr., I, II, III">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-md-6">
                                              <label for="gender">Gender</label>
                                              <select class="form-control form-select" name="gender" id="edit_gender" required>
                                                <option selected disabled value="">Select gender</option>
                                                <option value="Male">Male</option>
                                                <option value="Female">Female</option>
                                                <option value="Other">Other</option>
                                              </select>
                                            </div>
                                            <div class="form-group col-md-6">
                                              <label for="birthdate">Date of birth</label>
                                              <input type="date" class="form-control" name="birthdate" id="edit_birthdate" data-toggle="birthday" title="Date of birth" onchange="edit_calculateAge()" max="<?php echo date('Y-m-d'); ?>" required>
                                            </div>
                                          </div>
                              

                                        <div class="row mt-3">
                                            <div class="col-md-12">
                                              <h6><a href="#" class="text-primary">Complete address</a></h6>
                                            </div>
                                        </div>

                                        <div class="row gy-4 mt-2">
                                            <div class="form-group col-md-6">
                                              <label for="unit_street_num">Unit/Street number</label>
                                              <input type="text" class="form-control" name="unit_street_num" id="edit_unit_street_num" placeholder="Unit/Street number">
                                            </div>
                                            <div class="form-group col-md-6">
                                              <label for="barangay">Barangay</label>
                                              <input type="text" class="form-control" name="barangay" id="edit_barangay" placeholder="Barangay" required>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-md-6">
                                              <label for="city_municipality">City/Municipality</label>
                                              <input type="text" class="form-control" name="city_municipality" id="edit_city_municipality" placeholder="City/Municipality" required>
                                            </div>
                                            <div class="form-group col-md-6">
                                              <label for="province">Province</label>
                                              <input type="text" class="form-control" name="province" id="edit_province" placeholder="Province" required>
                                            </div>
                                            <div class="form-group col-md-6">
                                              <label for="zip_code">Zip Code</label>
                                              <input type="text" class="form-control" name="zip_code" id="edit_zip_code" placeholder="Zip Code" required>
                                            </div>
                                        </div>


                                          <div class="row mt-3">
                                            <div class="col-md-12">
                                              <h6><a href="#" class="text-primary">Contant details</a></h6>
                                            </div>
                                        </div>

                                            <div class="row mt-2">
                                            <div class="form-group col-md-6">
                                              <label for="contact">Mobile number</label>
                                              <div class="input-group">
                                                <div class="input-group-text">+63</div>
                                                <input type="tel" class="form-control" pattern="[7-9]{1}[0-9]{9}" name="contact" id="edit_contact" placeholder="9123456789" maxlength="10" required>
                                                <!-- FOR INVALID CONTACT -->
                                                  <div class="input-group">
                                                    <small class="text-danger" id="edit_contact_error" style="font-style: italic;"></small>
                                                  </div>
                                              </div>
                                            </div>
                                            <div class="form-group col-md-6">
                                              <label for="email">Email address</label>
                                              <input type="email" class="form-control" name="email" id="edit_email" placeholder="Email address" onkeydown="edit_email_validation()" onkeyup="edit_email_validation()" required>
                                              <!-- FOR INVALID EMAIL -->
                                              <div class="input-group">
                                                <small class="text-danger" id="edit_text" style="font-style: italic;"></small>
                                              </div>
                                            </div>
                                          </div>

                                    </div>  
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal"><i class="fa fa-times"></i> Cancel</button>
                                        <button type="submit" class="btn btn-primary btn-sm" id="edit_submit_button"><i class="fa fa-save"></i> Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="card-box bg-white table-responsive pb-2">
                      <button data-toggle="modal" data-target="#AddNew" class="btn btn-sm btn-primary mb-3 ml-3"><i class="fa fa-plus"></i> Add new</button>
                        <table id="datatable" class="table table-striped table-bordered table-hover" style="width:100%">
                            <thead>
                                <tr>
                                      <th>PROFILE</th>
                                      <th>FULL NAME</th>
                                      <th>CONTACT DETAILS</th>
                                      <th>ROLE</th>
                                      <th>DATE ADDED</th>
                                      <th>ACTIONS</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                      $instructor = $db->getUsers();
                                      while($row2 = $instructor->fetch_assoc()) {

                                        $userType = $row2['user_type'];
                                        switch ($userType) {
                                          case "Administrator":
                                              $badgeClass = 'badge-primary';
                                              $TypeName = 'Administrator';
                                              break;
                                          case "Staff":
                                              $badgeClass = 'badge-success';
                                              $TypeName = 'Staff';
                                              break;
                                          case "Owner":
                                              $badgeClass = 'badge-warning';
                                              $TypeName = 'Owner';
                                              break;
                                          case "Customer":
                                              $badgeClass = 'badge-info';
                                              $TypeName = 'Customer';
                                              break;
                                          default:
                                              $badgeClass = 'badge-dark';
                                              $TypeName = 'Unknown';
                                              break;
                                      }
                                ?>
                                <tr>
                                  <td>
                                    <a data-toggle="modal" data-target="#viewphoto<?php echo $row2['user_ID']; ?>">
                                      <img src="../uploads/user-images/<?php echo $row2['image']; ?>" alt="" width="35" height="35" class="img-circle d-block m-auto" style="box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;">
                                    </a>
                                  </td>
                                  <td><?= ucwords($row2['firstname'].' '.$row2['middlename'].' '.$row2['lastname'].' '.$row2['suffix']) ?></td>
                                  <td>
                                    <i class="fa fa-envelope"></i>: <?= $row2['email'] ?> <br>
                                    <i class="fa fa-phone"></i>: +63<?= ucwords($row2['contact']) ?>
                                  </td>
                                  <td><span class="badge <?= $badgeClass?>"><?= $TypeName ?></span></td>
                                  <td><?= date("F d, Y", strtotime($row2['created_at'])) ?></td>
                                  <td>
                                    <button type="button" class="btn btn-info btn-sm view-candidate" data-toggle="modal" data-target="#details<?php echo $row2['user_ID']; ?>">
                                        <i class="fa fa-info-circle"></i> Details
                                    </button>
                                    <button type="button" class="btn btn-success btn-sm edit-user" 
                                        data-user-id="<?= $row2['user_ID']; ?>" 
                                        data-usertype="<?= $row2['user_type']; ?>" 
                                        data-firstname="<?= htmlspecialchars($row2['firstname']); ?>" 
                                        data-middlename="<?= htmlspecialchars($row2['middlename']); ?>" 
                                        data-lastname="<?= htmlspecialchars($row2['lastname']); ?>" 
                                        data-suffix="<?= htmlspecialchars($row2['suffix']); ?>" 
                                        data-gender="<?= htmlspecialchars($row2['gender']); ?>" 
                                        data-birthdate="<?= $row2['birthdate']; ?>" 
                                        data-unit-street-num="<?= htmlspecialchars($row2['unit_street_num']); ?>" 
                                        data-barangay="<?= htmlspecialchars($row2['barangay']); ?>" 
                                        data-city-municipality="<?= htmlspecialchars($row2['city_municipality']); ?>" 
                                        data-province="<?= htmlspecialchars($row2['province']); ?>" 
                                        data-zip-code="<?= htmlspecialchars($row2['zip_code']); ?>" 
                                        data-contact="<?= htmlspecialchars($row2['contact']); ?>" 
                                        data-email="<?= htmlspecialchars($row2['email']); ?>">
                                        <i class="fa fa-edit"></i> Edit
                                    </button>

                                    <button type="button" class="btn btn-danger btn-sm delete-admin" data-admin-id="<?= $row2['user_ID']; ?>" <?php if($row2['user_ID'] === $id || $row2['user_type'] === "Owner") { echo 'disabled'; } ?>>
                                            <i class="fa fa-trash"></i> Delete
                                        </button>
                                  </td>
                                </tr>

                                <!-- VIEW PROFILE PHOTO -->
                                <div class="modal fade" id="viewphoto<?php echo $row2['user_ID']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                  <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                      <div class="modal-header bg-light">
                                        <h5 class="modal-title" id="exampleModalLabel"><?= $TypeName?>'s' photo</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true"><i class="fa-solid fa-circle-xmark"></i></span>
                                        </button>
                                      </div>
                                      <div class="modal-body d-flex justify-content-center">
                                        <img src="../uploads/user-images/<?php echo $row2['image']; ?>" alt="" width="200" height="200" class="img-circle" style="box-shadow: rgba(149, 157, 165, 0.2) 0px 8px 24px;">
                                      </div>
                                      <div class="modal-footer alert-light d-flex justify-content-center">
                                        <a href="../uploads/user-images/<?php echo $row2['image']; ?>" type="button" class="btn btn-primary btn-sm" download><i class="fa fa-download"></i> Download</a>
                                      </div>
                                    </div>
                                  </div>
                                </div>

                                <!-- VIEW MODAL -->
                                <div class="modal fade" id="details<?php echo $row2['user_ID']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                  <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                      <div class="modal-header">
                                        <?= $TypeName?>'s details
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true"><i class="fa-solid fa-circle-xmark"></i></span>
                                        </button>
                                      </div>
                                      <div class="modal-body">
                                        <div class="row gutters-sm">
                                          <div class="col-md-4 mb-3">
                                            <div class="card mt-3">
                                              <div class="card-body">
                                                <div class="d-flex flex-column align-items-center text-center">
                                                  <img src="../uploads/user-images/<?php echo $row2['image']; ?>" alt="Admin" class="rounded-circle" width="150" height="150" style="box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;">
                                                  <div class="mt-3">
                                                    <h4><?= ucwords($row2['firstname'].' '.$row2['middlename'].' '.$row2['lastname'].' '.$row2['suffix']) ?></h4>
                                                    <p class="text-secondary mb-1">
                                                      <span class="badge <?= $badgeClass ?>"><?= $TypeName ?></span>
                                                    </p>
                                                  </div>
                                                </div>
                                                <hr>
                                                <p style="font-size: 15px;"><b>Birthday:</b> <?= $row2['birthdate'] ?></p>
                                                <p style="font-size: 15px;"><b>Address:</b> <?= ucwords($row2['unit_street_num'].' '.$row2['barangay'].' '.$row2['city_municipality'].' '.$row2['province'].' '.$row2['zip_code']) ?></p>
                                              </div>
                                            </div>
                                          </div>
                                          <div class="col-md-8">
                                            <div class="card mb-3 mt-3">
                                              <div class="card-body">
                                                <div class="row">
                                                  <div class="col-12">
                                                    <a href="#">Basic info:</a>
                                                  </div>
                                                </div>
                                                <hr>
                                                <div class="row">
                                                  <div class="col-sm-3">
                                                    <h6 class="mb-0">Full Name</h6>
                                                  </div>
                                                  <div class="col-sm-9 text-secondary">
                                                    <?= ucwords($row2['firstname'].' '.$row2['middlename'].' '.$row2['lastname'].' '.$row2['suffix']) ?>
                                                  </div>
                                                </div>
                                                <hr>
                                                <div class="row">
                                                  <div class="col-sm-3">
                                                    <h6 class="mb-0">Gender</h6>
                                                  </div>
                                                  <div class="col-sm-9 text-secondary">
                                                    <?= ucwords($row2['gender']) ?>
                                                  </div>
                                                </div>
                                                <hr>
                                                <div class="row">
                                                  <div class="col-12">
                                                    <a href="#">Contact details:</a>
                                                  </div>
                                                </div>
                                                <hr>
                                                <div class="row">
                                                  <div class="col-sm-3">
                                                    <h6 class="mb-0">Contact number</h6>
                                                  </div>
                                                  <div class="col-sm-9 text-secondary">
                                                    +63 <?= ucwords($row2['contact']) ?>
                                                  </div>
                                                </div>
                                                <hr>
                                                <div class="row">
                                                  <div class="col-sm-3">
                                                    <h6 class="mb-0">Email</h6>
                                                  </div>
                                                  <div class="col-sm-9 text-secondary">
                                                    <?= ucwords($row2['email']) ?>
                                                  </div>
                                                </div>
                                              </div>
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                      <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary btn-xs" data-dismiss="modal">Close</button>
                                      </div>
                                    </div>
                                  </div>
                                </div>

                                <?php } ?>
                                </tbody>
                        </table>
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
  $(document).ready(function() {

    const userTypeSelect = document.getElementById('user_type');
    const departmentContainer = document.getElementById('department-container');
    const deptSelect = document.getElementById('dept_ID');
    
    userTypeSelect.addEventListener('change', function() {
        if (userTypeSelect.value == '0') {
            departmentContainer.style.display = 'block';
            deptSelect.setAttribute('required', 'required'); 
        } else { 
            departmentContainer.style.display = 'none'; 
            deptSelect.removeAttribute('required'); 
        }
    });


      
    $('#SaveForm').submit(function(e) {
        e.preventDefault();
        // showSweetAlert("Please wait", "An email message will be sent to the newly registered recipient", "info"); //FORMAT: TITLE, TEXT, ICON
        var formData = new FormData($(this)[0]);
        formData.append('action', 'AddAdminForm');
        $.ajax({
            type: 'POST',
            url: '../includes/processes.php',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                if (response.success) {
                  showSweetAlert("Added successfully", response.message, "success", "admin.php"); //FORMAT: TITLE, TEXT, ICON, URL
                } else {
                  showSweetAlert("Error", response.message, "error"); //FORMAT: TITLE, TEXT, ICON, URL
                }
            }, error: function(xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    });


    // Populate update modal with candidate data
    $('.edit-user').on('click', function() {
        const userID = $(this).data('user-id');
        const usertype = $(this).data('usertype');
        const firstname = $(this).data('firstname');
        const middlename = $(this).data('middlename');
        const lastname = $(this).data('lastname');
        const suffix = $(this).data('suffix');
        const gender = $(this).data('gender');
        const birthdate = $(this).data('birthdate');
        const unitStreetNum = $(this).data('unit-street-num');
        const barangay = $(this).data('barangay');
        const cityMunicipality = $(this).data('city-municipality');
        const province = $(this).data('province');
        const zipCode = $(this).data('zip-code');
        const contact = $(this).data('contact');
        const email = $(this).data('email');

        // Set values in the update modal
        $('#edit_user_ID').val(userID);
        $('#edit_user_type').val(usertype);
        $('#edit_firstname').val(firstname);
        $('#edit_middlename').val(middlename);
        $('#edit_lastname').val(lastname);
        $('#edit_suffix').val(suffix);
        $('#edit_gender').val(gender);
        $('#edit_birthdate').val(birthdate);
        $('#edit_unit_street_num').val(unitStreetNum);
        $('#edit_barangay').val(barangay);
        $('#edit_city_municipality').val(cityMunicipality);
        $('#edit_province').val(province);
        $('#edit_zip_code').val(zipCode);
        $('#edit_contact').val(contact);
        $('#edit_email').val(email);

        $('#UpdateModal').modal('show');
    });

    
    $('#UpdateForm').submit(function(e) {
        e.preventDefault();
        var formData = new FormData($(this)[0]);
        formData.append('action', 'UpdateAdminForm');
        $.ajax({
            type: 'POST',
            url: '../includes/processes.php',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                if (response.success) {
                  showSweetAlert("Updated successfully", response.message, "success", "admin.php"); //FORMAT: TITLE, TEXT, ICON, URL
                } else {
                  showSweetAlert("Error", response.message, "error"); //FORMAT: TITLE, TEXT, ICON, URL
                }
            }, error: function(xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    });


    $('#datatable').on('click', '.delete-admin', function() {
        var user_ID = $(this).data('admin-id');
        console.log("user_ID:", user_ID);
        confirmDeletion("users", "user_ID", user_ID, "admin.php");
    });


  });

</script>
