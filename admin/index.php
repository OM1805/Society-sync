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
  <link rel="stylesheet" href="vendors/feather/feather.css">
  <link rel="stylesheet" href="vendors/ti-icons/css/themify-icons.css">
  <link rel="stylesheet" href="vendors/css/vendor.bundle.base.css">
  <!-- endinject -->
  <!-- Plugin css for this page -->
  <link rel="stylesheet" href="vendors/datatables.net-bs4/dataTables.bootstrap4.css">
  <link rel="stylesheet" href="vendors/ti-icons/css/themify-icons.css">
  <link rel="stylesheet" type="text/css" href="js/select.dataTables.min.css">
  <!-- End plugin css for this page -->
  <!-- inject:css -->
  <link rel="stylesheet" href="css/vertical-layout-light/style.css">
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
          <li class="nav-item dropdown">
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
          </li>
          <li class="nav-item nav-profile dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" id="profileDropdown">
              <img src="images/faces/face28.jpg" alt="profile" />
            </a>
            <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="profileDropdown">
              <a class="dropdown-item">
                <i class="ti-settings text-primary"></i>
                Settings
              </a>
              <a class="dropdown-item" href="../login/logout.php">
                <i class="ti-power-off text-primary"></i>
                Logout
              </a>
            </div>
          </li>
          <li class="nav-item nav-settings d-none d-lg-flex">
            <a class="nav-link" href="#">
              <i class="icon-ellipsis"></i>
            </a>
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
      <div class="theme-setting-wrapper">
        <div id="settings-trigger"><i class="ti-settings"></i></div>
        <div id="theme-settings" class="settings-panel">
          <i class="settings-close ti-close"></i>
          <p class="settings-heading">SIDEBAR SKINS</p>
          <div class="sidebar-bg-options selected" id="sidebar-light-theme">
            <div class="img-ss rounded-circle bg-light border mr-3"></div>Light
          </div>
          <div class="sidebar-bg-options" id="sidebar-dark-theme">
            <div class="img-ss rounded-circle bg-dark border mr-3"></div>Dark
          </div>
          <p class="settings-heading mt-2">HEADER SKINS</p>
          <div class="color-tiles mx-0 px-4">
            <div class="tiles success"></div>
            <div class="tiles warning"></div>
            <div class="tiles danger"></div>
            <div class="tiles info"></div>
            <div class="tiles dark"></div>
            <div class="tiles default"></div>
          </div>
        </div>
      </div>
      <div id="right-sidebar" class="settings-panel">
        <i class="settings-close ti-close"></i>
        <!-- <ul class="nav nav-tabs border-top" id="setting-panel" role="tablist">
          <li class="nav-item">
            <a class="nav-link active" id="todo-tab" data-toggle="tab" href="#todo-section" role="tab" aria-controls="todo-section" aria-expanded="true">TO DO LIST</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" id="chats-tab" data-toggle="tab" href="#chats-section" role="tab" aria-controls="chats-section">CHATS</a>
          </li>
        </ul> -->
        <div class="tab-content" id="setting-content">
          <div class="tab-pane fade show active scroll-wrapper" id="todo-section" role="tabpanel" aria-labelledby="todo-section">
            <div class="add-items d-flex px-3 mb-0">
              <form class="form w-100">
                <!-- <div class="form-group d-flex">
                  <input type="text" class="form-control todo-list-input" placeholder="Add To-do">
                  <button type="submit" class="add btn btn-primary todo-list-add-btn" id="add-task">Add</button>
                </div> -->
              </form>
            </div>
            <h4 class="px-3 text-muted mt-5 font-weight-light mb-0">Events</h4>
            <div class="events pt-4 px-3">
              <div class="wrapper d-flex mb-2">
                <i class="ti-control-record text-primary mr-2"></i>
                <span>Feb 11 2018</span>
              </div>
              <p class="mb-0 font-weight-thin text-gray">Creating component page build a js</p>
              <p class="text-gray mb-0">The total number of sessions</p>
            </div>
            <div class="events pt-4 px-3">
              <div class="wrapper d-flex mb-2">
                <i class="ti-control-record text-primary mr-2"></i>
                <span>Feb 7 2018</span>
              </div>
              <p class="mb-0 font-weight-thin text-gray">Meeting with Alisa</p>
              <p class="text-gray mb-0 ">Call Sarah Graves</p>
            </div>
          </div>
        </div>
      </div>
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
              <span class="menu-title">Servent</span>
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
                    <div class="dropdown flex-md-grow-1 flex-xl-grow-0">
                      <!-- <button class="btn btn-sm btn-light bg-white dropdown-toggle" type="button" id="dropdownMenuDate2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                     <i class="mdi mdi-calendar"></i> Today (10 Jan 2021)
                    </button> -->
                      <!-- <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuDate2">
                      <a class="dropdown-item" href="#">January - March</a>
                      <a class="dropdown-item" href="#">March - June</a>
                      <a class="dropdown-item" href="#">June - August</a>
                      <a class="dropdown-item" href="#">August - November</a>
                    </div> -->
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6 grid-margin stretch-card">
              <div class="card tale-bg">
                <div class="card-people mt-auto">
                  <img src="images/dashboard/house gif.gif" alt="people">
                  <div class="weather-info">
                    <div class="d-flex">
                      <!-- <div>
                        <h2 class="mb-0 font-weight-normal"><i class="icon-sun mr-2"></i>31<sup>C</sup></h2>
                      </div> -->
                      <!-- <div class="ml-2">
                        <h4 class="location font-weight-normal">Bangalore</h4>
                        <h6 class="font-weight-normal">India</h6>
                      </div> -->
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- Total Fund -->
            <?php
            $sql = "SELECT SUM(b.amount + CASE WHEN b.status = 'paid' AND b.paid_date IS NOT NULL AND b.paid_date > b.due_date THEN 500 ELSE 0 END) AS total_fund FROM bills b WHERE b.STATUS='paid' AND b.category='Maintenance'";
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
                        <p class="fs-30 mb-2" style="color: azure;"><?php echo $total_amount; ?></p>

                      </div>
                    </a>
                  </div>
                </div>
                <div class="col-md-6 mb-4 stretch-card transparent">
                  <div class="card card-dark-blue">
                    <a href="User.php">
                      <div class="card-body">
                        <p class="mb-4" style="color: azure;">Users</p>
                        <?php
                        $sql = "SELECT COUNT(*) AS total_users FROM user";
                        $result = mysqli_query($conn, $sql);
                        $row = mysqli_fetch_assoc($result);
                        ?>
                        <p class="fs-30 mb-2" style="color: azure;"><?php echo implode($row); ?></p>
                        <p>--</p>
                      </div>
                    </a>
                  </div>
                </div>
              </div>
              <!-- Pending Complaints -->
              <?php
              $sql = "SELECT COUNT(*) AS unresolved_complaints FROM complaints WHERE status IN ('pending', 'in_progress')";
              $result = mysqli_query($conn, $sql);
              $row = mysqli_fetch_assoc($result);
              $unresolved_complaints = $row['unresolved_complaints'];
              ?>
              <div class="row">
                <div class="col-md-6 mb-4 mb-lg-0 stretch-card transparent">
                  <div class="card card-light-blue">
                    <a href="Admin_complain.php">
                      <div class="card-body">
                        <p class="mb-4" style="color: azure;">Pending Complaints</p>
                        <p class="fs-30 mb-2" style="color: azure;"><?php echo $unresolved_complaints; ?></p>
                        <p></p>
                      </div>
                    </a>
                  </div>
                </div>
                <div class="col-md-6 stretch-card transparent">
                  <div class="card card-light-danger">
                    <a href="Admin_event.php">
                      <div class="card-body">
                        <p class="mb-4" style="color: azure;">Events</p>
                        <p class="fs-30 mb-2" style="color: azure;">0</p>
                        <p>-</p>
                      </div>
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- Maintanence Table -->
          <?php
          $sql = "SELECT b.id, b.bill_title, u.name, f.flat_number, f.block_number, b.amount, b.month, b.paid_amount, b.created_at, b.status
          FROM bills AS b
          JOIN flats AS f ON b.flat_id = f.id
          JOIN user AS u ON f.id = u.id
          WHERE b.category = 'maintenance'";
          $result = mysqli_query($conn, $sql);
          ?>
          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <p class="card-title mb-0">Maintanence</p>
                  <div class="table-responsive" style="height: 300px; overflow-y: auto;">
                    <table class="table table-striped table-borderless">
                      <thead>
                        <tr>
                          <th>User</th>
                          <th>Flat_No</th>
                          <th>Block_No </th>
                          <th>Amount</th>
                          <th>Date</th>
                          <th>Status</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        if (mysqli_num_rows($result) > 0) {
                          // output data of each row
                          while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>";
                            echo "<td>" . $row["name"] . "</td>";
                            echo "<td>" . $row["flat_number"] . "</td>";
                            echo "<td>" . $row["block_number"] . "</td>";
                            echo "<td class='font-weight-bold'>" . $row["amount"] . "/-</td>";
                            echo "<td>" . $row["created_at"] . "</td>";
                            echo "<td class='font-weight-medium'><div class='badge badge-" . ($row["status"] == 'paid' ? 'success' : 'danger') . "'>" . ucfirst($row["status"]) . "</div></td>";
                            echo "</tr>";
                          }
                        } else {
                          echo "<tr><td colspan='6'>No results found</td></tr>";
                        }
                        ?>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- Visitor Table -->
          <?php
          $sql = "SELECT v.*, CONCAT(f.flat_number, ' - ', f.block_number) AS flat_block FROM visitors AS v JOIN flats AS f ON v.flat_id = f.id";
          $result = mysqli_query($conn, $sql);
          ?>
          <div class="row">
            <div class="col-md-6 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <p class="card-title mb-0">Visitor</p>
                  <div class="table-responsive">
                    <table class="table table-borderless">
                      <thead>
                        <tr>
                          <th class="pl-0  pb-2 border-bottom">Name</th>
                          <th class="border-bottom pb-2">Flat Number</th>
                          <th class="border-bottom pb-2">Date</th>
                          <th class="border-bottom pb-2">Time</th>
                          <th class="border-bottom pb-2">Phone Number</th>

                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        if (mysqli_num_rows($result) > 0) {
                          // output data of each row
                          while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>";
                            echo "<td class='pl-0'>" . $row["name"] . "</td>";
                            echo "<td>" . $row["flat_block"] . "</td>";
                            echo "<td><p class='mb-0'><span class='font-weight-bold mr-2'>" . date('d/m/y', strtotime($row["in_datetime"])) . "</td>";
                            echo "<td class='text-muted'>" . date('h:i a', strtotime($row["in_datetime"])) . "</td>";
                            echo "<td class='text-muted'>" . $row["phone"] . "</td>";
                            echo "</tr>";
                          }
                        } else {
                          echo "<tr><td colspan='5'>No visitors found</td></tr>";
                        }
                        ?>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
            <?php $sql = "SELECT c.id, u.name, f.flat_number, f.block_number, c.description, c.status, c.created_at
        FROM complaints AS c
        JOIN user AS u ON c.user_id = u.id
        JOIN flats AS f ON c.flat_id = f.id
        WHERE c.status IN ('pending', 'in_progress')";
            $result = mysqli_query($conn, $sql);
            ?>
            <div class="col-md-6 grid-margin stretch-card">
              <div class="card">
                <a href="Admin_complain.php">
                  <div class="card-body">
                    <p class="card-title">Complaints</p>
                    <ul class="icon-data-list">
                      <?php
                      if (mysqli_num_rows($result) > 0) {
                        // output data of each row
                        while ($row = mysqli_fetch_assoc($result)) {
                          echo "<li>";
                          echo "<div class='d-flex'>";
                          echo "<img src='images/faces/face1.jpg' alt='user'>";
                          echo "<div>";
                          echo "<p class='text-info mb-1' style='color:rgb(27, 64, 120)'>" . $row["name"] . "</p>";
                          echo "<p class='mb-0' style='color:rgb(27, 64, 120)'>" . $row["description"] . "</p>";
                          echo "<small style='color:rgb(27, 64, 120)'>" . date('h:i a', strtotime($row["created_at"])) . "</small>";
                          echo "</div>";
                          echo "</div>";
                          echo "</li>";
                        }
                      } else {
                        echo "<li>No complaints found</li>";
                      }
                      ?>
                    </ul>
                  </div>
                </a>
              </div>
            </div>
          </div>
          <!-- User Table PHP -->
          <?php
          $sql = "SELECT u.id, u.name, u.email, CONCAT(f.flat_number, ' - ', f.block_number) AS flat_block FROM user AS u JOIN flats AS f ON u.id = f.id WHERE u.role='user'";
          $result = $conn->query($sql);
          ?>
          <div class="col-lg-12 grid-margin stretch-card">
            <div class="card">
              <div class="card-body">
                <h4 class="card-title">User</h4>

                <div class="table-responsive" style="height: 300px; overflow-y: auto;">
                  <table class="table table-striped">
                    <thead>
                      <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Flat_No</th>
                        <!-- <th></th> -->
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      if ($result->num_rows > 0) {
                        // output data of each row
                        while ($row = $result->fetch_assoc()) {
                          echo "<tr>";
                          echo "<td class='py-1'>" . $row["name"] . "</td>";
                          echo "<td>" . $row["email"] . "</td>";
                          echo "<td>" . $row["flat_block"] . "</td>";
                          // echo "<td>" . $row["contact"] . "</td>";
                          echo "</tr>";
                        }
                      } else {
                        echo "<tr><td colspan='4'>No users found</td></tr>";
                      }
                      ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- Email Configuration Section -->
        <?php
        $email_sql = "SELECT * FROM email_settings LIMIT 1";
        $email_result = mysqli_query($conn, $email_sql);
        $email_settings = mysqli_fetch_assoc($email_result);
        ?>
        <div class="row">
          <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
              <div class="card-body">
                <h4 class="card-title">Email Configuration (Resend)</h4>
                <p class="card-description">Configure the verified sender details for your domain.</p>
                <form class="forms-sample" action="action_update_sender.php" method="POST">
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="sender_email">Sender Email (Must be verified in Resend)</label>
                        <input type="email" class="form-control" id="sender_email" name="sender_email" 
                               value="<?php echo htmlspecialchars($email_settings['sender_email'] ?? ''); ?>" 
                               placeholder="e.g. support@yourdomain.com">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="sender_name">Sender Name</label>
                        <input type="text" class="form-control" id="sender_name" name="sender_name" 
                               value="<?php echo htmlspecialchars($email_settings['sender_name'] ?? 'Society Sync Support'); ?>" 
                               placeholder="e.g. Society Sync Support">
                      </div>
                    </div>
                  </div>
                  <button type="submit" class="btn btn-primary mr-2">Update Email Settings</button>
                </form>
              </div>
            </div>
          </div>
        </div>
        <!-- main-panel ends -->
      </div>
      <!-- page-body-wrapper ends -->
    </div>
    <!-- container-scroller -->

    <!-- plugins:js -->
    <script src="vendors/js/vendor.bundle.base.js"></script>
    <!-- endinject -->
    <!-- Plugin js for this page -->
    <script src="vendors/chart.js/Chart.min.js"></script>
    <script src="vendors/datatables.net/jquery.dataTables.js"></script>
    <script src="vendors/datatables.net-bs4/dataTables.bootstrap4.js"></script>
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