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
  <!-- endinject -->
  <link rel="shortcut icon" href="images/favicon.png" />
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
          <!-- Total Funds and Expences -->
          <?php
          $sql = "SELECT SUM(b.amount + CASE WHEN b.status = 'paid' AND b.paid_date > b.due_date THEN 500 ELSE 0 END) AS total_fund
          FROM bills b WHERE b.status='paid' AND b.category='Maintenance'";
          $result = mysqli_query($conn, $sql);
          $row = mysqli_fetch_assoc($result);
          $total_amount = $row['total_fund'];
          
          // Get total expenses
          $sql_total_exp = "SELECT SUM(amount) AS total_expenses FROM expenses";
          $result_total_exp = mysqli_query($conn, $sql_total_exp);
          $row_total_exp = mysqli_fetch_assoc($result_total_exp);
          $total_expenses = $row_total_exp['total_expenses'] ? $row_total_exp['total_expenses'] : 0;
          
          // Calculate remaining fund
          $remaining_fund = $total_amount - $total_expenses;
          ?>
          <div class="col-md-6 grid-margin transparent">
            <div class="row">
              <div class="col-md-6 mb-4 stretch-card transparent">
                <div class="card card-tale">
                  <a href="Admin_Maintanence.php">
                    <div class="card-body">
                      <p class="mb-2" style="color: azure;">Fund Collected</p>
                      <p class="fs-20 mb-4" style="color: azure;">₹<?php echo number_format($total_amount, 2); ?></p>
                      <p class="mb-2" style="color: azure;">Remaining Fund</p>
                      <p class="fs-30" style="color: azure;">₹<?php echo number_format($remaining_fund, 2); ?></p>
                    </div>
                  </a>
                </div>
              </div>
              <div class="col-md-6 mb-4 stretch-card transparent">
                <div class="card card-dark-blue">
                  <a href="Admin_expense.php">
                    <div class="card-body">
                      <p class="mb-4" style="color: azure;">Total Expenses</p>
                      <p class="fs-30 mb-2" style="color: azure;">₹<?php echo number_format($total_expenses, 2); ?></p>
                      <small style="color: azure;">All time expenses</small>
                    </div>
                  </a>
                </div>
              </div>
              <div class="col-md-6 mb-4 stretch-card transparent">
                <div class="card card-light-danger">
                  <a>
                    <div class="card-body">
                      <a id="downloadButton">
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

          <?php $sql = "SELECT * FROM expenses";
          $result = mysqli_query($conn, $sql);
          
          // Get last expense (order by ID DESC to ensure we get the most recently added)
          $sql_last_exp = "SELECT * FROM expenses ORDER BY id DESC LIMIT 1";
          $result_last_exp = mysqli_query($conn, $sql_last_exp);
          $last_expense = mysqli_fetch_assoc($result_last_exp);
          
          // Determine current year based on latest expense date
          if ($last_expense) {
            $current_year = date('Y', strtotime($last_expense['date']));
          } else {
            $current_year = date('Y'); // Default to current year if no expenses
          }
          
          // Calculate current year total expenses (based on latest expense year)
          $sql_current_year = "SELECT SUM(amount) AS current_year_total FROM expenses WHERE YEAR(date) = $current_year";
          $result_current_year = mysqli_query($conn, $sql_current_year);
          $row_current_year = mysqli_fetch_assoc($result_current_year);
          $current_year_total = $row_current_year['current_year_total'] ? $row_current_year['current_year_total'] : 0;
          
          // Calculate previous year total expenses (current year - 1)
          $previous_year = $current_year - 1;
          $sql_previous_year = "SELECT SUM(amount) AS previous_year_total FROM expenses WHERE YEAR(date) = $previous_year";
          $result_previous_year = mysqli_query($conn, $sql_previous_year);
          $row_previous_year = mysqli_fetch_assoc($result_previous_year);
          $previous_year_total = $row_previous_year['previous_year_total'] ? $row_previous_year['previous_year_total'] : 0;
          ?>
          <div class="row">
            <div class="col-md-4">
              <?php if ($last_expense): ?>
              <div class="alert alert-info">
                <strong>Last Expense:</strong><br>
                ₹<?php echo number_format($last_expense['amount'], 2); ?><br>
                <small><?php echo $last_expense['description']; ?> (<?php echo $last_expense['date']; ?>)</small>
              </div>
              <?php else: ?>
              <div class="alert alert-warning">
                <strong>No expenses recorded yet</strong>
              </div>
              <?php endif; ?>
            </div>
            <div class="col-md-4">
              <div class="alert alert-success">
                <strong>Current Year (<?php echo $current_year; ?>) Total:</strong><br>
                ₹<?php echo number_format($current_year_total, 2); ?>
              </div>
            </div>
            <div class="col-md-4">
              <div class="alert alert-secondary">
                <strong>Previous Year (<?php echo $previous_year; ?>) Total:</strong><br>
                ₹<?php echo number_format($previous_year_total, 2); ?>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title"> Total Expenses</h4>
                  <p class="card-description">
                    <a href="add_expense.php"><button type="button" class="btn btn-success">Add</button></a>
                  </p>
                  <div class="table-responsive pt-3">
                    <table class="table table-striped table-bordered">
                      <thead>
                        <tr>


                          <th>
                            #
                          </th>
                          <th>
                            Date
                          </th>
                          <th>
                            Description
                          </th>
                          <th>
                            Amount
                          </th>
                          <th>
                            Payment Method
                          </th>
                          <th>
                            Payee Details
                          </th>
                          <th>
                            Total
                          </th>
                          <th>
                            Action
                          </th>


                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        if (mysqli_num_rows($result) > 0) {
                          $running_total = 0; // Initialize running total
                          // output data of each row
                          while ($row = mysqli_fetch_assoc($result)) {
                            $running_total += $row["amount"]; // Add current amount to running total
                            echo "<tr>";
                            echo "<td>" . $row["id"] . "</td>";
                            echo "<td>" . $row["date"] . "</td>";
                            echo "<td>" . $row["description"] . "</td>";
                            echo "<td>₹" . $row["amount"] . "</td>";
                            echo "<td>" . $row["payment_method"] . "</td>";
                            echo "<td>" . $row["payee"] . "</td>";
                            echo "<td>₹" . number_format($running_total, 2) . "</td>";
                            echo "<td><button class='btn btn-danger btn-sm' onclick='deleteExpense(" . $row["id"] . ")'>Delete</button></td>";
                            echo "</tr>";
                          }
                        } else {
                          echo "<tr><td colspan='8'>No expenses found</td></tr>";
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


        <!-- partial -->
      </div>
      <!-- main-panel ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>
  <!-- container-scroller -->
  <script>
    document.getElementById('downloadButton').addEventListener('click', function() {
      window.location.href = '../pdf maker/generate_expenses_pdf.php';
    });

    function deleteExpense(id) {
      if (confirm('Are you sure you want to delete this expense?')) {
        fetch('delete_expense.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
          },
          body: 'id=' + id
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            alert('Expense deleted successfully');
            location.reload();
          } else {
            alert('Error: ' + data.message);
          }
        })
        .catch(error => {
          console.error('Error:', error);
          alert('An error occurred while deleting the expense');
        });
      }
    }
  </script>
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
</body>

</html>