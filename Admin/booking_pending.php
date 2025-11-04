<?php require_once 'sidebar.php'; ?>
<title><?= $system_info['system_name'] ?> | Pending Booking records</title>

<!-- page content -->
<div class="right_col" role="main">
  <div class="">
    <div class="page-title">
      <div class="title_left">
        <h3>Pending Booking records</h3>
      </div>
    </div>

    <div class="clearfix"></div>

    <div class="row">
      <div class="col-md-12 col-sm-12">
        <div class="x_panel">
          <div class="x_title">
            <h2>Manage Bookings</h2>
            <div class="clearfix"></div>
          </div>
          <div class="x_content">
            <div class="card-box bg-white table-responsive pb-2">
              <table id="datatable" class="table table-striped table-bordered table-hover" style="width:100%">
                <thead>
                  <tr>
                    <th>CUSTOMER</th>
                    <th>MODEL</th>
                    <th>BRAND</th>
                    <th>PLATE NUMBER</th>
                    <th>BOOKING DATETIME</th>
                    <th>SERVICE</th>
                    <th>SIZE</th>
                    <th>PRICE</th>
                    <th class="d-none">STATUS</th>
                    <th>CREATED AT</th>
                    <th>ACTIONS</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $bookings = $db->getBookingsWithDetails("Pending");
                  
                  while ($row = $bookings->fetch_assoc()) {
                    ?>
                    <tr>
                      <td><?= ucwords($row['firstname'].' '.$row['middlename'].' '.$row['lastname'].' '.$row['suffix']) ?></td>
                      <td><?= ucwords($row['model']) ?></td>
                      <td><?= ucwords($row['brand']) ?></td>
                      <td><?= strtoupper($row['plate_number']) ?></td>
                      <td><?= date("F d, Y", strtotime($row['booking_date'])).' '.date("h:i A", strtotime($row['booking_time'])) ?></td>
                      <td><?= ucwords($row['reference_name'] ?? 'Unknown') ?></td>
                      <td><?= ucwords($row['size_name'] ?? 'Unknown') ?></td>
                      <td>₱<?= htmlspecialchars(number_format($row['total_price'], 2)) ?></td>
                      <td class="d-none">
                          <?php
                              if ($row['status'] === 'Pending') {
                                  echo '<span class="badge badge-warning">Pending</span>';
                              } elseif ($row['status'] === 'Confirmed') {
                                  echo '<span class="badge badge-success">Confirmed</span>';
                              } elseif ($row['status'] === 'Completed') {
                                  echo '<span class="badge badge-primary">Completed</span>';
                              } elseif ($row['status'] === 'Rejected') {
                                  echo '<span class="badge badge-danger">Rejected</span>';
                              } elseif ($row['status'] === 'Cancelled') {
                                  echo '<span class="badge badge-dark">Cancelled</span>';
                              } else {
                                  echo '<span class="badge badge-secondary">Unknown status</span>';
                              }
                          ?>
                      </td>
                      <td><?= date("F d, Y", strtotime($row['b_created_at'])) ?></td>
                      <td class="text-center">
                        <button type="button" class="btn btn-info btn-sm view-more" style="width: 100px; margin: 2px auto;"
                          data-booking-id="<?= $row['booking_ID']; ?>"
                          data-vehicle-images='<?= htmlspecialchars(json_encode(explode(',', $row['vehicle_images']))) ?>'
                          data-proof-of-payment="<?= htmlspecialchars($row['proof_of_payment']); ?>"
                          data-booking-added="<?= htmlspecialchars($row['created_at']); ?>">
                          <i class="fa fa-eye"></i> More
                        </button>
                        <button type="button" class="btn btn-warning btn-sm view-remarks" style="width: 100px; margin: 2px auto;"
                          data-booking-id="<?= $row['booking_ID']; ?>"
                          data-remarks="<?= htmlspecialchars($row['remarks'] ?? ''); ?>"
                          data-admin-remarks="<?= htmlspecialchars($row['admin_remarks'] ?? ''); ?>">
                          <i class="fa fa-comment"></i> Remarks
                        </button>
                        <button type="button" class="btn btn-success btn-sm confirm-booking" style="width: 100px; margin: 2px auto;"
                          data-booking-id="<?= $row['booking_ID']; ?>">
                          <i class="fa fa-check"></i> Confirm
                        </button>
                      </td>
                    </tr>
                    <?php
                  }
                  ?>
                </tbody>
              </table>
            </div>

            <div class="modal fade" id="CancelModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <form id="CancelForm" autocomplete="off">
                        <div class="modal-content">
                            <div class="modal-header bg-light">
                                <h5 class="modal-title" id="exampleModalLabel">Cancel booking</h5>
                                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true"><i class="fa-solid fa-circle-xmark"></i></span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <input type="hidden" class="form-control" name="booking_ID" id="edit_booking_ID" required>
                                <p>Are you sure you want to cancel this reservation?</p>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal"><i class="fa fa-times"></i> Cancel</button>
                                <button type="submit" class="btn btn-primary btn-sm"><i class="fa fa-save"></i> Confirm</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="modal fade" id="ConfirmModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <form id="ConfirmForm" autocomplete="off">
                        <div class="modal-content">
                            <div class="modal-header bg-light">
                                <h5 class="modal-title" id="exampleModalLabel">Confirm booking</h5>
                                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true"><i class="fa-solid fa-circle-xmark"></i></span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <input type="hidden" class="form-control" name="booking_ID" id="confirm_booking_ID" required>
                                <div class="form-group">
                                  <label for="status">Status</label>
                                  <select class="form-control" name="status" id="status" required>
                                    <option value="" selected disabled>Select status</option>
                                    <option value="Confirmed">Confirm</option>
                                    <option value="Rejected">Reject</option>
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

            <div class="modal fade" id="ViewMoreModal" tabindex="-1" aria-labelledby="ViewMoreModalLabel" aria-hidden="true">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header bg-light">
                    <h5 class="modal-title" id="ViewMoreModalLabel">Booking Details</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true"><i class="fa-solid fa-circle-xmark"></i></span>
                    </button>
                  </div>
                  <div class="modal-body">
                    <h6><strong>Booking Created On:</strong> <span id="view_booking_added"></span></h6>
                    <hr>
                    <h6><strong>Vehicle Images:</strong></h6>
                    <div id="vehicle-images" class="row mb-3"></div>
                    <hr>
                    <h6><strong>Proof of Payment:</strong></h6>
                    <div id="proof-of-payment" class="d-flex justify-content-center align-items-center d-block m-auto" style="max-width: 400px;" ></div>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal"><i class="fa fa-times"></i> Close</button>
                  </div>
                </div>
              </div>
            </div>

            <div class="modal fade" id="RemarksModal" tabindex="-1" aria-labelledby="RemarksModalLabel" aria-hidden="true">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header bg-light">
                    <h5 class="modal-title" id="RemarksModalLabel">Booking Remarks</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true"><i class="fa-solid fa-circle-xmark"></i></span>
                    </button>
                  </div>
                  <div class="modal-body">
                    <form id="RemarksForm">
                      <input type="hidden" name="booking_ID" id="remarks_booking_ID">
                      <div class="form-group">
                        <label for="customer_remarks">
                          <i class="fa fa-user"></i> Customer Remarks
                        </label>
                        <textarea class="form-control mb-3" id="customer_remarks" 
                          style="height: 200px; resize: none; background-color: rgb(220, 220, 220);" readonly></textarea>
                      </div>
                      <div class="form-group">
                        <label for="admin_remarks">
                          <i class="fa fa-user-shield"></i> Admin Remarks
                        </label>
                        <textarea class="form-control" id="admin_remarks" name="admin_remarks" 
                          style="height: 200px; resize: none; background-color: rgb(220, 220, 220);"></textarea>
                      </div>
                    </form>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-primary btn-sm" id="saveRemarks">
                      <i class="fa fa-save"></i> Save Remarks
                    </button>
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
                      <i class="fa fa-times"></i> Close
                    </button>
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

