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
                                <th>LOGIN DATE & TIME</th>
                                <th>LOGOUT DATE & TIME</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $i = 1;
                                $logs = $db->getCustomerLogHistory($id);
                                while($row2 = $logs->fetch_assoc()) {
                                    ?>
                                    <tr>
                                        <td><?= $i++ ?></td>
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

