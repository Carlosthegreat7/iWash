<?php require_once 'sidebar.php'; ?>
<title><?= $system_info['system_name'] ?> | Vehicle sizes records</title>

<!-- page content -->
<div class="right_col" role="main">
  <div class="">
    <div class="page-title">
      <div class="title_left">
        <h3>Vehicle sizes records</h3>
      </div>
    </div>

    <div class="clearfix"></div>

    <div class="row">
      <div class="col-md-12 col-sm-12 ">
        <div class="x_panel">
          <div class="x_title">
            <h2>Manage Vehicle sizes records</h2>
            <div class="clearfix"></div>
          </div>
          <div class="x_content">
            <!-- ADD MODAL -->
            <div class="modal fade" id="AddNew" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
              <div class="modal-dialog">
                <form id="SaveForm" autocomplete="off">
                  <div class="modal-content">
                    <div class="modal-header bg-light">
                      <h5 class="modal-title">New Vehicle Size</h5>
                      <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true"><i class="fa-solid fa-circle-xmark"></i></span>
                      </button>
                    </div>
                    <div class="modal-body">
                      <div class="form-row">
                        <div class="form-group col-md-12">
                          <label for="vehicle_size_name">Vehicle Size Name</label>
                          <input type="text" class="form-control" name="vehicle_size_name" id="vehicle_size_name" placeholder="Enter vehicle size name" required>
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
                      <h5 class="modal-title">Update Vehicle Size</h5>
                      <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true"><i class="fa-solid fa-circle-xmark"></i></span>
                      </button>
                    </div>
                    <div class="modal-body">
                      <input type="hidden" name="vehicle_size_ID" id="edit_vehicle_size_ID" required>
                      <div class="form-row">
                        <div class="form-group col-md-12">
                          <label for="edit_vehicle_size_name">Vehicle Size Name</label>
                          <input type="text" class="form-control" name="vehicle_size_name" id="edit_vehicle_size_name" placeholder="Enter vehicle size name" required>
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
              <button data-toggle="modal" data-target="#AddNew" class="btn btn-sm btn-primary mb-3 ml-3"><i class="fa fa-plus"></i> Add New</button>
              <table id="datatable" class="table table-striped table-bordered table-hover" style="width:100%">
                <thead>
                  <tr>
                    <th>VEHICLE SIZE</th>
                    <th>DATE CREATED</th>
                    <th>ACTIONS</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $records = $db->getVehicleSizeRecords();
                  while ($row = $records->fetch_assoc()) {
                  ?>
                  <tr>
                    <td><?= ucwords($row['size_name']) ?></td>
                    <td><?= date("F d, Y", strtotime($row['created_at'])) ?></td>
                    <td>
                      <button type="button" class="btn btn-success btn-sm edit-size" 
                        data-size-id="<?= $row['size_ID']; ?>" 
                        data-size-name="<?= $row['size_name']; ?>">
                        <i class="fa fa-edit"></i> Edit
                      </button>
                      <button type="button" class="btn btn-danger btn-sm delete-size" data-size-id="<?= $row['size_ID']; ?>">
                        <i class="fa fa-trash"></i> Delete
                      </button>
                    </td>
                  </tr>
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
    // Handle Save Form Submission
    $('#SaveForm').submit(function(e) {
        e.preventDefault();
        var formData = new FormData($(this)[0]);
        formData.append('action', 'SaveVehicleSize');
        $.ajax({
            type: 'POST',
            url: '../includes/processes.php',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                if (response.success) {
                    showSweetAlert("Added successfully", response.message, "success", "vehicle_sizes.php");
                } else {
                    showSweetAlert("Error", response.message, "error");
                }
            }
        });
    });

    // Handle Edit Button Click
    $('#datatable').on('click', '.edit-size', function() {
        $('#edit_vehicle_size_ID').val($(this).data('size-id'));
        $('#edit_vehicle_size_name').val($(this).data('size-name'));
        $('#UpdateModal').modal('show');
    });

    // Handle Update Form Submission
    $('#UpdateForm').submit(function(e) {
        e.preventDefault();
        var formData = new FormData($(this)[0]);
        formData.append('action', 'UpdateVehicleSize');
        $.ajax({
            type: 'POST',
            url: '../includes/processes.php',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                if (response.success) {
                    showSweetAlert("Updated successfully", response.message, "success", "vehicle_sizes.php");
                } else {
                    showSweetAlert("Error", response.message, "error");
                }
            }
        });
    });

    // Handle Delete
    $('#datatable').on('click', '.delete-size', function() {
        var size_ID = $(this).data('size-id');
        confirmDeletion("vehiclesizes", "size_ID", size_ID, "vehicle_sizes.php");
    });
});
</script>
