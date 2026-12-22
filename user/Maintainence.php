<?php
include("../database/connection.php");
include("../session/session_start.php");
include("../session/session_check.php");

$userid = $_SESSION['userid'];
$username = "";

// Fetch user name
$u_query = "SELECT name FROM user WHERE id = '$userid'";
$u_res = mysqli_query($conn, $u_query);
if ($u_res && $row = mysqli_fetch_assoc($u_res)) {
    $username = $row['name'];
}

// Fetch bills for this user (either directly via user_id or via flat allotment)
$bills_query = "SELECT b.*, f.flat_number, f.block_number 
                FROM bills b
                LEFT JOIN flats f ON b.flat_id = f.id
                LEFT JOIN allotments a ON f.id = a.flat_id AND a.user_id = '$userid'
                WHERE a.user_id = '$userid' 
                AND b.category = 'Maintenance'
                ORDER BY b.created_at DESC";
$bills_result = mysqli_query($conn, $bills_query);

// Fetch total society funds (all maintenance paid)
$fund_query = "SELECT SUM(amount) as total_fund FROM bills WHERE status='paid' AND category='Maintenance'";
$fund_res = mysqli_query($conn, $fund_query);
$total_fund = 0;
if ($fund_res && $f_row = mysqli_fetch_assoc($fund_res)) {
    $total_fund = $f_row['total_fund'] ?: 0;
}

// Fetch user's total paid maintenance
$user_paid_query = "SELECT SUM(b.amount) as user_paid 
                    FROM bills b
                    JOIN allotments a ON b.flat_id = a.flat_id
                    WHERE a.user_id = '$userid' AND b.status='paid' AND b.category='Maintenance'";
$user_paid_res = mysqli_query($conn, $user_paid_query);

// Also consider payments made via flat if user_id wasn't set on the bill
$user_paid_via_flat_query = "SELECT SUM(b.amount) as user_paid_flat
                             FROM bills b
                             JOIN allotments a ON b.flat_id = a.flat_id
                             WHERE a.user_id = '$userid' AND b.status='paid' AND b.category='Maintenance'";
$user_paid_via_flat_res = mysqli_query($conn, $user_paid_via_flat_query);

