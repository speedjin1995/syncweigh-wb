<?php include 'layouts/session.php'; ?>
<?php include 'layouts/head-main.php'; ?>
<?php
if (!hasModulePermission('Master Data', 'Customer', ['view'])){
    header('Location: no-permission.php');
    exit;
}
?>

<head>
    <title><?=$languageArray['customer_code'][$language]?> | Synctronix - Weighing System</title>
    <?php include 'layouts/title-meta.php'; ?>

    <!-- jsvectormap css -->
    <link href="assets/libs/jsvectormap/css/jsvectormap.min.css" rel="stylesheet" type="text/css" />

    <!--Swiper slider css-->
    <link href="assets/libs/swiper/swiper-bundle.min.css" rel="stylesheet" type="text/css" />
    <!--datatable css-->
    <link rel="stylesheet" href="plugins/datatables-bs4/css/dataTables.bootstrap4.min.css" />
    <!--datatable responsive css-->
    <link rel="stylesheet" href="plugins/datatables-responsive/css/responsive.bootstrap4.min.css" />
    <link rel="stylesheet" href="plugins/datatables-buttons/css/buttons.bootstrap4.min.css">

    <!-- Include jQuery library -->
    <script src="plugins/jquery/jquery.min.js"></script>
    <!-- Include jQuery Validate plugin -->
    <script src="plugins/jquery-validation/jquery.validate.min.js"></script>
    
    <?php include 'layouts/head-css.php'; ?>

</head>

<?php include 'layouts/body.php'; ?>

<div class="loading" id="spinnerLoading" style="display:none">
  <div class='mdi mdi-loading' style='transform:scale(0.79);'>
    <div></div>
  </div>
</div>

