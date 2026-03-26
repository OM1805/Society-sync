<?php
include("../database/connection.php");
include("../session/session_start.php");
include("../session/session_check.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Society Sync</title>
  <!-- plugins:css -->
  <link rel="stylesheet" href="../vendors/feather/feather.css">
  <link rel="stylesheet" href="../vendors/ti-icons/css/themify-icons.css">
  <link rel="stylesheet" href="../vendors/css/vendor.bundle.base.css">
  <link rel="stylesheet" href="../vendors/datatables.net-bs4/dataTables.bootstrap4.css">
  <link rel="stylesheet" href="../vendors/ti-icons/css/themify-icons.css">
  <link rel="stylesheet" type="text/css" href="js/select.dataTables.min.css">
  <!-- End plugin css for this page -->
  <!-- inject:css -->
  <link rel="stylesheet" href="css/vertical-layout-light/style.css">
  <style>
    .status-paid {
      background-color: #d4edda !important;
      color: #155724 !important;
    }
    .status-unpaid {
      background-color: #f8d7da !important;
      color: #721c24 !important;
    }
    .penalty-row {
      background-color: #fff3cd !important;
      color: #856404 !important;
    }
    .status-dropdown {
      font-weight: 700;
      width: 100px !important;
      max-width: 100px !important;
      min-width: 80px !important;
      padding: 3px 6px !important;
      font-size: 12px !important;
      text-align: center;
      border-radius: 4px !important;
    }
    .status-dropdown option {
      font-size: 12px !important;
    }
    td .status-dropdown {
      display: inline-block !important;
    }
  </style>
  </style>
</head>

<body>
  <div class="container-scroller">
    <!-- partial:partials/_navbar.html -->
    <nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
      <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
        <a class="navbar-brand brand-logo mr-5" href="index.php"><img src="../img/synclogo.png" class="mr-2" alt="logo" /></a>
        <a class="navbar-brand brand-logo-mini" href="index.php"><img src="../img/earthsoc.jpg" alt="logo" /></a>
      </div>
      <div class="navbar-menu-wrapper d-flex align-items-center justify-content-end">
        <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
          <span class="icon-menu"></span>
        </button>
        <ul class="navbar-nav mr-lg-2">
          <li class="nav-item nav-search d-none d-lg-block">
            <div class="input-group">
              <div class="input-group-prepend hover-cursor" id="navbar-search-icon">
                <span class="input-group-text" id="search">
                  <i class="icon-search"></i>
                </span>
              </div>
              <input type="text" class="form-control" id="navbar-search-input" placeholder="Search now" aria-label="search" aria-describedby="search">
            </div>
          </li>
        </ul>
        <ul class="navbar-nav navbar-nav-right">
          <!-- <li class="nav-item dropdown">
            <a class="nav-link count-indicator dropdown-toggle" id="notificationDropdown" href="#" data-toggle="dropdown">
              <i class="icon-bell mx-0"></i>
              <span class="count"></span>
            </a>
            <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list" aria-labelledby="notificationDropdown">
              <p class="mb-0 font-weight-normal float-left dropdown-header">Notifications</p>
              <a class="dropdown-item preview-item">
                <div class="preview-thumbnail">
                  <div class="preview-icon bg-success">
                    <i class="ti-info-alt mx-0"></i>
                  </div>
                </div>
                <div class="preview-item-content">
                  <h6 class="preview-subject font-weight-normal">Application Error</h6>
                  <p class="font-weight-light small-text mb-0 text-muted">
                    Just now
                  </p>
                </div>
              </a>
              <a class="dropdown-item preview-item">
                <div class="preview-thumbnail">
                  <div class="preview-icon bg-warning">
                    <i class="ti-settings mx-0"></i>
                  </div>
                </div>
                <div class="preview-item-content">
                  <h6 class="preview-subject font-weight-normal">Settings</h6>
                  <p class="font-weight-light small-text mb-0 text-muted">
                    Private message
                  </p>
                </div>
              </a>
              <a class="dropdown-item preview-item">
                <div class="preview-thumbnail">
                  <div class="preview-icon bg-info">
                    <i class="ti-user mx-0"></i>
                  </div>
                </div>
                <div class="preview-item-content">
                  <h6 class="preview-subject font-weight-normal">New user registration</h6>
                  <p class="font-weight-light small-text mb-0 text-muted">
                    2 days ago
                  </p>
                </div>
              </a>
            </div>
          </li> -->
          <li class="nav-item nav-profile dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" id="profileDropdown">
              <img src="images/faces/face28.jpg" alt="profile" />
            </a>
            <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="profileDropdown">
             
              <a class="dropdown-item" href="../login/logout.php">
                <i class="ti-power-off text-primary"></i>
                Logout
              </a>
            </div>
          </li>
          
        </ul>
        <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
          <span class="icon-menu"></span>
        </button>
      </div>
    </nav>
    <!-- partial -->
    <div class="container-fluid page-body-wrapper">
      <!-- partial:partials/_settings-panel.html -->
      
     
      <!-- partial -->
      <!-- partial:partials/_sidebar.html -->
      <nav class="sidebar sidebar-offcanvas" id="sidebar">
        <ul class="nav">
          <li class="nav-item">
            <a class="nav-link" href="index.php">
              <i class="icon-grid menu-icon"></i>
              <span class="menu-title">Dashboard</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="User.php">
              <i class="icon-grid menu-icon"></i>
              <span class="menu-title">User</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="Admin_Maintanence.php">
              <i class="icon-grid menu-icon"></i>
              <span class="menu-title">Maintanence</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="Admin_expense.php">
              <i class="icon-grid menu-icon"></i>
              <span class="menu-title">Expenses</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="Admin_visitor.php">
              <i class="icon-grid menu-icon"></i>
              <span class="menu-title">Visitor</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="Admin_complain.php">
              <i class="icon-grid menu-icon"></i>
              <span class="menu-title">Complaint</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="Admin_event.php">
              <i class="icon-grid menu-icon"></i>
              <span class="menu-title">Event</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="Admin_servent.php">
              <i class="icon-grid menu-icon"></i>
              <span class="menu-title">Servant</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="Admin_vote.php">
              <i class="icon-grid menu-icon"></i>
              <span class="menu-title">Voting Pole</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="Admin_notice.php">
              <i class="icon-grid menu-icon"></i>
              <span class="menu-title">Notice</span>
            </a>
          </li>
        </ul>
      </nav>
      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
          <div class="row">
            <div class="col-md-12 grid-margin">
              <div class="row">
                <div class="col-12 col-xl-8 mb-4 mb-xl-0">
                  <?php
                  $sql = "SELECT * FROM user WHERE email = '$_SESSION[username]'";
                  $result = mysqli_query($conn, $sql);
                  $row = mysqli_fetch_assoc($result);
                  ?>
                  <h3 class="font-weight-bold">Welcome <?php echo $row['name']; ?></h3>
                  <h6 class="font-weight-normal mb-0">You have connect with <span style="color: saddlebrown;">Society Sync</span></h6>
                </div>

                <div class="col-12 col-xl-4">
                  <div class="justify-content-end d-flex">

                  </div>
                </div>
              </div>

            </div>
          </div>
          <!-- Total Funds and Expenses -->
          <?php
          $sql = "SELECT SUM(b.amount + CASE WHEN b.status = 'paid' AND b.paid_date IS NOT NULL AND b.paid_date > b.due_date THEN 500 ELSE 0 END) AS total_fund 
          FROM bills b WHERE b.status='paid' AND b.category='Maintenance'";
          $result = mysqli_query($conn, $sql);
          $row = mysqli_fetch_assoc($result);
          $total_amount = $row['total_fund'];
          ?>
          <div class="col-md-6 grid-margin transparent">
            <div class="row">
              <div class="col-md-6 mb-4 stretch-card transparent">
                <div class="card card-tale">
                  <a href="Admin_Maintanence.php">
                    <div class="card-body">
                      <p class="mb-4" style="color: azure;">Fund</p>
                      <p class="fs-30 mb-2" style="color: azure;">₹<?php echo $total_amount; ?></p>
                      <p style="color: azure;">Total Fund</p>
                    </div>
                  </a>
                </div>
              </div>

              <?php
              $sql = "SELECT SUM(amount) AS total_expense FROM expenses WHERE MONTH(date) = MONTH(CURRENT_DATE()) AND YEAR(date) = YEAR(CURRENT_DATE())";
              $result = mysqli_query($conn, $sql);
              $row = mysqli_fetch_assoc($result);
              $total_expense = $row['total_expense'];
              ?>

              <div class="col-md-6 mb-4 stretch-card transparent">
                <div class="card card-dark-blue">
                  <a href="Admin_expense.php">
                    <div class="card-body">
                      <p class="mb-4" style="color: azure;">Expenses</p>
                      <p class="fs-30 mb-2" style="color: azure;">₹<?php echo $total_expense ? $total_expense : '0'; ?></p>
                      </p>
                      <small style="color: azure;">Total expenses of ths month</small>

                    </div>
                  </a>
                </div>
              </div>
              <div class="col-md-6 mb-4 stretch-card transparent">
                <div class="card card-light-danger">
                  <a href="Admin_expense.php">
                    <div class="card-body">
                      <a href="example.pdf" download="example.pdf">
                        <p class="mb-4" style="color: rgb(252, 255, 240);">Download</p>
                        <p class="fs-30 mb-2" style="color: rgb(252, 255, 240);"></p>
                        <small style="color: rgb(252, 255, 240);"></small>
                      </a>
                    </div>
                  </a>
                </div>
              </div>

            </div>
          </div>
          <!-- Maintanence Table -->
          <?php
          // Get the due date for maintenance bills
          $due_date_sql = "SELECT due_date FROM bills WHERE category = 'Maintenance' LIMIT 1";
          $due_date_result = mysqli_query($conn, $due_date_sql);
          $due_date_row = mysqli_fetch_assoc($due_date_result);
          $current_due_date = $due_date_row ? $due_date_row['due_date'] : 'Not Set';
          ?>
          <div class="row">
            <div class="col-md-12">
              <div class="alert alert-primary">
                <strong>Current Due Date for Maintenance Bills:</strong> <?php echo $current_due_date; ?>
              </div>
            </div>
          </div>
          <?php
          $sql = "SELECT b.*, 
                         IFNULL(u.name, u_alt.name) AS name, 
                         IFNULL(u.email, u_alt.email) AS email,
                         IFNULL(CONCAT(f.block_number, '-', f.flat_number), 'Manual/No Flat') AS flat_block,
                         DATE(b.due_date) AS due_date
                  FROM bills b
                  LEFT JOIN user u ON b.user_id = u.id
                  LEFT JOIN flats f ON b.flat_id = f.id
                  LEFT JOIN allotments a ON f.id = a.flat_id
                  LEFT JOIN user u_alt ON a.user_id = u_alt.id
                  WHERE b.category = 'Maintenance'";
          $result = mysqli_query($conn, $sql);
          // Calculate total penalties
          $penalty_count = 0;
          $total_penalty_amount = 0;
          if (mysqli_num_rows($result) > 0) {
            mysqli_data_seek($result, 0); // Reset pointer
            while ($row = mysqli_fetch_assoc($result)) {
              $status = strtolower(trim($row['status']));
              if ($status === 'paid' && $row['paid_date'] && $row['due_date']) {
                if (strtotime($row['paid_date']) > strtotime($row['due_date'])) {
                  $penalty_count++;
                  $total_penalty_amount += 500;
                }
              }
            }
            mysqli_data_seek($result, 0); // Reset again for the loop
          }
          ?>
          <div class="row">
            <div class="col-md-12">
              <div class="alert alert-info">
                <strong>Total Penalties:</strong> <?php echo $penalty_count; ?> late payments (₹<?php echo $total_penalty_amount; ?> total penalty amount).
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <p class="card-title mb-0">Maintenance Management</p>
                  <div class="mb-3">
                    <a href="add_maintanence.php"><button type="button" class="btn btn-success">Add Payee</button></a>
                    <button type="button" class="btn btn-warning" id="set-due-date">Set Due Date</button>
                    <button type="button" class="btn btn-secondary" id="filter-late">Show Only Late Payments</button>
                    <button type="button" class="btn btn-secondary" id="show-all">Show All</button>
                  </div>
                  <div class="table-responsive">
                    <table class="table table-striped table-borderless" id="maintenance-table">
                      <thead>
                        <tr>
                          <th>Flat No</th>
                          <th>Owner Name</th>
                          <th>Email</th>
                          <th>Bill Amount</th>
                          <th>Claimed Amt</th>
                          <th>Method</th>
                          <th>Due Date</th>
                          <th>Payment Date</th>
                          <th>Penalty</th>
                          <th>Actions</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        if (mysqli_num_rows($result) > 0) {
                          // output data of each row
                          while ($row = mysqli_fetch_assoc($result)) {
                            $status = strtolower(trim($row['status']));
                            $penalty = 'No Penalty';
                            $rowClass = ($status === 'paid') ? 'status-paid' : 'status-unpaid';
                            $penalty_amount = 0;
                            
                            if ($status === 'paid' && $row['paid_date'] && $row['due_date']) {
                              if (strtotime($row['paid_date']) > strtotime($row['due_date'])) {
                                $penalty = 'Penalty Applied';
                                $rowClass = 'penalty-row';
                                $penalty_amount = 500;
                              }
                            } else if ($status === 'unpaid' && $row['due_date']) {
                              if (time() > strtotime($row['due_date'])) {
                                $penalty = 'Penalty Applied (Late)';
                                $rowClass = 'penalty-row';
                                $penalty_amount = 500;
                              }
                            }
                            
                            echo "<tr class='" . $rowClass . "'>";
                            echo "<td>" . ($row["flat_block"] ?? 'N/A') . "</td>";
                            echo "<td>" . ($row["name"] ?? 'N/A') . "</td>";
                            echo "<td>" . ($row["email"] ?? 'N/A') . "</td>";
                            echo "<td>₹" . ($row["amount"] ?? '0') . "</td>";
                            echo "<td>₹" . ($row["paid_amount"] ?? '0') . "</td>";
                            echo "<td>" . ($row["payment_method"] ?? '-') . "</td>";
                            echo "<td>" . ($row["due_date"] ?? '-') . "</td>";
                            echo "<td>" . ($row["paid_date"] ?? '-') . "</td>";
                            echo "<td title='Penalty applied if payment date is after due date'>" . $penalty_amount . "</td>";
                            echo "<td>";
                            echo "<select  class='form-control status-dropdown" . ($status === 'paid' ? ' status-paid' : ' status-unpaid') . "' data-bill-id='" . $row["id"] . "'>";
                            echo "<option value='paid'" . ($status == 'paid' ? ' selected' : '') . ">Paid</option>";
                            echo "<option value='unpaid'" . ($status == 'unpaid' ? ' selected' : '') . ">Unpaid</option>";
                            echo "</select>";
                            if ($status === 'paid') {
                              echo " <a href='../pdf maker/generate_maintenance_receipt.php?bill_id=" . $row["id"] . "' target='_blank' class='btn btn-info btn-sm'>Download Receipt</a>";
                            }
                            echo " <button type='button' class='btn btn-danger btn-sm delete-bill' data-bill-id='" . $row["id"] . "'>Delete</button>";
                            echo "</td>";
                            echo "</tr>";
                          }
                        } else {
                          echo "<tr><td colspan='10'>No results found</td></tr>";
                        }
                        ?>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>

          </div>


          <!-- partial -->
        </div>
        <!-- main-panel ends -->
      </div>
      <!-- page-body-wrapper ends -->
    </div>
    <!-- container-scroller -->

    <!-- plugins:js -->
    <script src="../vendors/js/vendor.bundle.base.js"></script>
    <script src="../vendors/chart.js/Chart.min.js"></script>
    <script src="../vendors/datatables.net/jquery.dataTables.js"></script>
    <script src="../vendors/datatables.net-bs4/dataTables.bootstrap4.js"></script>
    <script src="js/dataTables.select.min.js"></script>

    <!-- End plugin js for this page -->
    <!-- inject:js -->
    <script src="js/off-canvas.js"></script>
    <script src="js/hoverable-collapse.js"></script>
    <script src="js/template.js"></script>
    <script src="js/settings.js"></script>
    <script src="js/todolist.js"></script>
    <!-- endinject -->
    <!-- Custom js for this page-->
    <script src="js/dashboard.js"></script>
    <script src="js/Chart.roundedBarCharts.js"></script>
    <!-- End custom js for this page-->
    <script>
    $(document).ready(function() {
        $(document).on('change', '.status-dropdown', function() {
            var $select = $(this);
            var billId = $select.data('bill-id');
            var newStatus = $select.val();
            var $row = $select.closest('tr');

            // immediate color update
            $row.removeClass('status-paid status-unpaid penalty-row').addClass(newStatus === 'paid' ? 'status-paid' : 'status-unpaid');
            $select.removeClass('status-paid status-unpaid').addClass(newStatus === 'paid' ? 'status-paid' : 'status-unpaid');

            $.ajax({
                url: 'update_status.php',
                type: 'POST',
                data: {
                    bill_id: billId,
                    status: newStatus
                },
                success: function(response) {
                    var result = JSON.parse(response);
                    if (result.success) {
                        console.log('Status updated successfully');
                        location.reload(); // Reload to update penalty
                    } else {
                        alert('Error: ' + result.message);
                        // revert color to previous value on failure
                        var oldStatus = (newStatus === 'paid') ? 'unpaid' : 'paid';
                        $select.val(oldStatus);
                        $row.removeClass('status-paid status-unpaid penalty-row').addClass(oldStatus === 'paid' ? 'status-paid' : 'status-unpaid');
                        $select.removeClass('status-paid status-unpaid').addClass(oldStatus === 'paid' ? 'status-paid' : 'status-unpaid');
                    }
                },
                error: function() {
                    alert('An error occurred while updating the status');
                    var oldStatus = (newStatus === 'paid') ? 'unpaid' : 'paid';
                    $select.val(oldStatus);
                    $row.removeClass('status-paid status-unpaid penalty-row').addClass(oldStatus === 'paid' ? 'status-paid' : 'status-unpaid');
                    $select.removeClass('status-paid status-unpaid').addClass(oldStatus === 'paid' ? 'status-paid' : 'status-unpaid');
                }
            });
        });

        $('#set-due-date').click(function() {
            var dueDate = prompt('Enter Due Date (YYYY-MM-DD):', new Date().getFullYear() + '-12-05');
            if (dueDate) {
                $.ajax({
                    url: 'set_due_date.php',
                    type: 'POST',
                    data: {
                        due_date: dueDate
                    },
                    success: function(response) {
                        var result = JSON.parse(response);
                        if (result.success) {
                            alert('Due dates updated successfully');
                            location.reload();
                        } else {
                            alert('Error: ' + result.message);
                        }
                    },
                    error: function() {
                        alert('An error occurred while updating due dates');
                    }
                });
            }
        });

        $('#filter-late').click(function() {
            $('#maintenance-table tbody tr').each(function() {
                if ($(this).hasClass('penalty-row')) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        });

        $('#show-all').click(function() {
            $('#maintenance-table tbody tr').show();
        });

        $(document).on('click', '.delete-bill', function() {
            var billId = $(this).data('bill-id');
            var $row = $(this).closest('tr');
            if (confirm('Are you sure you want to delete this bill?')) {
                $.ajax({
                    url: 'delete_bill.php',
                    type: 'POST',
                    data: {
                        bill_id: billId
                    },
                    success: function(response) {
                        var result = JSON.parse(response);
                        if (result.success) {
                            $row.remove();
                            alert('Bill deleted successfully');
                            location.reload(); // To update totals
                        } else {
                            alert('Error: ' + result.message);
                        }
                    },
                    error: function() {
                        alert('An error occurred while deleting the bill');
                    }
                });
            }
        });
    });
    </script>
</body>

</html>