<?php
include("../database/connection.php");
include("../session/session_start.php");
include("../session/session_check.php");

$userid = isset($_SESSION['userid']) ? intval($_SESSION['userid']) : 0;
$email = isset($_SESSION['username']) ? mysqli_real_escape_string($conn, $_SESSION['username']) : '';

$user_name = 'User';
$flat_number = '';
$block_number = '';
$flat_id = 0;

if ($userid > 0 || !empty($email)) {
    $user_query = "SELECT u.id, u.name, a.flat_id, f.flat_number, f.block_number 
                   FROM user u 
                   LEFT JOIN allotments a ON u.id = a.user_id 
                   LEFT JOIN flats f ON a.flat_id = f.id 
                   WHERE u.id = '$userid' OR u.email = '$email' OR u.name = '$email' LIMIT 1";
    $user_result = mysqli_query($conn, $user_query);
    if ($user_result && mysqli_num_rows($user_result) > 0) {
        $user_data = mysqli_fetch_assoc($user_result);
        $userid = intval($user_data['id']);
        $user_name = $user_data['name'] ?: $user_name;
        $flat_id = intval($user_data['flat_id']);
        $flat_number = $user_data['flat_number'] ?: '';
        $block_number = $user_data['block_number'] ?: '';
    }
}

$visitor_count = 0;
$booked_events_count = 0;
$recent_visitors = [];
$servants = [];

if ($flat_id > 0) {
    $visitor_count_query = "SELECT COUNT(*) AS count FROM visitors WHERE flat_id = '$flat_id'";
    $visitor_count_result = mysqli_query($conn, $visitor_count_query);
    if ($visitor_count_result) {
        $visitor_count = intval(mysqli_fetch_assoc($visitor_count_result)['count']);
    }

    $booked_events_query = "SELECT COUNT(*) AS count FROM events WHERE flat_id = '$flat_id'";
    $booked_events_result = mysqli_query($conn, $booked_events_query);
    if ($booked_events_result) {
        $booked_events_count = intval(mysqli_fetch_assoc($booked_events_result)['count']);
    }

    $visitor_list_query = "SELECT name, phone, in_datetime, is_in_out FROM visitors WHERE flat_id = '$flat_id' ORDER BY in_datetime DESC LIMIT 5";
    $visitor_list_result = mysqli_query($conn, $visitor_list_query);
    if ($visitor_list_result) {
        while ($row = mysqli_fetch_assoc($visitor_list_result)) {
            $recent_visitors[] = $row;
        }
    }
}

$servant_query = "SELECT name, address, age, amount, contact FROM servants ORDER BY id DESC LIMIT 5";
$servant_result = mysqli_query($conn, $servant_query);
if ($servant_result) {
    while ($row = mysqli_fetch_assoc($servant_result)) {
        $servants[] = $row;
    }
}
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
  <link rel="shortcut icon" href="images/logo/earthsoc.jpg" />
</head>