<!-- Begin page -->
<div id="layout-wrapper">

    <?php include 'layouts/menu.php'; ?>

    <!-- ============================================================== -->
    <!-- Start right Content here -->
    <!-- ============================================================== -->
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col">
                        <div class="h-100">
                            <div class="row mb-3 pb-1">
                                <div class="col-12">
                                    <div class="d-flex align-items-lg-center flex-lg-row flex-column">
                                        <div class="flex-grow-1">
                                            <!--h4 class="fs-16 mb-1">Good Morning, Anna!</h4>
                                            <p class="text-muted mb-0">Here's what's happening with your store
                                                today.</p-->
                                        </div>
                                    </div><!-- end card header -->
                                </div>
                                <!--end col-->
                            </div>
                            <!--end row-->

                            <div class="row">
                                <div class="col-xl-3 col-md-6 add-new-weight">

                                    <!-- /.modal-dialog -->
                                    <div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-scrollable modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalScrollableTitle"><?=$languageArray['add_new_code'][$language]?></h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <form role="form" id="customerForm" class="needs-validation" novalidate autocomplete="off">
                                                        <div class=" row col-12">
                                                            <div class="col-xxl-12 col-lg-12">
                                                                <div class="card bg-light">
                                                                    <div class="card-body">
                                                                        <div class="row">
                                                                            <div class="col-xxl-12 col-lg-12 mb-3">
                                                                                <div class="row">
                                                                                    <label for="customerCode" class="col-sm-4 col-form-label"><?=$languageArray['customer_code_code'][$language]?></label>
                                                                                    <div class="col-sm-8">
                                                                                        <input type="text" class="form-control" id="customerCode" name="customerCode" placeholder="<?=$languageArray['customer_code_code'][$language]?>" required>
                                                                                        <div class="invalid-feedback">
                                                                                            <?=$languageArray['please_fill_in_the_field_code'][$language]?>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-xxl-12 col-lg-12 mb-3">
                                                                                <div class="row">
                                                                                    <label for="companyRegNo" class="col-sm-4 col-form-label"><?=$languageArray['reg_no_code'][$language]?></label>
                                                                                    <div class="col-sm-8">
                                                                                        <div class="row">
                                                                                            <div class="col-sm-4">
                                                                                                <input type="text" class="form-control" id="companyRegNo" name="companyRegNo">
                                                                                            </div>
                                                                                            <div class="col-sm-8">
                                                                                                <div class="row">
                                                                                                    <label for="newRegNo" class="col-sm-4 col-form-label"><?=$languageArray['new_reg_no_code'][$language]?></label>
                                                                                                    <div class="col-sm-8">
                                                                                                        <input type="text" class="form-control" id="newRegNo" name="newRegNo">
                                                                                                        <div class="invalid-feedback">
                                                                                                            <?=$languageArray['please_fill_in_the_field_code'][$language]?>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-xxl-12 col-lg-12 mb-3">
                                                                                <div class="row">
                                                                                    <label for="companyName" class="col-sm-4 col-form-label"><?=$languageArray['customer_name_code'][$language]?></label>
                                                                                    <div class="col-sm-8">
                                                                                        <input type="text" class="form-control" id="companyName" name="companyName" placeholder="<?=$languageArray['customer_name_code'][$language]?>">
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-xxl-12 col-lg-12 mb-3">
                                                                                <div class="row">
                                                                                    <label for="addressLine1" class="col-sm-4 col-form-label"><?=$languageArray['address_line_code'][$language]?> 1</label>
                                                                                    <div class="col-sm-8">
                                                                                        <input type="text" class="form-control" id="addressLine1" name="addressLine1" placeholder="<?=$languageArray['address_line_code'][$language]?> 1">
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-xxl-12 col-lg-12 mb-3">
                                                                                <div class="row">
                                                                                    <label for="addressLine2" class="col-sm-4 col-form-label"><?=$languageArray['address_line_code'][$language]?> 2</label>
                                                                                    <div class="col-sm-8">
                                                                                        <input type="text" class="form-control" id="addressLine2" name="addressLine2" placeholder="<?=$languageArray['address_line_code'][$language]?> 2">
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-xxl-12 col-lg-12 mb-3">
                                                                                <div class="row">
                                                                                    <label for="addressLine3" class="col-sm-4 col-form-label"><?=$languageArray['address_line_code'][$language]?> 3</label>
                                                                                    <div class="col-sm-8">
                                                                                        <input type="text" class="form-control" id="addressLine3" name="addressLine3" placeholder="<?=$languageArray['address_line_code'][$language]?> 3">
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <!-- <div class="col-xxl-12 col-lg-12 mb-3">
                                                                                <div class="row">
                                                                                    <label for="addressLine4" class="col-sm-4 col-form-label">Address Line 4</label>
                                                                                    <div class="col-sm-8">
                                                                                        <input type="text" class="form-control" id="addressLine4" name="addressLine4" placeholder="Address Line 4">
                                                                                    </div>
                                                                                </div>
                                                                            </div> -->
                                                                            <div class="col-xxl-12 col-lg-12 mb-3">
                                                                                <div class="row">
                                                                                    <label for="phoneNo" class="col-sm-4 col-form-label"><?=$languageArray['phone_code'][$language]?></label>
                                                                                    <div class="col-sm-8">
                                                                                        <input type="text" class="form-control" id="phoneNo" name="phoneNo" placeholder="<?=$languageArray['phone_code'][$language]?>">
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-xxl-12 col-lg-12 mb-3">
                                                                                <div class="row">
                                                                                    <label for="faxNo" class="col-sm-4 col-form-label"><?=$languageArray['fax_code'][$language]?></label>
                                                                                    <div class="col-sm-8">
                                                                                        <input type="text" class="form-control" id="faxNo" name="faxNo" placeholder="<?=$languageArray['fax_code'][$language]?>">
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-xxl-12 col-lg-12 mb-3">
                                                                                <div class="row">
                                                                                    <label for="contactName" class="col-sm-4 col-form-label"><?=$languageArray['pic_code'][$language]?></label>
                                                                                    <div class="col-sm-8">
                                                                                        <input type="text" class="form-control" id="contactName" name="contactName" placeholder="<?=$languageArray['pic_code'][$language]?>">
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-xxl-12 col-lg-12 mb-3">
                                                                                <div class="row">
                                                                                    <label for="icNo" class="col-sm-4 col-form-label"><?=$languageArray['ic_code'][$language]?></label>
                                                                                    <div class="col-sm-8">
                                                                                        <input type="text" class="form-control" id="icNo" name="icNo" placeholder="<?=$languageArray['ic_code'][$language]?>">
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-xxl-12 col-lg-12 mb-3">
                                                                                <div class="row">
                                                                                    <label for="tinNo" class="col-sm-4 col-form-label"><?=$languageArray['tin_code'][$language]?></label>
                                                                                    <div class="col-sm-8">
                                                                                        <input type="text" class="form-control" id="tinNo" name="tinNo" placeholder="<?=$languageArray['tin_code'][$language]?>">
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-xxl-12 col-lg-12 mb-3">
                                                                                <div class="row">
                                                                                    <label for="depositStatus" class="col-sm-4 col-form-label"><?=$languageArray['deposit_status_code'][$language]?></label>
                                                                                    <div class="col-sm-8">
                                                                                        <select class="form-select" id="depositStatus" name="depositStatus">
                                                                                            <option value="N" selected>N</option>
                                                                                            <option value="Y">Y</option>
                                                                                        </select>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-xxl-12 col-lg-12 mb-3 deposit-field">
                                                                                <div class="row">
                                                                                    <label for="depositBalance" class="col-sm-4 col-form-label"><?=$languageArray['deposit_balance_code'][$language]?></label>
                                                                                    <div class="col-sm-8">
                                                                                        <input type="number" class="form-control" id="depositBalance" name="depositBalance" step="0.01" min="0" placeholder="0.00">
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-xxl-12 col-lg-12 mb-3 deposit-field">
                                                                                <div class="row">
                                                                                    <label for="minDepositBalance" class="col-sm-4 col-form-label"><?=$languageArray['min_deposit_balance_code'][$language]?></label>
                                                                                    <div class="col-sm-8">
                                                                                        <input type="number" class="form-control" id="minDepositBalance" name="minDepositBalance" step="0.01" min="0" placeholder="0.00">
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <input type="hidden" class="form-control" id="id" name="id">                                                                                                                                                         
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="col-lg-12">
                                                            <div class="hstack gap-2 justify-content-end">
                                                                <button type="button" class="btn btn-light" data-bs-dismiss="modal"><?=$languageArray['close_code'][$language]?></button>
                                                                <button type="button" class="btn btn-success" id="submitCustomer"><?=$languageArray['submit_code'][$language]?></button>
                                                            </div>
                                                        </div><!--end col-->                                                               
                                                    </form>
                                                </div>
                                            </div><!-- /.modal-content -->
                                        </div><!-- /.modal-dialog -->
                                    </div><!-- /.modal -->

                                    <div class="modal fade" id="depositHistoryModal" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-scrollable modal-xl">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title"><?=$languageArray['deposit_history_code'][$language]?> - <span id="depositHistoryParty"></span></h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="row align-items-end mb-3">
                                                        <div class="col-md-3">
                                                            <label for="depositHistoryFrom" class="form-label"><?=$languageArray['from_date_code'][$language]?></label>
                                                            <input type="date" class="form-control" data-provider="flatpickr" id="depositHistoryFrom">
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label for="depositHistoryTo" class="form-label"><?=$languageArray['to_date_code'][$language]?></label>
                                                            <input type="date" class="form-control" data-provider="flatpickr" id="depositHistoryTo">
                                                        </div>
                                                        <div class="col-md-2">
                                                            <button type="button" class="btn btn-primary" id="depositHistorySearch"><?=$languageArray['search_code'][$language]?></button>
                                                        </div>
                                                        <div class="col-md-4 text-end">
                                                            <?=$languageArray['deposit_balance_code'][$language]?>: <strong id="depositHistoryBalance"></strong>
                                                        </div>
                                                    </div>
                                                    <table id="depositHistoryTable" class="table table-bordered nowrap table-striped align-middle" style="width:100%">
                                                        <thead>
                                                            <tr>
                                                                <th><?=$languageArray['date_code'][$language]?></th>
                                                                <th><?=$languageArray['type_code'][$language]?></th>
                                                                <th><?=$languageArray['transaction_id_code'][$language]?></th>
                                                                <th><?=$languageArray['amount_code'][$language]?></th>
                                                                <th><?=$languageArray['balance_before_code'][$language]?></th>
                                                                <th><?=$languageArray['balance_after_code'][$language]?></th>
                                                                <th><?=$languageArray['remarks_code'][$language]?></th>
                                                                <th><?=$languageArray['created_by_code'][$language]?></th>
                                                            </tr>
                                                        </thead>
                                                    </table>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal"><?=$languageArray['close_code'][$language]?></button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="modal fade" id="uploadModal">
                                        <div class="modal-dialog modal-xl" style="max-width: 90%;">
                                            <div class="modal-content">
                                                <form role="form" id="uploadForm">
                                                    <div class="modal-header bg-gray-dark color-palette">
                                                        <h4 class="modal-title"><?=$languageArray['upload_excel_code'][$language]?></h4>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <input type="file" id="fileInput">
                                                        <button type="button" id="previewButton"><?=$languageArray['preview_data_code'][$language]?></button>
                                                        <div id="previewTable" style="overflow: auto;"></div>
                                                    </div>
                                                    <div class="modal-footer justify-content-between bg-gray-dark color-palette">
                                                        <button type="button" class="btn btn-primary" data-bs-dismiss="modal"><?=$languageArray['close_code'][$language]?></button>
                                                        <button type="button" class="btn btn-success" id="submitWeights"><?=$languageArray['submit_code'][$language]?></button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal fade" id="errorModal" style="display:none">
                                        <div class="modal-dialog modal-xl" style="max-width: 50%;">
                                            <div class="modal-content">
                                                <div class="modal-header bg-gray-dark color-palette">
                                                    <h4 class="modal-title"><?=$languageArray['error_log_code'][$language]?></h4>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="row">
                                                        <div class="form-group">
                                                            <ol id="errorList" class="text-danger mt-2" style="padding-left: 20px;"></ol>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>     
                                </div>
                            </div> <!-- end row-->

                            <div class="row">
                                <div class="col">
                                    <div class="h-100">
                                        <!--datatable--> 
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="card">
                                                    <div class="card-header">
                                                        <div class="d-flex justify-content-between">
                                                            <div>
                                                                <h5 class="card-title mb-0"><?=$languageArray['previous_records_code'][$language]?></h5>
                                                            </div>
                                                            <div class="flex-shrink-0">
                                                                <?php if(hasModulePermission('Master Data', 'Customer', ['download_template'])): ?>
                                                                <a href="template/Customer_Template.xlsx" download>
                                                                    <button type="button" class="btn btn-info waves-effect waves-light">
                                                                        <i class="mdi mdi-file-import-outline align-middle me-1"></i>
                                                                        <?=$languageArray['download_template_code'][$language]?>
                                                                    </button>
                                                                </a>
                                                                <?php endif; ?>
                                                                <?php if(hasModulePermission('Master Data', 'Customer', ['upload_excel'])): ?>
                                                                <button type="button" id="uploadExcel" class="btn btn-success waves-effect waves-light">
                                                                    <i class="ri-file-pdf-line align-middle me-1"></i>
                                                                    <?=$languageArray['upload_excel_code'][$language]?>
                                                                </button>
                                                                <?php endif; ?>
                                                                <?php if(hasModulePermission('Master Data', 'Customer', ['cancelled'])): ?>
                                                                <button type="button" id="multiDeactivate" class="btn btn-warning waves-effect waves-light">
                                                                    <i class="ri-delete-bin-fill align-middle me-1"></i>
                                                                    <?=$languageArray['delete_code'][$language]?>
                                                                </button>
                                                                <?php endif; ?>
                                                                <?php if(hasModulePermission('Master Data', 'Customer', ['create'])): ?>
                                                                <button type="button" id="addCustomers" class="btn btn-success waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#addModal">
                                                                <i class="ri-add-circle-line align-middle me-1"></i>
                                                                <?=$languageArray['add_new_code'][$language]?>
                                                                </button>
                                                                <?php endif; ?>
                                                            </div> 
                                                        </div> 
                                                    </div>
                                                    <div class="card-body">
                                                        <table id="customerTable" class="table table-bordered nowrap table-striped align-middle" style="width:100%">
                                                            <thead>
                                                                <tr>
                                                                    <th><input type="checkbox" id="selectAllCheckbox" class="selectAllCheckbox"></th>
                                                                    <th><?=$languageArray['customer_code_code'][$language]?></th>
                                                                    <!-- <th><?=$languageArray['reg_no_code'][$language]?></th>
                                                                    <th><?=$languageArray['new_reg_no_code'][$language]?></th> -->
                                                                    <th><?=$languageArray['customer_name_code'][$language]?></th>
                                                                    <!-- <th><?=$languageArray['address_line_code'][$language]?> 1</th>
                                                                    <th><?=$languageArray['address_line_code'][$language]?> 2</th>
                                                                    <th><?=$languageArray['address_line_code'][$language]?> 3</th>
                                                                    <th><?=$languageArray['phone_code'][$language]?></th>
                                                                    <th><?=$languageArray['fax_code'][$language]?></th>
                                                                    <th><?=$languageArray['pic_code'][$language]?></th>
                                                                    <th><?=$languageArray['ic_code'][$language]?></th>
                                                                    <th><?=$languageArray['tin_code'][$language]?></th> -->
                                                                    <th><?=$languageArray['deposit_status_code'][$language]?></th>
                                                                    <th><?=$languageArray['deposit_balance_code'][$language]?></th>
                                                                    <th><?=$languageArray['min_deposit_balance_code'][$language]?></th>
                                                                    <th><?=$languageArray['status_code'][$language]?></th>
                                                                    <th><?=$languageArray['action_code'][$language]?></th>
                                                                </tr>
                                                            </thead>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div><!--end row-->
                                    </div> <!-- end .h-100-->
                                </div> <!-- end col -->
                            </div><!-- container-fluid -->

                        </div> <!-- end .h-100-->
                    </div> <!-- end col -->
                </div>
                <!-- container-fluid -->
            </div>
            <!-- End Page-content -->

            <?php include 'layouts/footer.php'; ?>
        </div>
        <!-- end main content-->

    </div>
    <!-- END layout-wrapper -->

    <?php include 'layouts/customizer.php'; ?>

    <?php include 'layouts/vendor-scripts.php'; ?>

    <!--Swiper slider js-->
    <script src="assets/libs/swiper/swiper-bundle.min.js"></script>

    <!-- Dashboard init -->
    <script src="assets/js/pages/dashboard-ecommerce.init.js"></script>   
    <script src="assets/js/pages/form-validation.init.js"></script>
    <!-- App js -->
    <script src="assets/js/app.js"></script>

    <!-- prismjs plugin -->
    <script src="assets/libs/prismjs/prism.js"></script>

    <!-- notifications init -->
    <script src="assets/js/pages/notifications.init.js"></script>
    <script src="plugins/datatables/jquery.dataTables.js"></script>
    <script src="plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
    <script src="plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
    <script src="plugins/datatables-buttons/js/buttons.print.min.js"></script>
    <script src="plugins/datatables-buttons/js/buttons.html5.min.js"></script>
    <script src="assets/js/pages/datatables.init.js"></script>

