<?php require_once 'sidebar.php'; ?>
<title><?= $system_info['system_name'] ?> | Service pricing records</title>

<!-- page content -->
<div class="right_col" role="main">
    <div class="">
        <div class="page-title">
            <div class="title_left">
                <h3>Service pricing records</h3>
            </div>
        </div>
        
        <div class="clearfix"></div>

        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="x_panel">
                    <div class="x_title">
                        <h2>Manage Service pricing records</h2>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">

                        <!-- ADD MODAL -->
                        <div class="modal fade" id="AddNew" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <form id="SaveForm" autocomplete="off">
                                    <div class="modal-content">
                                        <div class="modal-header bg-light">
                                            <h5 class="modal-title" id="exampleModalLabel">New Pricing</h5>
                                            <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true"><i class="fa-solid fa-circle-xmark"></i></span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="form-row">
                                                <div class="form-group col-md-12">
                                                    <label for="service_ID">Service</label>
                                                    <select class="form-control" name="service_ID" id="service_ID" required>
                                                        <option value="">Select Service</option>
                                                        <?php
                                                        $services = $db->getServiceRecords();
                                                        while ($service = $services->fetch_assoc()) {
                                                            echo "<option value='{$service['service_ID']}'>{$service['service_name']}</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                                <div class="form-group col-md-12">
                                                    <label for="size_ID">Vehicle Size</label>
                                                    <select class="form-control" name="size_ID" id="size_ID" required>
                                                        <option value="">Select Size</option>
                                                        <?php
                                                        $sizes = $db->getVehicleSizeRecords();
                                                        while ($size = $sizes->fetch_assoc()) {
                                                            echo "<option value='{$size['size_ID']}'>{$size['size_name']}</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                                <div class="form-group col-md-12">
                                                    <label for="price">Price</label>
                                                    <input type="number" step="0.01" class="form-control" name="price" id="price" placeholder="Enter price" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal"><i class="fa fa-times"></i> Cancel</button>
                                            <button type="submit" class="btn btn-primary btn-sm"><i class="fa fa-save"></i> Submit</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- UPDATE MODAL -->
                        <div class="modal fade" id="UpdateModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <form id="UpdateForm" autocomplete="off">
                                    <div class="modal-content">
                                        <div class="modal-header bg-light">
                                            <h5 class="modal-title" id="exampleModalLabel">Update Pricing</h5>
                                            <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true"><i class="fa-solid fa-circle-xmark"></i></span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <input type="hidden" class="form-control" name="price_ID" id="edit_price_ID" required>
                                            <div class="form-row">
                                                <div class="form-group col-md-12">
                                                    <label for="edit_service_ID">Service</label>
                                                    <select class="form-control" name="service_ID" id="edit_service_ID" required>
                                                        <?php
                                                        $services = $db->getServiceRecords();
                                                        while ($service = $services->fetch_assoc()) {
                                                            echo "<option value='{$service['service_ID']}'>{$service['service_name']}</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                                <div class="form-group col-md-12">
                                                    <label for="edit_size_ID">Vehicle Size</label>
                                                    <select class="form-control" name="size_ID" id="edit_size_ID" required>
                                                        <?php
                                                        $sizes = $db->getVehicleSizeRecords();
                                                        while ($size = $sizes->fetch_assoc()) {
                                                            echo "<option value='{$size['size_ID']}'>{$size['size_name']}</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                                <div class="form-group col-md-12">
                                                    <label for="edit_price">Price</label>
                                                    <input type="number" step="0.01" class="form-control" name="price" id="edit_price" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal"><i class="fa fa-times"></i> Cancel</button>
                                            <button type="submit" class="btn btn-primary btn-sm"><i class="fa fa-save"></i> Submit</button>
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
                                        <th>SERVICE NAME</th>
                                        <th>VEHICLE SIZE</th>
                                        <th>PRICE</th>
                                        <th>DATE CREATED</th>
                                        <th>ACTIONS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $pricingRecords = $db->getPricingRecords();
                                    while ($row = $pricingRecords->fetch_assoc()) {
                                        ?>
                                        <tr>
                                            <td><?= ucwords($row['service_name']) ?></td>
                                            <td><?= ucwords($row['size_name']) ?></td>
                                            <td><?= number_format($row['price'], 2) ?></td>
                                            <td><?= date("F d, Y", strtotime($row['p_created_at'])) ?></td>
                                            <td>
                                                <button type="button" class="btn btn-success btn-sm edit-pricing"
                                                    data-price-id="<?= $row['price_ID']; ?>"
                                                    data-service-id="<?= $row['service_ID']; ?>"
                                                    data-size-id="<?= $row['size_ID']; ?>"
                                                    data-price="<?= $row['price']; ?>">
                                                    <i class="fa fa-edit"></i> Edit
                                                </button>
                                                <button type="button" class="btn btn-danger btn-sm delete-pricing" data-price-id="<?= $row['price_ID']; ?>">
                                                    <i class="fa fa-trash"></i> Delete
                                                </button>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                    ?>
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
        formData.append('action', 'SavePricing');
        $.ajax({
            type: 'POST',
            url: '../includes/processes.php',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                if (response.success) {
                    showSweetAlert("Added successfully", response.message, "success", "pricing.php");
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
    $('#datatable').on('click', '.edit-pricing', function() {
        var price_ID = $(this).data('price-id');
        var service_ID = $(this).data('service-id');
        var size_ID = $(this).data('size-id');
        var price = $(this).data('price');

        $('#edit_price_ID').val(price_ID);
        $('#edit_service_ID').val(service_ID);
        $('#edit_size_ID').val(size_ID);
        $('#edit_price').val(price);

        $('#UpdateModal').modal('show');
    });

    // Handle the Update form submission
    $('#UpdateForm').submit(function(e) {
        e.preventDefault();
        var formData = new FormData($(this)[0]);
        formData.append('action', 'UpdatePricing');
        $.ajax({
            type: 'POST',
            url: '../includes/processes.php',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                if (response.success) {
                    showSweetAlert("Updated successfully", response.message, "success", "pricing.php");
                } else {
                    showSweetAlert("Error", response.message, "error");
                }
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    });

    // Handle Delete Pricing
    $('#datatable').on('click', '.delete-pricing', function() {
        var price_ID = $(this).data('price-id');
        confirmDeletion("pricing", "price_ID", price_ID, "pricing.php");
    });
});
</script>