<?php require_once 'sidebar.php'; ?>
<title><?= $system_info['system_name'] ?> | Professional Dashboard</title>

<!-- page content -->
<div class="right_col" role="main">
  <div class="">
    <div class="page-title">
      <div class="title_left">
        <h3>Professional Dashboard</h3>
      </div>
    </div>

    <div class="clearfix"></div>

    <div class="row">
      <div class="col-md-12">
        <div class="">
          <div class="x_content">
            <div class="row">

              <div class="animated flipInY col-lg-3 col-md-3 col-sm-6">
                <div class="tile-stats p-3">
                  <div class="icon"><i class="fa fa-shield"></i></div>
                  <div class="count" id="admin_count"></div>
                  <h3>Administrators</h3>
                  <br>
                </div>
              </div>

              <div class="animated flipInY col-lg-3 col-md-3 col-sm-6">
                <div class="tile-stats p-3">
                  <div class="icon"><i class="fa fa-cogs"></i></div>
                  <div class="count" id="staff_count"></div>
                  <h3>Staff</h3>
                  <br>
                </div>
              </div>

              <div class="animated flipInY col-lg-3 col-md-3 col-sm-6">
                <div class="tile-stats p-3">
                  <div class="icon"><i class="fa fa-cogs"></i></div>
                  <div class="count" id="owner_count"></div>
                  <h3>Owner</h3>
                  <br>
                </div>
              </div>

              <div class="animated flipInY col-lg-3 col-md-3 col-sm-6">
                <div class="tile-stats p-3">
                  <div class="icon"><i class="fa fa-graduation-cap"></i></div>
                  <div class="count" id="student_count"></div>
                  <h3>Customer</h3>
                  <br>
                </div>
              </div>

              <div class="animated flipInY col-lg-3 col-md-3 col-sm-6">
                <div class="tile-stats p-3">
                  <div class="icon"><i class="fa fa-users"></i></div>
                  <div class="count" id="total_users"></div>
                  <h3>Total Users</h3>
                  <br>
                </div>
              </div>
              
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="animated flipInY col-lg-4 col-md-4 col-sm-6">
          <div class="tile-stats p-3">
              <div class="icon"><i class="fa fa-calendar"></i></div>
              <div class="count" id="daily_income">PHP 0.00</div>
              <h3>Daily Income</h3>
              <br>
          </div>
      </div>

      <div class="animated flipInY col-lg-4 col-md-4 col-sm-6">
          <div class="tile-stats p-3">
              <div class="icon"><i class="fa fa-calendar-o"></i></div>
              <div class="count" id="monthly_income">PHP 0.00</div>
              <h3>Monthly Income</h3>
              <br>
          </div>
      </div>

      <div class="animated flipInY col-lg-4 col-md-4 col-sm-6">
          <div class="tile-stats p-3">
              <div class="icon"><i class="fa fa-money"></i></div>
              <div class="count" id="total_income">PHP 0.00</div>
              <h3>Total Income</h3>
              <br>
          </div>
      </div>
  </div>


    <div class="row">
        <div class="col-md-4">
            <div class="x_panel">
                <div class="x_title">
                    <h2>System Users Gender Distribution</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <canvas id="genderChart"></canvas>
                </div>
            </div>
        </div>
      

        <div class="col-md-8">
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
                <h6><strong>Customer:</strong> <span id="modalCustomerName"></span></h6>
                <h6><strong>Service/Promo:</strong> <span id="modalServicePromo"></span></h6>
                <h6><strong>Status:</strong> <span id="modalBookingStatus"></span></h6>
                <h6><strong>Duration:</strong> <span id="modalBookingDuration"></span></h6> <!-- New Duration Field -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fa fa-times"></i> Close</button>
            </div>
        </div>
    </div>
</div>




  </div>
</div>
<!-- /page content -->

<?php require_once '../includes/footer.php'; ?>

