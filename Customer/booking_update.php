<?php require_once 'sidebar.php'; ?>
<title><?= $system_info['system_name'] ?> | Booking</title>
<div class="right_col" role="main">
  <div class="">
    <div class="page-title">
      <div class="title_left">
        <h3>Booking</h3>
      </div>
    </div>

    <div class="clearfix"></div>
    <div class="x_content bg-white p-3">
      <?php 
      if (isset($_GET['type']) && isset($_GET['id'])) {
        $type = $_GET['type'];
        $reference_ID = intval($_GET['id']); // Service or Promo ID
        $details = null;
        $pricingDetails = null;

        // Fetch Service or Promo Details
        if ($type === "service") {
          $details = $db->getServiceRecords($reference_ID); // Function to fetch service details
          $pricingDetails = $db->getPricingByService($reference_ID);
        } elseif ($type === "promo") {
          $details = $db->getPromoRecords($reference_ID); // Function to fetch promo details
          $pricingDetails = $db->getPricingByPromo($reference_ID);
        }

        if ($details) {
          $details = $details->fetch_assoc(); // Fetch details as an associative array
        }

        if ($pricingDetails && $pricingDetails->num_rows > 0) {
          ?>
          <div class="row">
            <!-- Details Section -->
            <div class="col-md-4">
              <div class="x_panel">
                <div class="x_title">
                  <h2>
                    <?php 
                      if ($type === "service") {
                        echo htmlspecialchars(ucwords($details['service_name']));
                      } elseif ($type === "promo") {
                        echo htmlspecialchars(ucwords($details['promo_name']));
                      }
                    ?>
                  </h2>
                  <div class="clearfix"></div>
                </div>
                <div class="x_content">
                  <h4><strong>Description:</strong> 
                  <?php 
                      if ($type === "service") {
                        echo htmlspecialchars(ucwords($details['service_desc']));
                      } elseif ($type === "promo") {
                        echo htmlspecialchars(ucwords($details['promo_desc']));
                      }
                    ?>
                  </h4>
                  <p><strong>Type:</strong> <?= htmlspecialchars(ucwords($type)) ?></p>
                </div>
              </div>
            </div>

            <!-- Booking Form -->
            <div class="col-md-8">
              <form id="bookingForm" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="type" value="<?= htmlspecialchars($type) ?>">
                <input type="hidden" name="reference_ID" value="<?= htmlspecialchars($reference_ID) ?>">
                
                <div class="row">
                  <!-- Booking Details -->
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="model">Vehicle Model</label>
                      <input type="text" id="model" name="model" class="form-control" placeholder="Enter vehicle model" required>
                    </div>
                    <div class="form-group">
                      <label for="brand">Vehicle Brand</label>
                      <input type="text" id="brand" name="brand" class="form-control" placeholder="Enter vehicle brand" required>
                    </div>
                    <div class="form-group">
                      <label for="plate_number">Plate Number</label>
                      <input type="text" id="plate_number" name="plate_number" class="form-control" placeholder="Enter plate number" required>
                    </div>
                    <div class="form-group">
                      <label for="vehicle_images">Upload Vehicle Images</label>
                      <input type="file" id="vehicle_images" name="vehicle_images[]" class="form-control" multiple>
                    </div>
                    <div class="form-group">
                      <label for="vehicle_size_ID">Vehicle Size</label>
                      <select id="vehicle_size_ID" name="vehicle_size_ID" class="form-control" required>
                        <option value="">Select Size</option>
                        <?php
                          while ($pricing = $pricingDetails->fetch_assoc()) {
                            echo '<option value="' . $pricing['size_ID'] . '">' . htmlspecialchars(ucwords($pricing['size_name'])) . ' - ₱' . htmlspecialchars(number_format($pricing['price'], 2)) . '</option>';
                          }
                        ?>
                      </select>
                    </div>
                  </div>

                  <!-- Booking Date and Payment -->
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="booking_date">Booking Date</label>
                      <input type="date" id="booking_date" name="booking_date" class="form-control" min="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="form-group">
                      <label for="booking_time">Booking Time</label>
                      <input type="time" id="booking_time" name="booking_time" class="form-control" required>
                    </div>
                    <div class="form-group">
                      <label for="proof_of_payment">Proof of Payment</label>
                      <input type="file" id="proof_of_payment" name="proof_of_payment" class="form-control">
                    </div>
                    <div class="form-group">
                      <label for="total_price">Total Price</label>
                      <input type="number" step="0.01" id="total_price" name="total_price" class="form-control" placeholder="Enter total price" required>
                    </div>
                  </div>
                </div>

                <!-- Submit Button -->
                <div class="text-center mt-3">
                  <button type="submit" class="btn btn-success">Submit Booking</button>
                </div>
              </form>
            </div>
          </div>
          <?php
        } else {
          echo '<div class="alert alert-warning">No pricing details available for this selection.</div>';
        }
      } else {
        include '../includes/404.php';
      }
      ?>
    </div>
  </div>
</div>
<!-- /page content -->

<?php require_once '../includes/footer.php'; ?>
<script>

  $(document).ready(function () {

    // Add event listener to form submission for booking
$('#bookingForm').submit(function(e) {
    e.preventDefault();

    // Get form data
    var formData = new FormData($(this)[0]);

    // Add action parameter
    formData.append('action', 'createBooking');

    // Optional: Add vehicle image files to formData if they exist
    var vehicleImages = $('#vehicle_images')[0].files;
    if (vehicleImages.length > 0) {
        for (var i = 0; i < vehicleImages.length; i++) {
            formData.append('vehicle_images[]', vehicleImages[i]);
        }
    }

    // Optional: Add proof of payment file to formData if it exists
    var proofOfPayment = $('#proof_of_payment')[0].files[0];
    if (proofOfPayment) {
        formData.append('proof_of_payment', proofOfPayment);
    }

    $.ajax({
        type: 'POST',
        url: '../includes/processes.php',
        data: formData,
        contentType: false,
        processData: false,
        success: function(response) {
            if (response.success) {
                showSweetAlert("Success", response.message, "success", response.redirect); //FORMAT: TITLE, TEXT, ICON, URL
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