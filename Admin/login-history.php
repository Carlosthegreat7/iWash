<?php require_once 'sidebar.php'; ?>
<title><?= $system_info['system_name'] ?> | Login history</title>

<!-- page content -->
<div class="right_col" role="main">
  <div class="">
    <div class="page-title">
      <div class="title_left">
        <h3>Login history</h3>
      </div>
    </div>
    
    <div class="clearfix"></div>

    <div class="row">
      <div class="col-md-12 col-sm-12 ">
        <div class="x_panel">
          <div class="x_title">
            <h2>View login history records</h2>
            
            <div class="clearfix"></div>
          </div>
          <div class="x_content">
            <div class="card-box bg-white table-responsive pb-2">
              <table id="datatable" class="table table-striped table-bordered table-hover" style="width:100%">
                <thead>
                    <tr>
                        <th>#</th>
                        <?php if($user_type === "Administrator"): ?>
                        <th>FULL NAME</th>
                        <th>USERTYPE</th>
                        <?php endif; ?>
                        <th>LOGIN DATE & TIME</th>
                        <th>LOGOUT DATE & TIME</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $i = 1;
                        $logs = $db->getLogHistory($id, $user_type);
                        
                        while($row2 = $logs->fetch_assoc()) {
                            $userType = $row2['usertype'];
                            switch ($userType) {
                                case "Administrator":
                                    $badgeClass = 'badge-primary';
                                    $userTypeName = 'Administrator';
                                    break;
                                case "Staff":
                                    $badgeClass = 'badge-success';
                                    $userTypeName = 'Staff';
                                    break;
                                case "Owner":
                                    $badgeClass = 'badge-warning';
                                    $userTypeName = 'Owner';
                                    break;
                                case "Customer":
                                    $badgeClass = 'badge-info';
                                    $userTypeName = 'Customer';
                                    break;
                                default:
                                    $badgeClass = 'badge-dark';
                                    $userTypeName = 'Unknown';
                                    break;
                            }
                    ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <?php if($user_type === "Administrator"): ?>
                        <td><?= ucwords($row2['firstname'] . " " . $row2['lastname']) ?></td>
                        <td><span class="badge <?= $badgeClass ?>"><?= $userTypeName ?></span></td>
                        <?php endif; ?>
                        <td><?= date("F d, Y h:i A", strtotime($row2['login_datetime'])) ?></td>
                        <td>
                            <?php
                              if ($row2['logout_datetime'] == NULL && $row2['logout_remarks'] == 1) {
                                  echo '<span class="badge badge-warning">Unable to logout last login</span>';
                              } else {
                                  echo $row2['logout_datetime'] != NULL ? date("F d, Y h:i A", strtotime($row2['logout_datetime'])) : '<span class="badge badge-success">On-going session</span>';
                              }
                            ?>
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
