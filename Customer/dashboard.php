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
                  <div class="count" id="confirmed_count"></div>
                  <h3>Confirmed booking</h3>
                  <br>
                </div>
              </div>

              <div class="animated flipInY col-lg-3 col-md-3 col-sm-6">
                <div class="tile-stats p-3">
                  <div class="icon"><i class="fa fa-cogs"></i></div>
                  <div class="count" id="pending_count"></div>
                  <h3>Pending booking</h3>
                  <br>
                </div>
              </div>

              <div class="animated flipInY col-lg-3 col-md-3 col-sm-6">
                <div class="tile-stats p-3">
                  <div class="icon"><i class="fa fa-cogs"></i></div>
                  <div class="count" id="cancelled_count"></div>
                  <h3>Cancelled booking</h3>
                  <br>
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
    $(function () {
        function renderCharts() {

          $.ajax({
              url: '../includes/analytics.php?action=get_all_reservation',
              method: 'GET',
              dataType: 'json',
              success: function (data) {
                  console.log("Reservation Counts Data:", data); 
                  $('#confirmed_count').text(data.Confirmed || 0);
                  $('#pending_count').text(data.Pending || 0);
                  $('#cancelled_count').text(data.Cancelled || 0);
              },
              error: function (error) {
                  console.error("Error fetching reservation counts data:", error);
              }
          });

          
        }
        renderCharts();
    });
</script>
