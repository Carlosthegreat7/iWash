<?php require_once 'sidebar.php'; ?>
<title><?= $system_info['system_name'] ?> | Service records</title>

        <!-- page content -->
        <div class="right_col" role="main">
          <div class="">
            <div class="page-title">
              <div class="title_left">
                <h3>Service records</h3>
              </div>
            </div>
            
            <div class="clearfix"></div>

            <div class="row">
              <div class="col-md-12 col-sm-12 ">
                <div class="x_panel">
                  <div class="x_title">
                    <h2>Manage Service records</h2>
                    
                    <div class="clearfix"></div>
                  </div>
                  <div class="x_content">
                    <!-- ADD MODAL -->
                    <div class="modal fade" id="AddNew" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <form id="SaveForm" autocomplete="off">
                                <div class="modal-content">
                                    <div class="modal-header bg-light">
                                        <h5 class="modal-title" id="exampleModalLabel">New Service</h5>
                                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true"><i class="fa-solid fa-circle-xmark"></i></span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-row">
                                            <div class="form-group col-md-12">
                                                <label for="service_name">Service Name</label>
                                                <input type="text" class="form-control" name="service_name" id="service_name" placeholder="Enter service name" required>
                                            </div>
                                            <div class="form-group col-md-12">
                                                <label for="service_desc">Service Description</label>
                                                <textarea type="text" class="form-control" name="service_desc" id="service_desc" placeholder="Enter service description" rows="5" required></textarea>
                                            </div>
                                            <div class="form-group col-md-12">
                                                <label for="services_duration">Estimated duration</label>
                                                <input type="text" class="form-control" name="services_duration" id="services_duration" placeholder="e.g 30 mins - 1hr" required>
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
                        <div class="modal-dialog">
                            <form id="UpdateForm" autocomplete="off">
                                <div class="modal-content">
                                    <div class="modal-header bg-light">
                                        <h5 class="modal-title" id="exampleModalLabel">Update Service</h5>
                                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true"><i class="fa-solid fa-circle-xmark"></i></span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <input type="hidden" class="form-control" name="service_ID" id="edit_service_ID" required>
                                        <div class="form-row">
                                            <div class="form-group col-md-12">
                                                <label for="edit_service_name">Service Name</label>
                                                <input type="text" class="form-control" name="service_name" id="edit_service_name" placeholder="Enter service name" required>
                                            </div>
                                            <div class="form-group col-md-12">
                                                <label for="edit_service_desc">Service Description</label>
                                                <textarea type="text" class="form-control" name="service_desc" id="edit_service_desc" placeholder="Enter service description" rows="5" required></textarea>
                                            </div>
                                            <div class="form-group col-md-12">
                                                <label for="edit_services_duration">Estimated duration</label>
                                                <input type="text" class="form-control" name="services_duration" id="edit_services_duration" placeholder="e.g 30 mins - 1hr" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal"><i class="fa fa-times"></i> Cancel</button>
                                        <button type="submit" class="btn btn-primary btn-sm"><i class="fa fa-save"></i> Submit</button>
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
                                    <th>SERVICE NAME</th>
                                    <th>DESCRIPTION</th>
                                    <th>EST. DURATION</th>
                                    <th>STATUS</th>
                                    <th>DATE CREATED</th>
                                    <th>ACTIONS</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $courses = $db->getServiceRecords();
                                while($row = $courses->fetch_assoc()) {
                                ?>
                                <tr>
                                    <td><?= ucwords($row['service_name']) ?></td>
                                    <td><?= ucwords($row['service_desc']) ?></td>
                                    <td><?= ucwords($row['services_duration']) ?></td>
                                    <td>
                                      <?php
                                          if ($row['service_status'] === 'Available') {
                                              echo '<span class="badge badge-info">Available</span>';
                                          } elseif ($row['service_status'] === 'Unavailable') {
                                              echo '<span class="badge badge-danger">Unavailable</span>';
                                          } else {
                                              echo '<span class="badge badge-secondary">Unknown status</span>';
                                          }
                                      ?>
                                    </td>
                                    <td><?= date("F d, Y", strtotime($row['created_at'])) ?></td>
                                    <td>
                                        <button type="button" class="btn btn-success btn-sm edit-course" 
                                            data-service-id="<?= $row['service_ID']; ?>" 
                                            data-service-name="<?= $row['service_name']; ?>"
                                            data-service-desc="<?= $row['service_desc']; ?>"
                                            data-duration="<?= $row['services_duration']; ?>">
                                            <i class="fa fa-edit"></i> Edit
                                        </button>

                                        <button type="button" class="btn btn-warning btn-sm edit-status" 
                                            data-service-id="<?= $row['service_ID']; ?>" 
                                            data-status="<?= $row['service_status']; ?>">
                                            <i class="fa fa-hourglass"></i> Status
                                        </button>

                                        <button type="button" class="btn btn-danger btn-sm delete-service" data-service-id="<?= $row['service_ID']; ?>">
                                            <i class="fa fa-trash"></i> Delete
                                        </button>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>

                        <div class="modal fade" id="ConfirmModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <form id="UpdateStatusService" autocomplete="off">
                                    <div class="modal-content">
                                        <div class="modal-header bg-light">
                                            <h5 class="modal-title" id="exampleModalLabel">Update Service Status</h5>
                                            <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true"><i class="fa-solid fa-circle-xmark"></i></span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <input type="hidden" class="form-control" name="service_ID" id="status_service_ID" required>
                                            <div class="form-group">
                                              <label for="service_status">Status</label>
                                              <select class="form-control" name="service_status" id="service_status" required>
                                                <option value="" selected disabled>Select status</option>
                                                <option value="Available">Available</option>
                                                <option value="Unavailable">Unavailable</option>
                                              </select>
                                            </div>
                                            <!-- <p>Are you sure you want to confirm this reservation?</p> -->
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal"><i class="fa fa-times"></i> Cancel</button>
                                            <button type="submit" class="btn btn-primary btn-sm"><i class="fa fa-save"></i> Confirm</button>
                                        </div>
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
        <!-- /page content -->

<?php require_once '../includes/footer.php'; ?>
<script>
$(document).ready(function() {

    $('#datatable').on('click', '.edit-status', function() {
      var service_ID = $(this).data('service-id');
      var status = $(this).data('status');

      $('#status_service_ID').val(service_ID);
      $('#service_status').val(status);

      $('#ConfirmModal').modal('show');
    });

    
    $('#UpdateStatusService').submit(function(e) {
      e.preventDefault();
      var formData = new FormData($(this)[0]);
      formData.append('action', 'UpdateStatusService'); 
      $.ajax({
        type: 'POST',
        url: '../includes/processes.php',
        data: formData,
        contentType: false,
        processData: false,
        success: function(response) {
          if (response.success) {
            showSweetAlert("Updated successfully", response.message, "success", "services.php");
          } else {
            showSweetAlert("Error", response.message, "error");
          }
        },
        error: function(xhr, status, error) {
          console.error(xhr.responseText);
        }
      });
    });

    // Handle Save Form Submission
    $('#SaveForm').submit(function(e) {
        e.preventDefault();
        var formData = new FormData($(this)[0]);
        formData.append('action', 'SaveService');
        $.ajax({
            type: 'POST',
            url: '../includes/processes.php',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                if (response.success) {
                    showSweetAlert("Added successfully", response.message, "success", "services.php");
                } else {
                    showSweetAlert("Error", response.message, "error");
                }
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    });

    // Handle the Edit button click
    $('#datatable').on('click', '.edit-course', function() {
        var service_ID = $(this).data('service-id');
        var service_name = $(this).data('service-name');
        var service_desc = $(this).data('service-desc');
        var service_duration = $(this).data('duration');


        $('#edit_service_ID').val(service_ID);
        $('#edit_service_name').val(service_name);
        $('#edit_service_desc').val(service_desc);
        $('#edit_services_duration').val(service_duration);

        $('#UpdateModal').modal('show');
    });

    // Handle the Update form submission
    $('#UpdateForm').submit(function(e) {
        e.preventDefault();
        var formData = new FormData($(this)[0]);
        formData.append('action', 'UpdateService'); // Update action to match processing script
        $.ajax({
            type: 'POST',
            url: '../includes/processes.php',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                if (response.success) {
                    showSweetAlert("Updated successfully", response.message, "success", "services.php");
                } else {
                    showSweetAlert("Error", response.message, "error");
                }
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    });

    // Handle Delete Course
    $('#datatable').on('click', '.delete-service', function() {
        var service_ID = $(this).data('service-id');
        confirmDeletion("services", "service_ID", service_ID, "services.php"); // Modify to use the correct function
    });
});
</script>