<body>
  <div class="container-scroller">
    <!-- partial:partials/_navbar.html -->
    <nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
      <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
        <a class="navbar-brand brand-logo mr-5" href="index.php"><img src="images\logo\synclogo.jpg" class="mr-2" alt="logo" /></a>
        <a class="navbar-brand brand-logo-mini" href="index.php"><img src="images\logo\earthsoc.jpg" alt="logo" /></a>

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
              <a href="edit profile.html" class="dropdown-item">
                <i class="ti-settings text-primary"></i>
                Settings
              </a>
              <a class="dropdown-item">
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
        <div class="tab-content" id="setting-content">
          <div class="tab-pane fade show active scroll-wrapper" id="todo-section" role="tabpanel" aria-labelledby="todo-section">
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
          <!-- chat tab ends -->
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
            <a class="nav-link" href="Complaint.php">
              <i class="icon-grid menu-icon"></i>
              <span class="menu-title">Add Complaint</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="vote.php">
              <i class="icon-grid menu-icon"></i>
              <span class="menu-title">Vote</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="Maintainence.php">
              <i class="icon-grid menu-icon"></i>
              <span class="menu-title">Pay Maintainence</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="visitors.php">
              <i class="icon-grid menu-icon"></i>
              <span class="menu-title">View Visitors</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="events.php">
              <i class="icon-grid menu-icon"></i>
              <span class="menu-title">Book Event</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="Expences.php">
              <i class="icon-grid menu-icon"></i>
              <span class="menu-title">Society Expences</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="Servent.php">
              <i class="icon-grid menu-icon"></i>
              <span class="menu-title">Servent Details</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="first tanent.php">
              <i class="icon-grid menu-icon"></i>
              <span class="menu-title">Tenant</span>
            </a>
          </li>
        </ul>
      </nav>
      <!-- partial -->
      <?php
      if (isset($_SESSION['email'])) { // Check if the session variable is set
        $email = $_SESSION['email'];
        $sql = "SELECT * FROM user WHERE email = '$email'"; // Add the missing single quote
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
          // output data of each row
          while ($row = $result->fetch_assoc()) {
            $username = $row["name"];
          }
        } else {
          echo "No user found";
        }
      }
      ?>
      <div class="main-panel">
        <div class="content-wrapper">
          <div class="row">
            <div class="col-md-12 grid-margin">
              <div class="row">
                <div class="col-12 col-xl-8 mb-4 mb-xl-0">
                  <h3 class="font-weight-bold">Welcome <?php echo isset($username) ? $username : 'Guest'; ?></h3>
                  <h6 class="font-weight-normal mb-0">Login id</h6>
                </div>
                <div class="col-12 col-xl-4">
                  <div class="justify-content-end d-flex">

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
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-6 grid-margin transparent">
              <div class="row">
                <div class="col-md-6 mb-4 stretch-card transparent">
                  <div class="card card-tale">
                    <a href="Maintainence.php">
                      <div class="card-body">
                        <p class="mb-4" style="color: azure;">Pay Maintanence</p>
                        <p class="fs-30 mb-2">---</p>
                    
                      </div>
                    </a>
                  </div>
                </div>
                <div class="col-md-6 mb-4 stretch-card transparent">
                  <div class="card card-dark-blue">
                    <div class="card-body">
                      <p class="mb-4">Visitors</p>
                      <p class="fs-30 mb-2"><?php echo htmlspecialchars($visitor_count); ?></p>
                      <p><?php echo htmlspecialchars($flat_number . ($block_number ? ' - ' . $block_number : '')); ?></p>
                    </div>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-md-6 mb-4 mb-lg-0 stretch-card transparent">
                  <div class="card card-light-blue">

                    <div class="card-body">
                      <p class="mb-4">Book Events</p>
                      <p class="fs-30 mb-2"><?php echo htmlspecialchars($booked_events_count); ?></p>
                      <p>Latest bookings for your flat</p>
                    </div>
                  </div>
                </div>
                <div class="col-md-6 stretch-card transparent">

                  <div class="card card-light-danger">
                    <a href="path/to/your/file.zip" download="filename.zip">
                      <div class="card-body">

                        <p class="fs-30 mb-2" style="color: azure;">
                        <h4 style="color: azure;">Download</h4>
                        </p>
                        <p style="color: azure;">
                          --- </p>



                      </div>
                    </a>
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
                  <p class="card-title mb-0">Notice Board</p>
                  <div class="table-responsive">
                    <table class="table table-striped table-borderless">
                      <thead>
                        <tr>
                          <th>Title</th>
                          <th>Description</th>
                          <th>Date</th>
                          <th>Published By</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        $notice_sql = "SELECT * FROM notices ORDER BY id DESC LIMIT 5";
                        $notice_result = mysqli_query($conn, $notice_sql);
                        if ($notice_result && mysqli_num_rows($notice_result) > 0) {
                          while ($notice = mysqli_fetch_assoc($notice_result)) {
                            echo "<tr>";
                            echo "<td class='font-weight-bold' style='max-width: 200px; white-space: normal;'>" . htmlspecialchars($notice['title']) . "</td>";
                            echo "<td style='max-width: 400px; white-space: normal;'>" . nl2br(htmlspecialchars($notice['description'])) . "</td>";
                            echo "<td>" . htmlspecialchars($notice['created_at']) . "</td>";
                            echo "<td>" . htmlspecialchars($notice['added_by']) . "</td>";
                            echo "</tr>";
                          }
                        } else {
                          echo "<tr><td colspan='4'>No notices available at the moment.</td></tr>";
                        }
                        ?>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <p class="card-title mb-0">Visitor</p>
                  <div class="table-responsive">
                    <table class="table table-borderless">
                      <thead>
                        <tr>
                          <th class="pl-0  pb-2 border-bottom">Name</th>
                          <th class="border-bottom pb-2">Date</th>
                          <th class="border-bottom pb-2">Time</th>
                          <th class="border-bottom pb-2">Status</th>

                        </tr>
                      </thead>
                      <tbody>
                        <?php if (!empty($recent_visitors)): ?>
                          <?php foreach ($recent_visitors as $visitor): ?>
                            <tr>
                              <td class="pl-0"><?php echo htmlspecialchars($visitor['name']); ?></td>
                              <td>
                                <p class="mb-0"><span class="font-weight-bold mr-2"><?php echo htmlspecialchars(date('d/m/Y', strtotime($visitor['in_datetime']))); ?></span></p>
                              </td>
                              <td class="text-muted"><?php echo htmlspecialchars(date('h:i a', strtotime($visitor['in_datetime']))); ?></td>
                              <td class="font-weight-medium">
                                <div class="badge <?php echo $visitor['is_in_out'] === 'in' ? 'badge-success' : 'badge-danger'; ?>"><?php echo htmlspecialchars(ucfirst($visitor['is_in_out'])); ?></div>
                              </td>
                            </tr>
                          <?php endforeach; ?>
                        <?php else: ?>
                          <tr>
                            <td colspan="4">No visitors found for your flat.</td>
                          </tr>
                        <?php endif; ?>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-12 grid-margin stretch-card">
            <div class="card">
              <div class="card-body">
                <h4 class="card-title">Servent Details</h4>
                <div class="table-responsive">
                  <table class="table table-striped">
                    <thead>
                      <tr>
                        <th>Name</th>
                        <th>Address</th>
                        <th>Age</th>
                        <th>Amount</th>
                        <th>Contact</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php if (!empty($servants)): ?>
                        <?php foreach ($servants as $servant): ?>
                          <tr>
                            <td><?php echo htmlspecialchars($servant['name']); ?></td>
                            <td><?php echo htmlspecialchars($servant['address'] ?: 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($servant['age'] ?: 'N/A'); ?></td>
                            <td>₹<?php echo htmlspecialchars($servant['amount'] ?: '0'); ?></td>
                            <td><?php echo htmlspecialchars($servant['contact'] ?: 'N/A'); ?></td>
                          </tr>
                        <?php endforeach; ?>
                      <?php else: ?>
                        <tr>
                          <td colspan="5">No servants found.</td>
                        </tr>
                      <?php endif; ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- content-wrapper ends -->
        <!-- partial:partials/_footer.html -->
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
</body>

</html>