<?php require_once '../includes/footer.php'; ?>

<script>
  $(document).ready(function() {


    $('#datatable').on('click', '.confirm-booking', function() {
      var booking_ID = $(this).data('booking-id');

      $('#confirm_booking_ID').val(booking_ID);

      $('#ConfirmModal').modal('show');
    });

    
    $('#ConfirmForm').submit(function(e) {
      e.preventDefault();
      showSweetAlert("Please wait", "An email message will be sent to the registered customer", "info"); //FORMAT: TITLE, TEXT, ICON
      var formData = new FormData($(this)[0]);
      formData.append('action', 'ConfirmBooking'); 
      $.ajax({
        type: 'POST',
        url: '../includes/processes.php',
        data: formData,
        contentType: false,
        processData: false,
        success: function(response) {
          if (response.success) {
            showSweetAlert("Updated successfully", response.message, "success", "booking_pending.php");
          } else {
            showSweetAlert("Error", response.message, "error");
          }
        },
        error: function(xhr, status, error) {
          console.error(xhr.responseText);
        }
      });
    });


    $('#datatable').on('click', '.cancel-booking', function() {
      var booking_ID = $(this).data('booking-id');

      $('#edit_booking_ID').val(booking_ID);

      $('#CancelModal').modal('show');
    });


    $('#CancelForm').submit(function(e) {
      e.preventDefault();
      var formData = new FormData($(this)[0]);
      formData.append('action', 'CancelBooking'); 
      $.ajax({
        type: 'POST',
        url: '../includes/processes.php',
        data: formData,
        contentType: false,
        processData: false,
        success: function(response) {
          if (response.success) {
            showSweetAlert("Updated successfully", response.message, "success", "booking_pending.php");
          } else {
            showSweetAlert("Error", response.message, "error");
          }
        },
        error: function(xhr, status, error) {
          console.error(xhr.responseText);
        }
      });
    });


    $('#datatable').on('click', '.view-more', function () {
      let vehicleImages = $(this).data('vehicle-images');
      let proofOfPayment = $(this).data('proof-of-payment');
      let bookingAdded = $(this).data('booking-added');

      if (typeof vehicleImages === 'string') {
        try {
          vehicleImages = JSON.parse(vehicleImages);
        } catch (error) {
          console.error("Invalid JSON in data-vehicle-images:", vehicleImages);
          vehicleImages = []; 
        }
      }

      let imagesHtml = '';
      if (Array.isArray(vehicleImages) && vehicleImages.length > 0) {
        vehicleImages.forEach(function (image) {
          imagesHtml += `
            <div class="image-container" style="height: 400px; max-width: 600px; margin: 0 auto; overflow: hidden;">
              <img src="../uploads/vehicles/${image}" class="img-fluid" alt="Vehicle Image" 
                style="width: 100%; height: 100%; object-fit: contain;">
            </div>`;
        });
      } else {
        imagesHtml = '<p>No vehicle images uploaded.</p>';
      }
      $('#vehicle-images').html(imagesHtml);

      let proofHtml = proofOfPayment
        ? `<div class="image-container" style="height: 400px; max-width: 600px; margin: 0 auto; overflow: hidden;">
             <img src="../uploads/payment-receipts/${proofOfPayment}" class="img-fluid" alt="Proof of Payment"
               style="width: 100%; height: 100%; object-fit: contain;">
           </div>`
        : '<p>No proof of payment uploaded.</p>';
      $('#proof-of-payment').html(proofHtml);

      $('#view_booking_added').text(new Date(bookingAdded).toLocaleString());
      $('#ViewMoreModal').modal('show');
    });

    $('#datatable').on('click', '.view-remarks', function() {
      let customerRemarks = $(this).data('remarks');
      let adminRemarks = $(this).data('admin-remarks');
      let bookingId = $(this).data('booking-id');
      
      $('#remarks_booking_ID').val(bookingId);
      $('#customer_remarks').val(customerRemarks || 'No remarks from customer.');
      $('#admin_remarks').val(adminRemarks || 'Add Remarks');
      
      $('#RemarksModal').modal('show');
    });

    $('#saveRemarks').click(function(e) {
      e.preventDefault();
      let formData = new FormData($('#RemarksForm')[0]);
      formData.append('action', 'UpdateAdminRemarks');
      
      $.ajax({
        type: 'POST',
        url: '../includes/processes.php',
        data: formData,
        contentType: false,
        processData: false,
        dataType: 'json',
        success: function(response) {
          if (response.success) {
            showSweetAlert("Success", "Admin remarks have been updated", "success", "booking_pending.php");
          } else {
            showSweetAlert("Error", response.message || "Failed to update remarks", "error");
          }
        },
        error: function(xhr, status, error) {
          console.error('Error details:', {
            status: status,
            error: error,
            response: xhr.responseText
          });
          showSweetAlert("Error", "An error occurred while updating remarks", "error");
        }
      });
    });

  });
</script>
