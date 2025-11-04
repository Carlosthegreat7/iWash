<?php require_once 'sidebar.php'; ?>
<title><?= $system_info['system_name'] ?> | Services offered</title>
<style>
  .position-relative {
    position: relative;
  }

  .position-absolute {
    position: absolute;
  }

  .top-0 {
    top: 0;
  }

  .end-0 {
    right: 0;
  }
</style>
<div class="right_col" role="main">
  <div class="">
    <div class="page-title">
      <div class="title_left">
        <h3>Services offered</h3>
      </div>
    </div>

    <div class="clearfix"></div>
    <div class="row d-flex flex-wrap">
      <?php
      $services = $db->getServiceRecords(); 
      while ($service = $services->fetch_assoc()) {
        $pricingDetails = $db->getPricingByService($service['service_ID']);
        if ($pricingDetails && $pricingDetails->num_rows > 0) {
          $statusBadge = $service['service_status'] === 'Available' ? 'badge-success' : 'badge-danger';
          ?>
          <div class="col-md-3 widget widget_tally_box">
            <div class="x_panel h-100 d-flex flex-column">
              <div class="x_title">
                <div class="x_title position-relative">
                  <h2><?= htmlspecialchars(ucwords($service['service_name'])) ?></h2>
                  <span class="text-light badge <?= $statusBadge ?> position-absolute top-0 end-0">
                    <?= htmlspecialchars($service['service_status']) ?>
                  </span>
                  <div class="clearfix"></div>
                </div>
                <div class="clearfix"></div>
              </div>
              <div class="x_content flex-grow-1">
                <table class="table table-bordered table-hover table-sm">
                  <thead>
                    <tr>
                      <th>Vehicle Size</th>
                      <th>Price</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                      while ($pricing = $pricingDetails->fetch_assoc()) {
                      ?>
                      <tr>
                        <td><?= htmlspecialchars(ucwords($pricing['size_name'])) ?></td>
                        <td>₱<?= htmlspecialchars(number_format($pricing['price'], 2)) ?></td>
                      </tr>
                    <?php
                      }
                    ?>
                  </tbody>
                </table>
                <p>Est. duration: <?= htmlspecialchars(ucwords($service['services_duration'])) ?></p>
                <p><?= htmlspecialchars($service['service_desc']) ?></p>
              </div>
              <div class="text-center">
                <a href="book.php?type=service&id=<?= $service['service_ID'] ?>" 
                   class="btn btn-success btn-sm <?= $service['service_status'] === 'Available' ? '' : 'disabled' ?>" 
                   <?= $service['service_status'] === 'Available' ? '' : 'aria-disabled="true"' ?>>Book Now</a>
              </div>
            </div>
          </div>
          <?php
          }
        }
      ?>
    </div>
    
    <div class="x_title mt-3"></div>

    <div class="page-title">
      <div class="title_left">
        <h3>Promotions</h3>
      </div>
    </div>
    <div class="row d-flex flex-wrap">
      <?php
      $promos = $db->getPromoRecords(); 
      while ($promo = $promos->fetch_assoc()) {
        $promo_pricingDetails = $db->getPricingByPromo($promo['promo_ID']);
        if ($promo_pricingDetails && $promo_pricingDetails->num_rows > 0) {
          $statusBadge = $promo['promo_status'] === 'Available' ? 'badge-success' : 'badge-danger';
          ?>
          <div class="col-md-3 widget widget_tally_box">
            <div class="x_panel h-100 d-flex flex-column">
              <div class="x_title">
                <div class="x_title position-relative">
                  <h2><?= htmlspecialchars(ucwords($promo['promo_name'])) ?></h2>
                  <span class="text-light badge <?= $statusBadge ?> position-absolute top-0 end-0">
                    <?= htmlspecialchars($promo['promo_status']) ?>
                  </span>
                  <div class="clearfix"></div>
                </div>

                <div class="clearfix"></div>
              </div>
              <div class="x_content flex-grow-1">
                <table class="table table-bordered table-hover table-sm">
                  <thead>
                    <tr>
                      <th>Vehicle Size</th>
                      <th>Price</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                      while ($promo_pricing = $promo_pricingDetails->fetch_assoc()) {
                      ?>
                      <tr>
                        <td><?= htmlspecialchars(ucwords($promo_pricing['size_name'])) ?></td>
                        <td>₱<?= htmlspecialchars(number_format($promo_pricing['price'], 2)) ?></td>
                      </tr>
                    <?php
                      }
                    ?>
                  </tbody>
                </table>
                <p>Est. duration: <?= htmlspecialchars(ucwords($promo['promo_duration'])) ?></p>
                <p><?= htmlspecialchars($promo['promo_desc']) ?></p>
              </div>
              <div class="text-center">
                <a href="book.php?type=promo&id=<?= $promo['promo_ID'] ?>" 
                   class="btn btn-success btn-sm <?= $promo['promo_status'] === 'Available' ? '' : 'disabled' ?>" 
                   <?= $promo['promo_status'] === 'Available' ? '' : 'aria-disabled="true"' ?>>Book Now</a>
              </div>
            </div>
          </div>
          <?php
          }
        }
      ?>
    </div>

  </div>


</div>
<!-- /page content -->

<?php require_once '../includes/footer.php'; ?>
