<?php 
include 'loginQuery/session_start.php';
include 'dbc.php';

$pageTitle = "Table Booking List";
$pageName  = "Table Bookings";
$tableName = "tbl_booking";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title><?= $pageTitle ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php include 'include/header-file.php'; ?>
    <link rel="stylesheet" href="vendor/datatables.net-bs/css/dataTables.bootstrap.min.css" />
    <link rel="stylesheet" href="vendor/sweetalert/lib/sweet-alert.css" />
</head>
<body>

<?php include 'include/header.php'; ?>
<?php include 'include/side-menu.php'; ?>

<div id="wrapper">
    <div class="small-header">
        <div class="hpanel">
            <div class="panel-body">
                <h2 class="font-light m-b-xs"><?= $pageName ?></h2>
                <small><?= $pageTitle ?></small>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="row">
            <div class="col-lg-12">
                <div class="hpanel">
                    <div class="panel-body">
                        <div id="showrecord">
                            <table id="example1" class="table table-striped table-bordered table-hover" width="100%">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Table No</th>
                                        <th>Category</th>
                                        <th>Product</th>
                                        <th>Size</th>
                                        <th>Quantity</th>
                                        <th>Unit Price</th>
                                        <th>Total Price</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $query = "SELECT b.*, 
                                                     c.name AS category_name, 
                                                     p.name AS product_name, 
                                                     p.price_half, 
                                                     p.price_full 
                                              FROM $tableName b
                                              LEFT JOIN tbl_product_category c ON b.category_id = c.id
                                              LEFT JOIN tbl_product p ON b.product_id = p.id
                                              ORDER BY b.id DESC";
                                    
                                    $result = mysqli_query($conn, $query);
                                    $counter = 1;

                                    while ($row = mysqli_fetch_assoc($result)) {
                                        $size = $row['size'];
                                        $quantity = (int)$row['quantity'];
                                        $unit_price = ($size === 'half') ? $row['price_half'] : $row['price_full'];
                                        $total_price = $unit_price * $quantity;
                                        ?>
                                        <tr>
                                            <td><?= $counter++ ?></td>
                                            <td><?= htmlspecialchars($row['table_number']) ?></td>
                                            <td><?= htmlspecialchars($row['category_name']) ?></td>
                                            <td><?= htmlspecialchars($row['product_name']) ?></td>
                                            <td><?= ucfirst($size) ?></td>
                                            <td><?= $quantity ?></td>
                                            <td>₹<?= number_format($unit_price, 2) ?></td>
                                            <td>₹<?= number_format($total_price, 2) ?></td>
                                            <td><?= htmlspecialchars($row['created_at']) ?></td>
                                            <td>
                                                <?php if ($row['is_confirmed'] == 1): ?>
                                                    <span class="badge badge-success">Confirmed</span>
                                                <?php else: ?>
                                                    <button class="btn btn-xs btn-primary confirm-btn" data-id="<?= $row['id'] ?>">Confirm</button>
                                                <?php endif; ?>
                                                 <button type="button" class="btn btn-danger delete-btn"
                                                        data-id="<?= htmlspecialchars($row['id']) ?>"
                                                        data-table-name="<?= htmlspecialchars($tableName) ?>"
                                                        data-image1="<?= htmlspecialchars($imageFilePath) ?>" title="Delete">
                                                        <i class="bx bxs-trash"></i>
                                                    </button>
                                            </td>
                                        </tr>
                                        <?php
                                    } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'include/footer-file.php'; ?>
</div>

<!-- JS Files -->
<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/datatables/media/js/jquery.dataTables.min.js"></script>
<script src="vendor/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
<script src="vendor/sweetalert/lib/sweet-alert.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function () {
        $('#example1').DataTable();

        // Confirm button handler
        $(document).on('click', '.confirm-btn', function () {
            var bookingId = $(this).data('id');

            Swal.fire({
                title: 'Confirm this booking?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, Confirm it',
            }).then((result) => {
                if (result.isConfirmed) {
                    $.post("confirm-booking.php", { id: bookingId }, function (res) {
                        if (res.trim() === 'success') {
                            Swal.fire('Confirmed!', '', 'success').then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire('Error!', 'Something went wrong.', 'error');
                        }
                    });
                }
            });
        });
    });
</script>

</body>
</html>
