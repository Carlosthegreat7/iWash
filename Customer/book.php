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
            <div class="col-md-6">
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
                  <p><strong>Est. duration:</strong>
                    <?php 
                      if ($type === "service") {
                        echo htmlspecialchars(ucwords($details['services_duration']));
                      } elseif ($type === "promo") {
                        echo htmlspecialchars(ucwords($details['promo_duration']));
                      }
                    ?>
                  </p>
                </div>
              </div>

              <div class="row">
                  <div class="col-md-12">
                      <div class="x_panel">
                          <div class="x_title">
                              <h2>Booking Calendar</h2>
                              <div class="clearfix"></div>
                          </div>
                          <div class="x_content">
                              <div id="calendar_booking"></div>
                          </div>
                      </div>
                  </div>
              </div>
            </div>

            <!-- Booking Form -->
            <div class="col-md-6">
              <form id="bookingForm" method="POST" enctype="multipart/form-data">
                <div class="x_panel">
                  <div class="x_title">
                    <h2>Booking Form</h2>
                    <div class="clearfix"></div>
                  </div>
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
                        <input type="text" id="plate_number" name="plate_number" class="form-control" placeholder="Enter plate number" maxlength="11" required>
                      </div>
                      <div class="form-group">
                        <label for="vehicle_images">Upload Vehicle Image</label>
                        <input type="file" id="vehicle_images" name="vehicle_images" class="form-control" accept="image/*" required>
                        <p class="form-text text-info">Maximum file size: 5MB. Accepted formats: JPG, PNG</p>
                      </div>
                      <div class="form-group">
                        <label for="proof_of_payment">Proof of Payment</label>
                        <input type="file" id="proof_of_payment" name="proof_of_payment" class="form-control" accept="image/*,application/pdf" required>
                        <p class="form-text text-info">Only Gcash receipts (PDF, JPG, PNG) are accepted. Maximum file size: 5MB</p>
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
                        <input type="time" id="booking_time" name="booking_time" class="form-control" required min="08:00" max="20:00" onchange="validateBookingTime()">
                      </div>
                      <div class="form-group">
                        <label for="vehicle_size_ID">Vehicle Size  <a href="#" data-toggle="modal" data-target="#categoryModal" style="color: rgb(40, 167, 69);">(Click for References)</a></label>
                        <select id="vehicle_size_ID" name="vehicle_size_ID" class="form-control" required onchange="updatePrice()">
                          <option value="">Select Size</option>
                          <?php
                            while ($pricing = $pricingDetails->fetch_assoc()) {
                              echo '<option value="' . $pricing['size_ID'] . '" data-price="' . $pricing['price'] . '">' . htmlspecialchars(ucwords($pricing['size_name'])) . '</option>';
                            }
                          ?>
                        </select>
                      </div>
                      <div class="form-group">
                        <label for="total_price">Total Price</label>
                        <input type="number" step="0.01" id="total_price" name="total_price" class="form-control" placeholder="Please select vehicle size" required readonly>
                      </div>
                        <div class="form-group">
                    <label for="Gcash">1 Elite Automotive Gcash Number</label>
                        <input type="number" id="Gcash" name="Gcash" class="form-control" placeholder="09173293742" readonly>
                      </div>
                      <label for="Gcash">Gcash Reference Number</label>
                        <input type="input" id="Gcash" name="Gcash" class="form-control" placeholder="Enter Reference Number" required>
                      </div>
                    </div>
                  </div>
                  <!-- Modal -->
                  <div class="modal fade" id="bookingModal" tabindex="-1" aria-labelledby="ViewMoreModalLabel" aria-hidden="true">
                      <div class="modal-dialog">
                          <div class="modal-content">
                              <div class="modal-header bg-light">
                                  <h5 class="modal-title" id="ViewMoreModalLabel">Booking Details</h5>
                                  <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                      <span aria-hidden="true"><i class="fa-solid fa-circle-xmark"></i></span>
                                  </button>
                              </div>
                              <div class="modal-body">
                                  <h6><strong>Booking Time:</strong> <span id="modalBookingTime"></span></h6>
                                  <h6><strong>Service/Promo:</strong> <span id="modalServicePromo"></span></h6>
                                  <h6><strong>Status:</strong> <span id="modalBookingStatus"></span></h6>
                                  <h6><strong>Duration:</strong> <span id="modalBookingDuration"></span></h6>
                              </div>
                              <div class="modal-footer">
                                  <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fa fa-times"></i> Close</button>
                              </div>
                          </div>
                      </div>
                  </div>

                  <div class="form-group text-center mt-3">
                    <input type="checkbox" id="termsCheckbox" required>
                    <label for="termsCheckbox">I agree to the <a href="#" data-toggle="modal" data-target="#termsModal" style="color: rgb(40, 167, 69);">Terms and Conditions</a></label>
                  </div>

                  <!-- Submit Button -->
                  <div class="text-center mt-3">
                    <hr>
                    <button type="submit" class="btn btn-success">Submit Booking</button>
                  </div>
                </div>
              </form>
            </div>
          </div>


          <!-- Modal for Terms and Conditions -->
          <div class="modal fade" id="termsModal" tabindex="-1" role="dialog" aria-labelledby="termsModalLabel" aria-hidden="true">
              <div class="modal-dialog modal-lg" role="document">
                  <div class="modal-content">
                      <div class="modal-header">
                          <h5 class="modal-title" id="termsModalLabel">Terms and Conditions</h5>
                          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                          </button>
                      </div>
                      <div class="modal-body">
                        <h4>1. Acceptance of Terms</h4>
                         <p>By accessing or using our services, you acknowledge that you have read, understood, and agree to be bound by these Terms and Conditions.</p>

                       <h4>2. Services Provided</h4>
                          <p>We offer premium car care solutions designed to meet your vehicle's needs. All services are subject to availability and may vary based on location.</p>

                      <h4>3. Booking and Payments</h4>
                       <p>All bookings are subject to confirmation. Payments must be made to "GCASH only" in accordance with the pricing details provided at the time of booking.</p>

                      <h4>4. Cancellation and Refund Policy</h4>
                        <p>Cancellations must be made at least 24 hours prior to the scheduled service time. Refunds will be processed as per our cancellation policy.</p>

                       <h4>5. Liability</h4>
                        <p>While we take utmost care in providing our services, we are not liable for any damages caused by circumstances beyond our control.</p>

                      <h4>6. Amendments</h4>
                        <p>We reserve the right to amend these terms and conditions at any time. Changes will be effective immediately upon being posted on our website.</p>
            
                      <h4>7.Time Slot policy </h4>
                        <P> Due to the constraints of our available space, we are only able to accommodate three appointments per time slot, as more would exceed our capacity and compromise the efficiency of our operations.
                      <h4>8. Contact Us</h4>
                         <p>If you have any questions about these Terms and Conditions, please contact us at <a href="mailto:oneeliteautomotive@gmail.com">oneeliteautomotive@gmail.com</a>.</p>
                      </div>
                      <div class="modal-footer">
                          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                      </div>
                  </div>
              </div>
          </div>

          <!-- Add this modal after the terms modal -->
          <div class="modal fade" id="categoryModal" tabindex="-1" role="dialog" aria-labelledby="categoryModalLabel" aria-hidden="true">
              <div class="modal-dialog modal-lg" role="document">
                  <div class="modal-content">
                      <div class="modal-header">
                          <h5 class="modal-title" id="categoryModalLabel">Vehicle Categories</h5>
                          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                          </button>
                      </div>
                      <div class="modal-body">
                          <div class="text-center">
                              <img src="../uploads/category.png" alt="Vehicle Categories" class="img-fluid" 
                                  style="max-width: 100%; height: auto;">
                          </div>
                      </div>
                      <div class="modal-footer">
                          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                      </div>
                  </div>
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

  function validateBookingTime() {
    var timeInput = document.getElementById("booking_time");
    var selectedTime = timeInput.value;

    var minTime = "08:00";
    var maxTime = "20:00";

    if (selectedTime < minTime || selectedTime > maxTime) {
      showSweetAlert("Error", "Please select a time between 8:00 AM and 8:00 PM.", "error");
      timeInput.value = ''; 
    }
  }

  function updatePrice() {
      var select = document.getElementById('vehicle_size_ID');  
      var selectedOption = select.options[select.selectedIndex];

      if (selectedOption.value) {
        var price = selectedOption.getAttribute('data-price'); 

        document.getElementById('total_price').value = parseFloat(price).toFixed(2); 
      } else {
        document.getElementById('total_price').value = '';
      }
    }


  $(document).ready(function () {

    $('#calendar_booking').fullCalendar({
        header: {
            left: 'prev,next today',
            center: 'title',
            right: 'month,agendaWeek,agendaDay'
        },
        events: function (start, end, timezone, callback) {
            $.ajax({
                url: '../includes/analytics.php?action=get_bookings',
                method: 'GET',
                dataType: 'json',
                success: function (data) {
                    console.log(data);
                    var events = data.map(function (booking) {
                        var timeParts = booking.booking_time.split(':');
                        var hour = parseInt(timeParts[0], 10);
                        var minutes = timeParts[1];
                        var meridian = hour >= 12 ? 'PM' : 'AM';
                        hour = hour % 12 || 12;

                        var formattedTime = hour + ':' + minutes + meridian;

                        var customerName = booking.customer_name.replace(/\b\w/g, function (char) {
                            return char.toUpperCase();
                        });

                        var duration = booking.duration || '';  
                        if (booking.booking_type === 'service') {
                            duration = booking.services_duration ? ` (${booking.services_duration})` : '';
                        } else if (booking.booking_type === 'promo') {
                            duration = booking.promo_duration ? ` (${booking.promo_duration})` : '';
                        }

                        return {
                            id: booking.booking_ID,
                            // title: formattedTime + '\n'  ' \n ' + booking.booking_name +  ' - ' +duration,
                            title: formattedTime + '\n'  + booking.booking_name,
                            start: booking.booking_date,
                            color: booking.status === 'Confirmed' ? '#28a745' : (booking.status === 'Pending' ? '#ffc107' : '#dc3545'),
                            description: booking.status,
                            duration: duration
                        };
                    });

                    callback(events);
                },
                error: function (xhr, status, error) {
                    console.error('Error fetching calendar data:', status, error);
                }
            });
        },
        editable: false,
        eventRender: function (event, element) {
            element.find('.fc-title').css('font-size', '1em');

            element.find('.fc-title').html(function(index, html) {
                return html.replace(event.customer_name, '<span class="large-name">' + event.customer_name + '</span>');
            });
        },
        eventClick: function (event) {
            console.log(event); 

            var titleParts = event.title.split('\n');
            var servicePromo = titleParts[1] || 'N/A'; 
            var bookingTime = titleParts[0]; 
            var status = event.description; 
            var duration = event.duration || 'N/A'; 

            document.getElementById('modalBookingTime').innerText = bookingTime;
            document.getElementById('modalServicePromo').innerText = servicePromo;
            document.getElementById('modalBookingStatus').innerText = status;
            document.getElementById('modalBookingDuration').innerText = duration; 

            $('#bookingModal').modal('show');
        }
    });

    $('#bookingForm').submit(function(e) {
        e.preventDefault();

        // File size validation (5MB = 5 * 1024 * 1024 bytes)
        const maxSize = 5 * 1024 * 1024; 
        
        const vehicleImg = $('#vehicle_images')[0].files[0];
        const proofOfPayment = $('#proof_of_payment')[0].files[0];
        
        if (vehicleImg && vehicleImg.size > maxSize) {
            showSweetAlert("Error", "Vehicle image file size must be less than 5MB", "error");
            return;
        }
        
        if (proofOfPayment && proofOfPayment.size > maxSize) {
            showSweetAlert("Error", "Proof of payment file size must be less than 5MB", "error");
            return;
        }

        var formData = new FormData($(this)[0]);
        formData.append('action', 'createBooking');

        if (vehicleImg) {
            formData.append('vehicle_images', vehicleImg);
        }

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