<script type="text/javascript">

var table;
var permissions = <?= json_encode($_SESSION['permissions'] ?? []) ?>;
var isSADMIN = <?= json_encode($_SESSION['roles'] == 'SADMIN') ?>;

function canDo(permission) {
    return isSADMIN || (permissions['Master Data'] && permissions['Master Data']['Customer'] && permissions['Master Data']['Customer'].includes(permission));
}

$(function () {
    // Deposit balance and minimum are used only when the deposit status is Y
    $('#depositStatus').on('change', function(){
        $('#addModal .deposit-field').toggle($(this).val() == 'Y');
    });

    $('#selectAllCheckbox').on('change', function() {
        var checkboxes = $('#customerTable tbody input[type="checkbox"]');
        checkboxes.prop('checked', $(this).prop('checked')).trigger('change');
    });
    
    // Initialize all Select2 elements in the modal
    $('#addModal .select2').select2({
        allowClear: true,
        placeholder: "Please Select",
        dropdownParent: $('#addModal') // Ensures dropdown is not cut off
    });

    // Apply custom styling to Select2 elements in addModal
    $('#addModal .select2-container .select2-selection--single').css({
        'padding-top': '4px',
        'padding-bottom': '4px',
        'height': 'auto'
    });

    $('#addModal .select2-container .select2-selection__arrow').css({
        'padding-top': '33px',
        'height': 'auto'
    });

    table = $("#customerTable").DataTable({
        "responsive": true,
        "autoWidth": false,
        'processing': true,
        'serverSide': true,
        'serverMethod': 'post',
        'ajax': {
            'url':'php/modules/customer/index.php',
            'data': { action: 'getAll' }
        },
        'columns': [
            {
                // Add a checkbox with a unique ID for each row
                data: 'id', // Assuming 'serialNo' is a unique identifier for each row
                className: 'select-checkbox',
                orderable: false,
                render: function (data, type, row) {
                    return '<input type="checkbox" class="select-checkbox" id="checkbox_' + data + '" value="'+data+'"/>';
                }
            },
            { data: 'customer_code' },
            // { data: 'company_reg_no' },
            // { data: 'new_reg_no' },
            { data: 'name' },
            // { data: 'address_line_1' },
            // { data: 'address_line_2' },
            // { data: 'address_line_3' },
            // { data: 'phone_no' },
            // { data: 'fax_no' },
            // { data: 'contact_name' },
            // { data: 'ic_no' },
            // { data: 'tin_no' },
            { data: 'deposit_status' },
            { data: 'deposit_balance' },
            { data: 'min_deposit_balance' },
            { 
                data: 'id',
                render: function ( data, type, row ) {
                    if (row.status == '1'){
                        if (!canDo('reactivate')) { return ''; }
                        return '<button title="Reactivate" type="button" id="reactivate'+data+'" onclick="reactivate('+data+')" class="btn btn-warning btn-sm">Reactivate</button>';
                    }else{
                        return 'Active';
                    }
                }
            },
            { 
                data: 'id',
                render: function ( data, type, row ) {
                    // return '<div class="row"><div class="col-3"><button type="button" id="edit'+data+'" onclick="edit('+data+')" class="btn btn-success btn-sm"><i class="fas fa-pen"></i></button></div><div class="col-3"><button type="button" id="deactivate'+data+'" onclick="deactivate('+data+')" class="btn btn-success btn-sm"><i class="fas fa-trash"></i></button></div></div>';
                    if (row.status == '1'){ return ''; }
                    var items = '';
                    if (canDo('edit')) {
                        items += '<li><a class="dropdown-item edit-item-btn" id="edit'+data+'" onclick="edit('+data+')"><i class="ri-pencil-fill align-bottom me-2 text-muted"></i> <?=$languageArray['edit_code'][$language] ?></a></li>';
                    }
                    if (canDo('cancelled')) {
                        items += '<li><a class="dropdown-item remove-item-btn" id="deactivate'+data+'" onclick="deactivate('+data+')"><i class="ri-delete-bin-fill align-bottom me-2 text-muted"></i> <?=$languageArray['delete_code'][$language] ?> </a></li>';
                    }
                    if (canDo('deposit_history') && row.deposit_status == 'Y') {
                        items += '<li><a class="dropdown-item" onclick="depositHistory('+data+')"><i class="ri-history-line align-bottom me-2 text-muted"></i> <?=$languageArray['deposit_history_code'][$language]?></a></li>';
                    }
                    if (items === '') { return ''; }
                    return '<div class="dropdown d-inline-block"><button class="btn btn-soft-secondary btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">' +
                    '<i class="ri-more-fill align-middle"></i></button><ul class="dropdown-menu dropdown-menu-end">' + items + '</ul></div>';
                }
            }
        ]       
    });
    
    // $.validator.setDefaults({
    //     submitHandler: function() {
    $('#submitCustomer').on('click', function(){
        if($('#customerForm').valid()){
            $('#spinnerLoading').show();
            $.post('php/modules/customer/index.php', $('#customerForm').serialize() + '&action=' + ($('#customerForm').find('#id').val() ? 'update' : 'create'), function(data){
                var obj = JSON.parse(data); 
                if(obj.status === 'success')
                {
                    table.ajax.reload();
                    $('#spinnerLoading').hide();
                    $('#addModal').modal('hide');
                    toastr["success"](obj.message, "Success:");
                }
                else if(obj.status === 'failed')
                {
                    $('#spinnerLoading').hide();
                    toastr["error"](obj.message, "Failed:");
                }
                else
                {

                }
            });
        }
        // }
    });

    $('#submitWeights').on('click', function(){
        $('#spinnerLoading').show();
        var formData = $('#uploadForm').serializeArray();
        var data = [];
        var rowIndex = -1;
        formData.forEach(function(field) {
        var match = field.name.match(/([a-zA-Z0-9]+)\[(\d+)\]/);
        if (match) {
            var fieldName = match[1];
            var index = parseInt(match[2], 10);
            if (index !== rowIndex) {
            rowIndex = index;
            data.push({});
            }
            data[index][fieldName] = field.value;
        }
        });

        // Send the JSON array to the server
        $.ajax({
            url: 'php/modules/customer/index.php?action=upload',
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(data),
            success: function(response) {
                var obj = JSON.parse(response);
                if (obj.status === 'success') {
                    $('#spinnerLoading').hide();
                    $('#uploadModal').modal('hide');
                    toastr["success"](obj.message, "Success:");
                    $('#customerTable').DataTable().ajax.reload(null, false);
                } 
                else if (obj.status === 'failed') {
                    $('#spinnerLoading').hide();
                    toastr["error"](obj.message, "Failed:");
                } 
                else if (obj.status === 'error') {
                    $('#spinnerLoading').hide();
                    $('#uploadModal').modal('hide');
                    $('#customerTable').DataTable().ajax.reload(null, false);
                    $('#errorModal').find('#errorList').empty();
                    var errorMessage = obj.message;
                    for (var i = 0; i < errorMessage.length; i++) {
                        $('#errorModal').find('#errorList').append(`<li>${errorMessage[i]}</li>`);                            
                    }
                    $('#errorModal').modal('show');
                } 
                else {
                    $('#spinnerLoading').hide();
                    toastr["error"]("Failed to save", "Failed:");
                }
            }
        });
    });

    $('#addCustomers').on('click', function(){
        $('#addModal').find('#id').val("");
        $('#addModal').find('#customerCode').val("");
        $('#addModal').find('#companyName').val("");
        $('#addModal').find('#companyRegNo').val("");
        $('#addModal').find('#newRegNo').val("");
        $('#addModal').find('#addressLine1').val("");
        $('#addModal').find('#addressLine2').val("");
        $('#addModal').find('#addressLine3').val("");
        $('#addModal').find('#addressLine4').val("");
        $('#addModal').find('#phoneNo').val("");
        $('#addModal').find('#faxNo').val("");
        $('#addModal').find('#contactName').val("");
        $('#addModal').find('#icNo').val("");
        $('#addModal').find('#tinNo').val("");
        $('#addModal').find('#depositBalance').val("");
        $('#addModal').find('#minDepositBalance').val("");
        $('#addModal').find('#depositStatus').val('N').trigger('change');

        // Remove Validation Error Message
        $('#addModal .is-invalid').removeClass('is-invalid');

        $('#addModal').modal('show');
        
        $('#customerForm').validate({
            errorElement: 'span',
            errorPlacement: function (error, element) {
                error.addClass('invalid-feedback');
                element.closest('.form-group').append(error);
            },
            highlight: function (element, errorClass, validClass) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function (element, errorClass, validClass) {
                $(element).removeClass('is-invalid');
            }
        });
    });

    $('#uploadExcel').on('click', function(){
        $('#previewTable').html('');
        $('#fileInput').val('');
        $('#uploadModal').modal('show');

        $('#uploadForm').validate({
            errorElement: 'span',
            errorPlacement: function (error, element) {
                error.addClass('invalid-feedback');
                element.closest('.form-group').append(error);
            },
            highlight: function (element, errorClass, validClass) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function (element, errorClass, validClass) {
                $(element).removeClass('is-invalid');
            }
        });
    });

    $('#uploadModal').find('#previewButton').on('click', function(){
        var fileInput = document.getElementById('fileInput');
        var file = fileInput.files[0];
        var reader = new FileReader();
        
        reader.onload = function(e) {
            var data = e.target.result;
            // Process data and display preview
            displayPreview(data);
        };

        reader.readAsBinaryString(file);
    });

    $('#multiDeactivate').on('click', function () {
        $('#spinnerLoading').show();
        var selectedIds = []; // An array to store the selected 'id' values

        $("#customerTable tbody input[type='checkbox']").each(function () {
            if (this.checked) {
                selectedIds.push($(this).val());
            }
        });

        if (selectedIds.length > 0) {
            if (confirm('Are you sure you want to delete these customers?')) {
                $.post('php/modules/customer/index.php', {action: 'deleteMulti', userID: selectedIds}, function(data){
                    var obj = JSON.parse(data);
                    
                    if(obj.status === 'success'){
                        table.ajax.reload();
                        toastr["success"](obj.message, "Success:");
                        $('#spinnerLoading').hide();
                    }
                    else if(obj.status === 'failed'){
                        toastr["error"](obj.message, "Failed:");
                        $('#spinnerLoading').hide();
                    }
                    else{
                        toastr["error"]("Something wrong when activate", "Failed:");
                        $('#spinnerLoading').hide();
                    }
                });
            }

            $('#spinnerLoading').hide();
        } 
        else {
            // Optionally, you can display a message or take another action if no IDs are selected
            alert("Please select at least one customer to delete.");
            $('#spinnerLoading').hide();
        }     
    });
});