<script>
    $(function () {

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
                                // title: formattedTime + '\n' + customerName + ' \n ' + booking.booking_name +  ' - ' +duration,
                                title: formattedTime + '\n' + customerName + ' \n ' + booking.booking_name,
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
                element.find('.fc-title').css('font-size', '1.5em');

                element.find('.fc-title').html(function(index, html) {
                    return html.replace(event.customer_name, '<span class="large-name">' + event.customer_name + '</span>');
                });
            },
            eventClick: function (event) {
                console.log(event); 

                var titleParts = event.title.split('\n');
                var customerName = titleParts[1] || 'N/A';
                var servicePromo = titleParts[2] || 'N/A'; 
                var bookingTime = titleParts[0]; 
                var status = event.description; 

                var duration = event.duration || 'N/A'; 

                document.getElementById('modalBookingTime').innerText = bookingTime;
                document.getElementById('modalCustomerName').innerText = customerName;
                document.getElementById('modalServicePromo').innerText = servicePromo;
                document.getElementById('modalBookingStatus').innerText = status;
                document.getElementById('modalBookingDuration').innerText = duration; 

                $('#bookingModal').modal('show');
            }
        });



        function renderCharts() {

          $.ajax({
              url: '../includes/analytics.php?action=get_income',
              method: 'GET',
              dataType: 'json',
              success: function (data) {
                  console.log("Income Data:", data);
                  $('#daily_income').text(`PHP ${data.DailyIncome.toFixed(2)}`);
                  $('#monthly_income').text(`PHP ${data.MonthlyIncome.toFixed(2)}`);
                  $('#total_income').text(`PHP ${data.TotalIncome.toFixed(2)}`);
              },
              error: function (error) {
                  console.error("Error fetching income data:", error);
              }
          });


          $.ajax({
              url: '../includes/analytics.php?action=get_gender_distribution',
              method: 'GET',
              dataType: 'json',
              success: function (data) {
                  console.log('Gender Distribution Response:', data);

                  if (!data || !data.Male || !data.Female) {
                      console.error('Invalid data received:', data);
                      return;
                  }

                  var genderLabels = ['Male', 'Female'];
                  var genderCounts = [data.Male || 0, data.Female || 0];

                  console.log('Gender Labels:', genderLabels);
                  console.log('Gender Counts:', genderCounts);

                  var canvas = document.getElementById('genderChart');
                  if (!canvas) {
                      console.error('Canvas element with id "genderChart" not found!');
                      return;
                  }

                  var ctx = canvas.getContext('2d');

                  if (window.genderChart && typeof window.genderChart.destroy === 'function') {
                      window.genderChart.destroy();
                  }

                  window.genderChart = new Chart(ctx, {
                      type: 'doughnut',
                      data: {
                          labels: genderLabels,
                          datasets: [{
                              label: 'Gender Distribution',
                              data: genderCounts,
                              backgroundColor: ['#36A2EB', '#FF6384']
                          }]
                      },
                      options: {
                          responsive: true,
                          plugins: {
                              legend: {
                                  display: true,
                                  position: 'top'
                              }
                          }
                      }
                  });
              },
              error: function (error) {
                  console.error("AJAX Error:", error);
              }
          });

          $.ajax({
              url: '../includes/analytics.php?action=get_all_users',
              method: 'GET',
              dataType: 'json',
              success: function (data) {
                  console.log("User Counts Data:", data); 
                  $('#admin_count').text(data.Administrators || 0);
                  $('#staff_count').text(data.Staff || 0);
                  $('#owner_count').text(data.Owner || 0);
                  $('#student_count').text(data.Customer || 0);

                  $('#total_users').text((data.Administrators || 0) + (data.Staff || 0) + (data.Owner || 0) + (data.Customer || 0));
              },
              error: function (error) {
                  console.error("Error fetching user counts data:", error);
              }
          });

          
        }
        renderCharts();
    });
</script>
