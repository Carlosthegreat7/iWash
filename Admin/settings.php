<?php require_once 'sidebar.php'; ?>
<title><?= $system_info['system_name'] ?> | System settings</title>

        <!-- page content -->
        <div class="right_col" role="main">
          <div class="">
            <div class="page-title">
              <div class="title_left">
                <h3>System settings</h3>
              </div>
            </div>
            
            <div class="clearfix"></div>

            <div class="row">
              <div class="col-md-12 col-sm-12 ">
                <div class="x_panel">
                  <div class="x_title">
                    <h2>Manage System Settings</h2>
                    
                    <div class="clearfix"></div>
                  </div>
                  <div class="x_content">
                    <?php 
        
        $fetch_settings = $db->getActiveSystemSettings();
        if ($fetch_settings->num_rows == 0) {
            require_once '../includes/404.php';
        } else {
            $row2 = $fetch_settings->fetch_assoc();
            ?>
            <div class="content">
                <form id="UpdateSystemSettings" method="POST" enctype="multipart/form-data">
                <div class="card-box bg-white table-responsive p-3">
                  <input type="hidden" class="form-control" name="Id" id="Id" value="<?= $row2['Id'] ?>" required>
                  <div class="row">
                    <!-- System Name -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="system_name">System Name</label>
                            <input type="text" class="form-control" id="system_name" name="system_name" placeholder="Enter system name" value="<?= $row2['system_name'] ?>" required>
                        </div>
                    </div>
                    <!-- About Us -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="about_us">About Us</label>
                            <textarea class="form-control" id="about_us" name="about_us" rows="4" placeholder="Enter information about us" required><?= $row2['about_us'] ?></textarea>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <!-- Address -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="address">Address</label>
                            <input type="text" class="form-control" id="address" name="address" placeholder="Enter address" value="<?= $row2['address'] ?>" required>
                        </div>
                    </div>
                    <!-- Email -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="Enter email" value="<?= $row2['email'] ?>" required>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <!-- Contact -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="contact">Contact</label>
                            <input type="text" class="form-control" id="contact" name="contact" placeholder="Enter contact number" value="<?= $row2['contact'] ?>" required>
                        </div>
                    </div>
                    <!-- Logo -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="logo">Logo</label>
                            <input type="file" class="form-control" id="logo" name="logo">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <!-- Gallery -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="gallery">Gallery</label>
                            <input type="file" class="form-control" id="gallery" name="gallery[]" multiple>
                        </div>
                    </div>
                </div>
                <hr>    
                <div class="row">
                    <div class="col-md-12 d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary btn-sm" id="submit_button">
                            <i class="fa fa-save"></i> Submit
                        </button>
                    </div>
                </div>
            </div>
            </form>

        </div>
            <?php
        }

?>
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

    $('#UpdateSystemSettings').submit(function(e) {
        e.preventDefault();
        var formData = new FormData($(this)[0]);
        formData.append('action', 'UpdateSystemSettings');

        $.ajax({
            type: 'POST',
            url: '../includes/processes.php',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                if (response.success) {
                  showSweetAlert("Updated successfully", response.message, "success", "settings.php"); //FORMAT: TITLE, TEXT, ICON, URL
                } else {
                  showSweetAlert("Error", response.message, "error"); //FORMAT: TITLE, TEXT, ICON, URL
                }
            }, error: function(xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    });



  });

</script>