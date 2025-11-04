<?php require_once 'sidebar.php'; ?>
<title><?= $system_info['system_name'] ?> | Promotion records</title>

<!-- Page Content -->
<div class="right_col" role="main">
  <div class="">
    <div class="page-title">
      <div class="title_left">
        <h3>Promotion records</h3>
      </div>
    </div>
    
    <div class="clearfix"></div>

    <div class="row">
      <div class="col-md-12 col-sm-12">
        <div class="x_panel">
          <div class="x_title">
            <h2>Manage Promotion records</h2>
            <div class="clearfix"></div>
          </div>
          <div class="x_content">
            <!-- Add Promo Modal -->
            <div class="modal fade" id="AddNew" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
              <div class="modal-dialog">
                <form id="SaveForm" autocomplete="off">
                  <div class="modal-content">
                    <div class="modal-header bg-light">
                      <h5 class="modal-title" id="exampleModalLabel">New Promotion</h5>
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true"><i class="fa-solid fa-circle-xmark"></i></span>
                      </button>
                    </div>
                    <div class="modal-body">
                      <div class="form-row">
                        <div class="form-group col-md-12">
                          <label for="promo_name">Promotion Name</label>
                          <input type="text" class="form-control" name="promo_name" id="promo_name" placeholder="Enter promo name" required>
                        </div>
                        <div class="form-group col-md-12">
                          <label for="promo_desc">Promotion Description</label>
                          <textarea class="form-control" name="promo_desc" id="promo_desc" placeholder="Enter promo description" rows="5" required></textarea>
                        </div>
                        <div class="form-group col-md-12">
                            <label for="promo_duration">Estimated duration</label>
                            <input type="text" class="form-control" name="promo_duration" id="promo_duration" placeholder="e.g 30 mins - 1hr" required>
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

            <!-- Update Promo Modal -->
            <div class="modal fade" id="UpdateModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
              <div class="modal-dialog">
                <form id="UpdateForm" autocomplete="off">
                  <div class="modal-content">
                    <div class="modal-header bg-light">
                      <h5 class="modal-title" id="exampleModalLabel">Update Promotion</h5>
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true"><i class="fa-solid fa-circle-xmark"></i></span>
                      </button>
                    </div>
                    <div class="modal-body">
                      <input type="hidden" class="form-control" name="promo_ID" id="edit_promo_ID" required>
                      <div class="form-row">
                        <div class="form-group col-md-12">
                          <label for="edit_promo_name">Promotion Name</label>
                          <input type="text" class="form-control" name="promo_name" id="edit_promo_name" placeholder="Enter promo name" required>
                        </div>
                        <div class="form-group col-md-12">
                          <label for="edit_promo_desc">Promotion Description</label>
                          <textarea class="form-control" name="promo_desc" id="edit_promo_desc" placeholder="Enter promo description" rows="5" required></textarea>
                        </div>
                        <div class="form-group col-md-12">
                            <label for="edit_promo_duration">Estimated duration</label>
                            <input type="text" class="form-control" name="promo_duration" id="edit_promo_duration" placeholder="e.g 30 mins - 1hr" required>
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

            <!-- Promo Table -->
            <div class="card-box bg-white table-responsive pb-2">
              <button data-toggle="modal" data-target="#AddNew" class="btn btn-sm btn-primary mb-3 ml-3"><i class="fa fa-plus"></i> Add New</button>
              <table id="datatable" class="table table-striped table-bordered table-hover" style="width:100%">
                <thead>
                  <tr>
                    <th>PROMOTION NAME</th>
                    <th>DESCRIPTION</th>
                    <th>EST. DURATION</th>
                    <th>STATUS</th>
                    <th>DATE CREATED</th>
                    <th>ACTIONS</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $promos = $db->getPromoRecords();
                  while ($row = $promos->fetch_assoc()) {
                  ?>
                  <tr>
                    <td><?= ucwords($row['promo_name']) ?></td>
                    <td><?= ucwords($row['promo_desc']) ?></td>
                    <td><?= ucwords($row['promo_duration']) ?></td>
                    <td>
                      <?php
                          if ($row['promo_status'] === 'Available') {
                              echo '<span class="badge badge-info">Available</span>';
                          } elseif ($row['promo_status'] === 'Unavailable') {
                              echo '<span class="badge badge-danger">Unavailable</span>';
                          } else {
                              echo '<span class="badge badge-secondary">Unknown status</span>';
                          }
                      ?>
                    </td>
                    <td><?= date("F d, Y", strtotime($row['created_at'])) ?></td>
                    <td>
                      <button type="button" class="btn btn-success btn-sm edit-promo"
                              data-promo-id="<?= $row['promo_ID']; ?>"
                              data-promo-name="<?= $row['promo_name']; ?>"
                              data-promo-desc="<?= $row['promo_desc']; ?>"
                              data-duration="<?= $row['promo_duration']; ?>">
                        <i class="fa fa-edit"></i> Edit
                      </button>

                      <button type="button" class="btn btn-warning btn-sm edit-status" 
                          data-promo-id="<?= $row['promo_ID']; ?>" 
                          data-status="<?= $row['promo_status']; ?>">
                          <i class="fa fa-hourglass"></i> Status
                      </button>

                      <button type="button" class="btn btn-danger btn-sm delete-promo" data-promo-id="<?= $row['promo_ID']; ?>">
                        <i class="fa fa-trash"></i> Delete
                      </button>
                    </td>
                  </tr>
                  <?php } ?>
                </tbody>
              </table>

              <div class="modal fade" id="ConfirmModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                      <div class="modal-dialog">
                          <form id="UpdateStatusPromo" autocomplete="off">
                              <div class="modal-content">
                                  <div class="modal-header bg-light">
                                      <h5 class="modal-title" id="exampleModalLabel">Update Promotion Status</h5>
                                      <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                          <span aria-hidden="true"><i class="fa-solid fa-circle-xmark"></i></span>
                                      </button>
                                  </div>
                                  <div class="modal-body">
                                      <input type="hidden" class="form-control" name="promo_ID" id="status_promo_ID" required>
                                      <div class="form-group">
                                        <label for="promo_status">Status</label>
                                        <select class="form-control" name="promo_status" id="promo_status" required>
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
<!-- /Page Content -->