function edit(id){
    $('#spinnerLoading').show();
    $.post('php/modules/customer/index.php', {action: 'get', id: id}, function(data)
    {
        var obj = JSON.parse(data);
        if(obj.status === 'success'){
            $('#addModal').find('#id').val(obj.message.id);
            $('#addModal').find('#customerCode').val(obj.message.customer_code);
            $('#addModal').find('#companyName').val(obj.message.name);
            $('#addModal').find('#companyRegNo').val(obj.message.company_reg_no);
            $('#addModal').find('#newRegNo').val(obj.message.new_reg_no);
            $('#addModal').find('#addressLine1').val(obj.message.address_line_1);
            $('#addModal').find('#addressLine2').val(obj.message.address_line_2);
            $('#addModal').find('#addressLine3').val(obj.message.address_line_3);
            $('#addModal').find('#phoneNo').val(obj.message.phone_no);
            $('#addModal').find('#faxNo').val(obj.message.fax_no);
            $('#addModal').find('#contactName').val(obj.message.contact_name);
            $('#addModal').find('#icNo').val(obj.message.ic_no);
            $('#addModal').find('#tinNo').val(obj.message.tin_no);
            $('#addModal').find('#depositBalance').val(obj.message.deposit_balance);
            $('#addModal').find('#minDepositBalance').val(obj.message.min_deposit_balance);
            $('#addModal').find('#depositStatus').val(obj.message.deposit_status || 'N').trigger('change');

            // Remove Validation Error Message
            $('#addModal .is-invalid').removeClass('is-invalid');

            $('#addModal').modal('show');

            $('#customerForm').validate({
                errorElement: 'span',
                errorPlacement: function (error, element) {
                    error.addClass('invalid-feedback');
                    element.closest('.form-group').append(error);
                },
                highlight: function (element, errorClass, validClass) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function (element, errorClass, validClass) {
                    $(element).removeClass('is-invalid');
                }
            });
        }
        else if(obj.status === 'failed'){
            $('#spinnerLoading').hide();
            toastr["error"](obj.message, "Failed:");
        }
        else{
            $('#spinnerLoading').hide();
            toastr["error"](obj.message, "Failed:");
        }
        $('#spinnerLoading').hide();
    });
}