$user_total_paid = 0;
if ($user_paid_res && $up_row = mysqli_fetch_assoc($user_paid_res)) {
    $user_total_paid += $up_row['user_paid'] ?: 0;
}
if ($user_paid_via_flat_res && $upf_row = mysqli_fetch_assoc($user_paid_via_flat_res)) {
    $user_total_paid += $upf_row['user_paid_flat'] ?: 0;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Society Sync</title>
  <link rel="stylesheet" href="../vendors/feather/feather.css">
  <link rel="stylesheet" href="../vendors/ti-icons/css/themify-icons.css">
  <link rel="stylesheet" href="../vendors/css/vendor.bundle.base.css">
  <link rel="stylesheet" href="../vendors/datatables.net-bs4/dataTables.bootstrap4.css">
  <link rel="stylesheet" href="css/vertical-layout-light/style.css">
</head>
<body>
  <div class="container-scroller">
    <nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
      <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
        <a class="navbar-brand brand-logo mr-5" href="index.php"><img src="../img/synclogo.png" class="mr-2" alt="logo" /></a>
        <a class="navbar-brand brand-logo-mini" href="index.php"><img src="../img/earthsoc.jpg" alt="logo" /></a>
      </div>
      <div class="navbar-menu-wrapper d-flex align-items-center justify-content-end">
        <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
          <span class="icon-menu"></span>
        </button>
        <ul class="navbar-nav navbar-nav-right">
          <li class="nav-item nav-profile dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" id="profileDropdown">
              <img src="images/faces/face28.jpg" alt="profile"/>
            </a>
            <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="profileDropdown">
              <a href="../login/logout.php" class="dropdown-item">
                <i class="ti-power-off text-primary"></i>
                Logout
              </a>
            </div>
          </li>
        </ul>
      </div>
    </nav>
    <div class="container-fluid page-body-wrapper">
      <nav class="sidebar sidebar-offcanvas" id="sidebar">
        <ul class="nav">
          <li class="nav-item"><a class="nav-link" href="index.php"><i class="icon-grid menu-icon"></i><span class="menu-title">Dashboard</span></a></li>
          <li class="nav-item"><a class="nav-link" href="Complaint.php"><i class="icon-grid menu-icon"></i><span class="menu-title">Add Complaint</span></a></li>
          <li class="nav-item"><a class="nav-link" href="vote.php"><i class="icon-grid menu-icon"></i><span class="menu-title">Vote</span></a></li>
          <li class="nav-item active"><a class="nav-link" href="Maintainence.php"><i class="icon-grid menu-icon"></i><span class="menu-title">Pay Maintainence</span></a></li>
          <li class="nav-item"><a class="nav-link" href="visitors.php"><i class="icon-grid menu-icon"></i><span class="menu-title">View Visitors</span></a></li>
          <li class="nav-item"><a class="nav-link" href="events.php"><i class="icon-grid menu-icon"></i><span class="menu-title">Book Event</span></a></li>
          <li class="nav-item"><a class="nav-link" href="Expences.php"><i class="icon-grid menu-icon"></i><span class="menu-title">Society Expences</span></a></li>
          <li class="nav-item"><a class="nav-link" href="Servent.php"><i class="icon-grid menu-icon"></i><span class="menu-title">Servant Details</span></a></li>
        </ul>
      </nav>
      <div class="main-panel">
        <div class="content-wrapper">
          <div class="row">
            <div class="col-md-12 grid-margin">
              <div class="row">
                <div class="col-12 col-xl-8 mb-4 mb-xl-0">
                  <h3 class="font-weight-bold">Welcome <?php echo $username ?: "Resident"; ?></h3>
                  <h6 class="font-weight-normal mb-0">Manage your maintenance payments here.</h6>
                </div>
                <div class="col-12 col-xl-4 text-right">
                  <button class="btn btn-primary" data-toggle="modal" data-target="#payModal" id="newPayBtn">
                    Pay Maintenance
                  </button>
                </div>
              </div>
            </div>
          </div>
          
          <div class="row">
            <div class="col-md-6 grid-margin transparent">
              <div class="row">
                <div class="col-md-6 mb-4 stretch-card transparent">
                  <div class="card card-tale">
                    <div class="card-body">
                      <p class="mb-4" style="color: azure;" >Total Society Fund</p>
                      <p class="fs-30 mb-2" style="color: azure;">₹<?php echo $total_fund; ?></p>
                    </div>
                  </div>
                </div>
                <div class="col-md-6 mb-4 stretch-card transparent">
                  <div class="card card-dark-blue">
                    <div class="card-body">
                      <p class="mb-4" style="color: azure;">Your Total Paid</p>
                      <p class="fs-30 mb-2" style="color: azure;">₹<?php echo $user_total_paid; ?></p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          
          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <p class="card-title mb-0">Maintenance Bills</p>
                  <div class="table-responsive">
                    <table class="table table-striped table-borderless">
                      <thead>
                        <tr>
                          <th>Bill Title</th>
                          <th>Amount</th>
                          <th>Due Date</th>
                          <th>Month</th>
                          <th>Status</th>
                          <th>Action</th>
                        </tr>  
                      </thead>
                      <tbody>
                        <?php if ($bills_result && mysqli_num_rows($bills_result) > 0): ?>
                          <?php while ($bill = mysqli_fetch_assoc($bills_result)): ?>
                            <tr>
                              <td><?php echo $bill['bill_title']; ?></td>
                              <td class="font-weight-bold">₹<?php echo $bill['amount']; ?></td>
                              <td><?php echo $bill['due_date'] ?: '---'; ?></td>
                              <td><?php echo $bill['month']; ?></td>
                              <td>
                                <div class="badge <?php echo ($bill['status'] == 'paid') ? 'badge-success' : 'badge-danger'; ?>">
                                  <?php echo ucfirst($bill['status']); ?>
                                </div>
                              </td>
                              <td>
                                <?php if ($bill['status'] == 'unpaid'): ?>
                                  <button class="btn btn-primary btn-sm pay-btn" 
                                          data-bill-id="<?php echo $bill['id']; ?>" 
                                          data-amount="<?php echo $bill['amount']; ?>"
                                          data-title="<?php echo $bill['bill_title']; ?>"
                                          data-toggle="modal" data-target="#payModal">
                                    Pay Now
                                  </button>
                                <?php else: ?>
                                  <button class="btn btn-secondary btn-sm" disabled>Paid</button>
                                <?php endif; ?>
                              </td>
                            </tr>
                          <?php endwhile; ?>
                        <?php else: ?>
                          <tr><td colspan="6">No maintenance bills found.</td></tr>
                        <?php endif; ?>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Pay Modal -->
        <div class="modal fade" id="payModal" tabindex="-1" role="dialog" aria-labelledby="payModalLabel" aria-hidden="true">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="payModalLabel">Submit Payment Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <form action="action_pay_maintenance.php" method="POST">
                <input type="hidden" name="bill_id" id="modal-bill-id">
                <div class="modal-body">
                  <p id="bill-info-text">Payment for: <strong id="modal-bill-title">Maintenance</strong></p>
                  <div class="form-group">
                    <label>Amount to Pay</label>
                    <input type="number" name="paid_amount" id="modal-amount" class="form-control" required>
                  </div>
                  <div class="form-group">
                    <label>Payment Method</label>
                    <select name="payment_method" class="form-control" required>
                      <option value="Online">Online</option>
                      <option value="Cash">Cash</option>
                      <option value="Cheque">Cheque</option>
                    </select>
                  </div>
                  <div class="form-group">
                    <label>Payment Date</label>
                    <input type="date" name="paid_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                  </div>
                  <div class="form-group" id="month-group">
                    <label>Month (e.g. March 2024)</label>
                    <input type="text" name="month" class="form-control" value="<?php echo date('F Y'); ?>">
                  </div>
                  <p class="text-muted small">Note: Your payment status will remain "Unpaid" until the administrator verifies and collects the amount.</p>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                  <button type="submit" class="btn btn-primary">Submit Payment</button>
                </div>
              </form>
            </div>
          </div>
        </div>

      </div>
    </div>   
  </div>

  <script src="../vendors/js/vendor.bundle.base.js"></script>
  <script src="../vendors/bootstrap/bootstrap.min.js"></script>
  <script>
    $(document).ready(function() {
      $('.pay-btn').click(function() {
        var billId = $(this).data('bill-id');
        var amount = $(this).data('amount');
        var title = $(this).data('title');
        
        $('#modal-bill-id').val(billId);
        $('#modal-amount').val(amount).attr('readonly', true);
        $('#modal-bill-title').text(title);
        $('#month-group').hide();
      });

      $('#newPayBtn').click(function() {
        $('#modal-bill-id').val('');
        $('#modal-amount').val('').attr('readonly', false);
        $('#modal-bill-title').text('Maintenance (Manual Entry)');
        $('#month-group').show();
      });
    });
  </script>
</body>
</html>

