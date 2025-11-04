<?php require_once 'sidebar.php'; ?>
<title><?= $system_info['system_name'] ?> | Customer records</title>

        <!-- page content -->
        <div class="right_col" role="main">
          <div class="">
            <div class="page-title">
              <div class="title_left">
                <h3>Customer records</h3>
              </div>
            </div>
            
            <div class="clearfix"></div>

            <div class="row">
              <div class="col-md-12 col-sm-12 ">
                <div class="x_panel">
                  <div class="x_title">
                    <h2>Manage Customer records</h2>
                    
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
                                            <div class="form-group col-md-6 d-none">
                                              <label for="birthdate">Date of birth</label>
                                              <input type="date" class="form-control" name="birthdate" id="birthdate" data-toggle="birthday" title="Date of birth" onchange="calculateAge()" max="<?php echo date('Y-m-d'); ?>">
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
                                            <div class="form-group col-md-6 d-none">
                                              <label for="zip_code">Zip Code</label>
                                              <input type="text" class="form-control" name="zip_code" id="zip_code" placeholder="Zip Code">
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

                                        <input type="hidden" class="form-control" name="customer_ID" id="edit_user_ID" required>

                                        <div class="row">
                                            <div class="col-md-12">
                                              <h6><a href="#" class="text-primary">Basic information</a></h6>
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
                                            <div class="form-group col-md-6 d-none">
                                              <label for="birthdate">Date of birth</label>
                                              <input type="date" class="form-control" name="birthdate" id="edit_birthdate" data-toggle="birthday" title="Date of birth" onchange="edit_calculateAge()" max="<?php echo date('Y-m-d'); ?>" >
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
                                            <div class="form-group col-md-6 d-none">
                                              <label for="zip_code">Zip Code</label>
                                              <input type="text" class="form-control" name="zip_code" id="edit_zip_code" placeholder="Zip Code">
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

                    <!-- Delete Modal -->
                    <div class="modal fade" id="DeleteModal" tabindex="-1" aria-labelledby="DeleteModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <form id="DeleteForm" autocomplete="off">
                                <div class="modal-content">
                                    <div class="modal-header bg-light">
                                        <h5 class="modal-title" id="DeleteModalLabel">Delete Customer</h5>
                                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true"><i class="fa-solid fa-circle-xmark"></i></span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <input type="hidden" name="customer_ID" id="delete_customer_ID">
                                        <p>Are you sure you want to delete this customer?</p>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
                                            <i class="fa fa-times"></i> Cancel
                                        </button>
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="fa fa-trash"></i> Delete
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="card-box bg-white table-responsive pb-2">
                      <?php if($user_type === "Administrator" || $user_type === "Owner"): ?>
                      <div class="filters ml-3 d-flex">
                        <button data-toggle="modal" data-target="#AddNew" class="btn btn-sm btn-primary mb-3 mt-3"><i class="fa fa-plus"></i> Add new</button>
                      </div>
                      <?php endif; ?>
                      <div class="filters ml-3 d-flex">
                        <form id="export_record" method="POST" action="../includes/export_records.php" target="_blank" class="form-inline d-none">
                          <input type="hidden" name="action" value="export_record">
                            <div class="form-group mr-2">
                                <label for="filter_section_ID" class="mr-2">Section</label>
                                <select class="form-control" name="section_ID" id="filter_section_ID">
                                    <option value="" selected disabled>Select section</option>
                                </select>
                            </div>
                            <div class="form-group mr-2">
                                <label for="date_from" class="mr-2">Date From</label>
                                <input type="date" id="date_from" name="date_from" class="form-control" max="<?= date('Y-m-d') ?>">
                            </div>
                            <div class="form-group mr-2">
                                <label for="date_to" class="mr-2">Date From</label>
                                <input type="date" id="date_to" name="date_to" class="form-control" max="<?= date('Y-m-d') ?>">
                            </div>
                            <button type="submit" id="applyFilters" class="btn btn-danger btn-sm mt-1" name="export_record"><i class="fa fa-file"></i> Export</button>
                        </form> 
                      </div>
                      <br>
                      <table id="datatable" class="table table-striped table-bordered table-hover" style="width:100%">
                          <thead>
                              <tr>
                                    <th>CUSTOMER ID</th>
                                    <th>PROFILE</th>
                                    <th>FULL NAME</th>
                                    <th>GENDER</th>
                                    <th>CONTACT</th>
                                    <th>EMAIL</th>
                                    <th>DATE ADDED</th>
                                    <th>ACTIONS</th>
                              </tr>
                          </thead>
                          <tbody>
                              <?php
                                    $instructor = $db->getCustomerRecords();
                                    while($row2 = $instructor->fetch_assoc()) {
                              ?>
                              <tr>
                                <td><?= $row2['customer_ID'] ?></td>
                                <td>
                                  <a data-toggle="modal" data-target="#viewphoto<?php echo $row2['customer_ID']; ?>">
                                    <img src="../uploads/customer-images/<?php echo $row2['profile_img']; ?>" alt="" width="35" height="35" class="img-circle d-block m-auto" style="box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;">
                                  </a>
                                </td>
                                <td><?= ucwords($row2['firstname'].' '.$row2['middlename'].' '.$row2['lastname'].' '.$row2['suffix']) ?></td>
                                <td><?= ucwords($row2['gender'] ?? 'N/A') ?></td>
                                <td><?= '+63'.$row2['contact'] ?></td>
                                <td><?= ucwords($row2['email'] ?? 'N/A') ?></td>
                                <td><?= date("F d, Y", strtotime($row2['created_at'])) ?></td>
                                <td>
                                  <button type="button" class="btn btn-info btn-sm view-candidate" data-toggle="modal" data-target="#details<?php echo $row2['customer_ID']; ?>">
                                      <i class="fa fa-info-circle"></i> Details
                                  </button>
                                  <?php if($user_type === "Administrator" || $user_type === "Owner"): ?>
                                  <button type="button" class="btn btn-success btn-sm edit-customer" 
                                      data-customer-id="<?= $row2['customer_ID']; ?>" 
                                      data-firstname="<?= htmlspecialchars($row2['firstname']); ?>" 
                                      data-middlename="<?= htmlspecialchars($row2['middlename']); ?>" 
                                      data-lastname="<?= htmlspecialchars($row2['lastname']); ?>" 
                                      data-suffix="<?= htmlspecialchars($row2['suffix']); ?>" 
                                      data-gender="<?= htmlspecialchars($row2['gender']); ?>" 
                                      data-birthdate="<?= $row2['birthdate'] ?? ''; ?>" 
                                      data-unit-street-num="<?= htmlspecialchars($row2['unit_street_num']); ?>" 
                                      data-barangay="<?= htmlspecialchars($row2['barangay']); ?>" 
                                      data-city-municipality="<?= htmlspecialchars($row2['city_municipality']); ?>" 
                                      data-province="<?= htmlspecialchars($row2['province']); ?>" 
                                      data-zip-code="<?= htmlspecialchars($row2['zip_code'] ?? ''); ?>" 
                                      data-contact="<?= htmlspecialchars($row2['contact']); ?>" 
                                      data-email="<?= htmlspecialchars($row2['email']); ?>">
                                      <i class="fa fa-edit"></i> Edit
                                  </button>
                                  <?php endif; ?>
                                  <button type="button" class="btn btn-danger btn-sm delete-customer" data-customer-id="<?= $row2['customer_ID']; ?>">
                                          <i class="fa fa-trash"></i> Delete
                                      </button>
                                </td>
                              </tr>

                              <!-- VIEW PROFILE PHOTO -->
                              <div class="modal fade" id="viewphoto<?php echo $row2['customer_ID']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                  <div class="modal-content">
                                    <div class="modal-header bg-light">
                                      <h5 class="modal-title" id="exampleModalLabel">Student's photo</h5>
                                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                      <span aria-hidden="true"><i class="fa-solid fa-circle-xmark"></i></span>
                                      </button>
                                    </div>
                                    <div class="modal-body d-flex justify-content-center">
                                      <img src="../uploads/student-images/<?php echo $row2['profile_img']; ?>" alt="" width="200" height="200" class="img-circle" style="box-shadow: rgba(149, 157, 165, 0.2) 0px 8px 24px;">
                                    </div>
                                    <div class="modal-footer alert-light d-flex justify-content-center">
                                      <a href="../uploads/student-images/<?php echo $row2['profile_img']; ?>" type="button" class="btn btn-primary btn-sm" download><i class="fa fa-download"></i> Download</a>
                                    </div>
                                  </div>
                                </div>
                              </div>

                              <!-- VIEW MODAL -->
                              <div class="modal fade" id="details<?php echo $row2['customer_ID']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                  <div class="modal-content">
                                    <div class="modal-header">
                                      Customer's details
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
                                                <img src="../uploads/customer-images/<?php echo $row2['profile_img']; ?>" alt="Admin" class="rounded-circle" width="150" height="150" style="box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;">
                                                <div class="mt-3">
                                                  <h4><?= ucwords($row2['firstname'].' '.$row2['middlename'].' '.$row2['lastname'].' '.$row2['suffix']) ?></h4>
                                                  <p class="text-secondary mb-1">
                                                    <span class="badge badge-warning">Customer</span>
                                                  </p>
                                                </div>
                                              </div>
                                              <hr>
                                              <!-- <p style="font-size: 15px;"><b>Birthday:</b> <?= $row2['birthdate'] ?></p> -->
                                              <p style="font-size: 15px;"><b>Address:</b> <?= ucwords($row2['unit_street_num'].' '.$row2['barangay'].' '.$row2['city_municipality'].' '.$row2['province']) ?></p>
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
                                                  <?= ucwords($row2['gender'] ?? 'N/A') ?>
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

    $('#SaveForm').submit(function(e) {
        e.preventDefault();
        showSweetAlert("Please wait", "An email message will be sent to the newly registered recipient", "info"); //FORMAT: TITLE, TEXT, ICON
        var formData = new FormData($(this)[0]);
        formData.append('action', 'AddCustomerForm');
        $.ajax({
            type: 'POST',
            url: '../includes/processes.php',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                if (response.success) {
                  showSweetAlert("Added successfully", response.message, "success", "customer.php"); //FORMAT: TITLE, TEXT, ICON, URL
                } else {
                  showSweetAlert("Error", response.message, "error"); //FORMAT: TITLE, TEXT, ICON, URL
                }
            }, error: function(xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    });

    // Populate update modal with candidate data
    $('.edit-customer').on('click', function() {
        const userID = $(this).data('customer-id');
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
        formData.append('action', 'UpdateCustomerForm');
        $.ajax({
            type: 'POST',
            url: '../includes/processes.php',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                if (response.success) {
                  showSweetAlert("Updated successfully", response.message, "success", "customer.php"); //FORMAT: TITLE, TEXT, ICON, URL
                } else {
                  showSweetAlert("Error", response.message, "error"); //FORMAT: TITLE, TEXT, ICON, URL
                }
            }, error: function(xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    });

    $('#datatable').on('click', '.delete-customer', function() {
        var customer_ID = $(this).data('customer-id');
        $('#delete_customer_ID').val(customer_ID);
        $('#DeleteModal').modal('show');
    });

    $('#DeleteForm').submit(function(e) {
        e.preventDefault();
        var formData = new FormData($(this)[0]);
        formData.append('action', 'DeleteCustomer');
        $.ajax({
            type: 'POST',
            url: '../includes/processes.php',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                if (response.success) {
                    showSweetAlert("Deleted successfully", response.message, "success", "customer.php");
                } else {
                    showSweetAlert("Error", response.message, "error");
                }
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);
                showSweetAlert("Error", "An error occurred while deleting", "error");
            }
        });
    });

  });

</script>