function deactivate(id){
    $('#spinnerLoading').show();
    if (confirm('Are you sure you want to delete this customer?')) {
        $.post('php/modules/customer/index.php', {action: 'delete', id: id}, function(data){
            var obj = JSON.parse(data);
            
            if(obj.status === 'success'){
                table.ajax.reload();
                $('#spinnerLoading').hide();
                toastr["success"](obj.message, "Success:");
            }
            else if(obj.status === 'failed'){
                $('#spinnerLoading').hide();
                toastr["error"](obj.message, "Failed:");
            }
            else{
                $('#spinnerLoading').hide();
                toastr["error"](obj.message, "Failed:");
            }
        });
    }
    $('#spinnerLoading').hide();
}

function displayPreview(data) {
    // Parse the Excel data
    var workbook = XLSX.read(data, { type: 'binary' });

    // Get the first sheet
    var sheetName = workbook.SheetNames[0];
    var sheet = workbook.Sheets[sheetName];

    // Convert the sheet to an array of objects
    var jsonData = XLSX.utils.sheet_to_json(sheet, { header: 1 });

    // Get the headers
    var headers = jsonData[0];

    // Ensure we handle cases where there may be less than 15 columns
    while (headers.length < 15) {
        headers.push(''); // Adding empty headers to reach 15 columns
    }

    // Create HTML table headers
    var htmlTable = '<table style="width:100%;"><thead><tr>';
    headers.forEach(function(header) {
        htmlTable += '<th>' + header + '</th>';
    });
    htmlTable += '</tr></thead><tbody>';

    // Iterate over the data and create table rows
    for (var i = 1; i < jsonData.length; i++) {
        htmlTable += '<tr>';
        var rowData = jsonData[i];

        // Ensure we handle cases where there may be less than 15 cells in a row
        while (rowData.length < 15) {
            rowData.push(''); // Adding empty cells to reach 15 columns
        }

        for (var j = 0; j < 15; j++) {
            var cellData = rowData[j];
            var formattedData = cellData;

            // Check if cellData is a valid Excel date serial number and format it to DD/MM/YYYY
            if (typeof cellData === 'number' && cellData > 0) {
                var excelDate = XLSX.SSF.parse_date_code(cellData);
            }

            htmlTable += '<td><input type="text" id="'+headers[j].replace(/[^a-zA-Z0-9]/g, '')+(i-1)+'" name="'+headers[j].replace(/[^a-zA-Z0-9]/g, '')+'['+(i-1)+']" value="' + (formattedData == null ? '' : formattedData) + '" /></td>';
        }
        htmlTable += '</tr>';
    }

    htmlTable += '</tbody></table>';

    var previewTable = document.getElementById('previewTable');
    previewTable.innerHTML = htmlTable;
}

