<?php require_once 'sidebar.php'; ?>
<title><?= $system_info['system_name'] ?> | Promotion pricing</title>

<!-- page content -->
<div class="right_col" role="main">
    <div class="">
        <div class="page-title">
            <div class="title_left">
                <h3>Promotion pricing</h3>
            </div>
        </div>
        
        <div class="clearfix"></div>

        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="x_panel">
                    <div class="x_title">
                        <h2>Manage Promotion pricing</h2>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                        <!-- ADD MODAL -->
                        <div class="modal fade" id="AddNew" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <form id="SaveForm" autocomplete="off">
                                    <div class="modal-content">
                                        <div class="modal-header bg-light">
                                            <h5 class="modal-title" id="exampleModalLabel">New Promotion Pricing</h5>
                                            <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true"><i class="fa-solid fa-circle-xmark"></i></span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="form-row">
                                                <div class="form-group col-md-12">
                                                    <label for="promo_id">Promotion</label>
                                                    <select class="form-control" name="promo_id" id="promo_id" required>
                                                        <option value="">Select Promotion</option>
                                                        <?php
                                                            $promos = $db->getPromoRecords();
                                                            while ($row = $promos->fetch_assoc()) {
                                                                echo "<option value='{$row['promo_ID']}'>{$row['promo_name']}</option>";
                                                            }
                                                        ?>
                                                    </select>
                                                </div>
                                                <div class="form-group col-md-12">
                                                    <label for="size_id">Size</label>
                                                    <select class="form-control" name="size_id" id="size_id" required>
                                                        <option value="">Select Size</option>
                                                        <?php
                                                            $sizes = $db->getVehicleSizeRecords();
                                                            while ($row = $sizes->fetch_assoc()) {
                                                                echo "<option value='{$row['size_ID']}'>{$row['size_name']}</option>";
                                                            }
                                                        ?>
                                                    </select>
                                                </div>
                                                <div class="form-group col-md-12">
                                                    <label for="price">Price</label>
                                                    <input type="number" class="form-control" name="price" id="price" placeholder="Enter price" required>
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
                        <div class="modal fade" id="UpdateModal" tabindex="-1" aria-labelledby="updateModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <form id="UpdateForm" autocomplete="off">
                                    <div class="modal-content">
                                        <div class="modal-header bg-light">
                                            <h5 class="modal-title" id="updateModalLabel">Update Promotion Pricing</h5>
                                            <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true"><i class="fa-solid fa-circle-xmark"></i></span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="form-row">
                                                <div class="form-group col-md-12">
                                                    <label for="promo_id">Promotion</label>
                                                    <select class="form-control" name="promo_id" id="edit_promo_id" required>
                                                        <option value="">Select Promotion</option>
                                                        <?php
                                                            $promos = $db->getPromoRecords();
                                                            while ($row = $promos->fetch_assoc()) {
                                                                echo "<option value='{$row['promo_ID']}'>{$row['promo_name']}</option>";
                                                            }
                                                        ?>
                                                    </select>
                                                </div>
                                                <div class="form-group col-md-12">
                                                    <label for="size_id">Size</label>
                                                    <select class="form-control" name="size_id" id="edit_size_id" required>
                                                        <option value="">Select Size</option>
                                                        <?php
                                                            $sizes = $db->getVehicleSizeRecords();
                                                            while ($row = $sizes->fetch_assoc()) {
                                                                echo "<option value='{$row['size_ID']}'>{$row['size_name']}</option>";
                                                            }
                                                        ?>
                                                    </select>
                                                </div>
                                                <div class="form-group col-md-12">
                                                    <label for="price">Price</label>
                                                    <input type="number" class="form-control" name="price" id="edit_price" placeholder="Enter price" required>
                                                </div>
                                                <input type="hidden" name="promo_pricing_ID" id="promo_pricing_ID">
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal"><i class="fa fa-times"></i> Cancel</button>
                                            <button type="submit" class="btn btn-primary btn-sm" id="update_button"><i class="fa fa-save"></i> Update</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="card-box bg-white table-responsive pb-2">
                            <button data-toggle="modal" data-target="#AddNew" class="btn btn-sm btn-primary mb-3 ml-3"><i class="fa fa-plus"></i> Add new</button>
                            <table id="datatable" class="table table-striped table-bordered table-hover" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>PROMOTION NAME</th>
                                        <th>SIZE</th>
                                        <th>PRICE</th>
                                        <th>DATE CREATED</th>
                                        <th>ACTIONS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $promoPricing = $db->getPromoPricingRecords();
                                    while ($row = $promoPricing->fetch_assoc()) {
                                    ?>
                                    <tr>
                                        <td><?= ucwords($row['promo_name']) ?></td>
                                        <td><?= ucwords($row['size_name']) ?></td>
                                        <td><?= number_format($row['price'], 2) ?></td>
                                        <td><?= date("F d, Y", strtotime($row['pp_created_at'])) ?></td>
                                        <td>
                                            <button type="button" class="btn btn-success btn-sm edit-promo-pricing" 
                                                data-pricing-id="<?= $row['promo_pricing_ID']; ?>" 
                                                data-promo-id="<?= $row['promo_ID']; ?>"
                                                data-size-id="<?= $row['size_ID']; ?>" 
                                                data-price="<?= $row['price']; ?>">
                                                <i class="fa fa-edit"></i> Edit
                                            </button>

                                            <button type="button" class="btn btn-danger btn-sm delete-promo-pricing" data-pricing-id="<?= $row['promo_pricing_ID']; ?>">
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
        formData.append('action', 'SavePromoPricing');
        $.ajax({
            type: 'POST',
            url: '../includes/processes.php',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                if (response.success) {
                    showSweetAlert("Added successfully", response.message, "success", "promo_pricing.php");
                } else {
                    showSweetAlert("Error", response.message, "error");
                }
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    });



    // Handle the Edit button click
    $('#datatable').on('click', '.edit-promo-pricing', function() {
        var promo_pricing_ID = $(this).data('pricing-id');
        var promo_ID = $(this).data('promo-id');  // Changed to promo_ID
        var size_ID = $(this).data('size-id');    // Changed to size_ID
        var price = $(this).data('price');

        // Set hidden field for the promo_pricing_ID
        $('#promo_pricing_ID').val(promo_pricing_ID);

        // Set the promo and size dropdowns to the selected IDs (not names)
        $('#edit_promo_id').val(promo_ID);  // Set the correct promo_ID
        $('#edit_size_id').val(size_ID);    // Set the correct size_ID
        $('#edit_price').val(price);        // Set the price value

        // Open the modal
        $('#UpdateModal').modal('show');
    });

    // Handle the Update form submission
    $('#UpdateForm').submit(function(e) {
        e.preventDefault();
        var formData = new FormData($(this)[0]);
        formData.append('action', 'UpdatePromoPricing');
        $.ajax({
            type: 'POST',
            url: '../includes/processes.php',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                if (response.success) {
                    showSweetAlert("Updated successfully", response.message, "success", "promo_pricing.php");
                } else {
                    showSweetAlert("Error", response.message, "error");
                }
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    });

    // Handle Delete Promo Pricing
    $('#datatable').on('click', '.delete-promo-pricing', function() {
        var promo_pricing_ID = $(this).data('pricing-id');
        confirmDeletion("promo_pricing", "promo_pricing_ID", promo_pricing_ID, "promo_pricing.php");
    });
});
</script>