<?php require_once '../includes/footer.php'; ?>
<script>
$(document).ready(function() {

  $('#datatable').on('click', '.edit-status', function() {
      var promo_ID = $(this).data('promo-id');
      var status = $(this).data('status');

      $('#status_promo_ID').val(promo_ID);
      $('#promo_status').val(status);

      $('#ConfirmModal').modal('show');
    });

    
    $('#UpdateStatusPromo').submit(function(e) {
      e.preventDefault();
      var formData = new FormData($(this)[0]);
      formData.append('action', 'UpdateStatusPromo'); 
      $.ajax({
        type: 'POST',
        url: '../includes/processes.php',
        data: formData,
        contentType: false,
        processData: false,
        success: function(response) {
          if (response.success) {
            showSweetAlert("Updated successfully", response.message, "success", "promo.php");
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
    formData.append('action', 'SavePromo');
    $.ajax({
      type: 'POST',
      url: '../includes/processes.php',
      data: formData,
      contentType: false,
      processData: false,
      success: function(response) {
        if (response.success) {
          showSweetAlert("Added successfully", response.message, "success", "promo.php");
        } else {
          showSweetAlert("Error", response.message, "error");
        }
      },
      error: function(xhr) {
        console.error(xhr.responseText);
      }
    });
  });

  // Handle Edit Button Click
  $('#datatable').on('click', '.edit-promo', function() {
    var promo_ID = $(this).data('promo-id');
    var promo_name = $(this).data('promo-name');
    var promo_desc = $(this).data('promo-desc');
    var duration = $(this).data('duration');

    $('#edit_promo_ID').val(promo_ID);
    $('#edit_promo_name').val(promo_name);
    $('#edit_promo_desc').val(promo_desc);
    $('#edit_promo_duration').val(duration);

    $('#UpdateModal').modal('show');
  });

  // Handle Update Form Submission
  $('#UpdateForm').submit(function(e) {
    e.preventDefault();
    var formData = new FormData($(this)[0]);
    formData.append('action', 'UpdatePromo');
    $.ajax({
      type: 'POST',
      url: '../includes/processes.php',
      data: formData,
      contentType: false,
      processData: false,
      success: function(response) {
        if (response.success) {
          showSweetAlert("Updated successfully", response.message, "success", "promo.php");
        } else {
          showSweetAlert("Error", response.message, "error");
        }
      },
      error: function(xhr) {
        console.error(xhr.responseText);
      }
    });
  });

  // Handle Delete Promo
  $('#datatable').on('click', '.delete-promo', function() {
    var promo_ID = $(this).data('promo-id');
    confirmDeletion("promo", "promo_ID", promo_ID, "promo.php");
  });
});
</script>