function reactivate(id) {
  if (confirm('Do you want to reactivate this item?')) {
    $('#spinnerLoading').show();
    $.post('php/reactivateMasterData.php', {userID: id, type: "Customer"}, function(data){
        var obj = JSON.parse(data);

        if(obj.status === 'success'){
            table.ajax.reload();
            $('#spinnerLoading').hide();
            toastr["success"](obj.message, "Success:");
        }
        else if(obj.status === 'failed'){
            $('#spinnerLoading').hide();
            toastr["error"](obj.message, "Failed:");
        }
        else{
            $('#spinnerLoading').hide();
            toastr["error"](obj.message, "Failed:");
        }

        $('#spinnerLoading').hide();
    });
  }

  $('#spinnerLoading').hide();
}
// Deposit ledger for one party, read-only
var depositHistoryPartyId = null;
var depositHistoryTable = null;
var depositHistoryFromPicker = null;
var depositHistoryToPicker = null;

function depositHistory(id){
    var row = table.rows().data().toArray().find(function(r){ return r.id == id; });
    if (!row) {
        return;
    }

    depositHistoryPartyId = id;
    $('#depositHistoryParty').text(row.customer_code + ' - ' + row.name);
    $('#depositHistoryBalance').text(parseFloat(row.deposit_balance || 0).toFixed(2));

    var from = new Date();
    from.setDate(from.getDate() - 30);
    depositHistoryFromPicker.setDate(from);
    depositHistoryToPicker.setDate(new Date());

    $('#depositHistoryModal').modal('show');
    loadDepositHistory();
}

function loadDepositHistory(){
    $('#spinnerLoading').show();
    $.post('php/modules/deposit/index.php', {
        action: 'history',
        partyType: 'CUSTOMER',
        partyId: depositHistoryPartyId,
        fromDate: $('#depositHistoryFrom').val(),
        toDate: $('#depositHistoryTo').val()
    }, function(data){
        $('#spinnerLoading').hide();
        var obj = JSON.parse(data);
        if (obj.status !== 'success') {
            toastr["error"](obj.message, "Failed:");
            return;
        }

        if (depositHistoryTable) {
            depositHistoryTable.clear().rows.add(obj.data).draw();
        } else {
            depositHistoryTable = $('#depositHistoryTable').DataTable({
                data: obj.data,
                order: [],
                searching: false,
                columns: [
                    { data: 'created_date' },
                    { data: 'txn_type' },
                    { data: 'transaction_id', defaultContent: '' },
                    { data: 'amount' },
                    { data: 'balance_before' },
                    { data: 'balance_after' },
                    { data: 'remark', defaultContent: '' },
                    { data: 'created_by', defaultContent: '' }
                ]
            });
        }
    }).fail(function(){
        $('#spinnerLoading').hide();
        toastr["error"]("Something went wrong", "Failed:");
    });
}

$(function () {
    // Y-m-d is what the history endpoint accepts
    depositHistoryFromPicker = $('#depositHistoryFrom').flatpickr({ dateFormat: "Y-m-d" });
    depositHistoryToPicker = $('#depositHistoryTo').flatpickr({ dateFormat: "Y-m-d" });
    $('#depositHistorySearch').on('click', loadDepositHistory);
});
</script>
    </body>

    </html>