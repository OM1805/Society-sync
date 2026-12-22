<?php
include("../database/connection.php");
include("../session/session_start.php");

// Check if user is logged in and has security role
if (!isset($_SESSION['userid']) || $_SESSION['userid'] <= 0 || (isset($_SESSION['role']) && $_SESSION['role'] !== 'security')) {
    header("location: login.php");
    exit();
}

$success_message = '';
$error_message = '';
$user_list = [];

$user_query = "SELECT u.id AS user_id, u.name AS user_name, f.id AS flat_id, f.block_number, f.flat_number
               FROM user u
               LEFT JOIN allotments a ON u.id = a.user_id
               LEFT JOIN flats f ON a.flat_id = f.id
               WHERE f.id IS NOT NULL
               ORDER BY f.block_number, f.flat_number";
$user_result = mysqli_query($conn, $user_query);
if ($user_result) {
    while ($row = mysqli_fetch_assoc($user_result)) {
        $user_list[] = $row;
    }
}

$visitor_name = '';
$visitor_phone = '';
$visitor_address = '';
$visitor_reason = '';
$visitor_date = '';
$visitor_time = '';
$target_flat_id = '';
$target_user_name = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $visitor_name = isset($_POST['visitor_name']) ? mysqli_real_escape_string($conn, trim($_POST['visitor_name'])) : '';
    $visitor_phone = isset($_POST['visitor_phone']) ? mysqli_real_escape_string($conn, trim($_POST['visitor_phone'])) : '';
    $visitor_address = isset($_POST['visitor_address']) ? mysqli_real_escape_string($conn, trim($_POST['visitor_address'])) : '';
    $visitor_reason = isset($_POST['visitor_reason']) ? mysqli_real_escape_string($conn, trim($_POST['visitor_reason'])) : '';
    $visitor_date = isset($_POST['visitor_date']) ? trim($_POST['visitor_date']) : '';
    $visitor_time = isset($_POST['visitor_time']) ? trim($_POST['visitor_time']) : '';
    $target_flat_id = isset($_POST['target_flat_id']) ? intval($_POST['target_flat_id']) : 0;

    foreach ($user_list as $user) {
        if ($user['flat_id'] == $target_flat_id) {
            $target_user_name = $user['user_name'];
            break;
        }
    }

    if (empty($visitor_name) || empty($visitor_phone) || empty($target_flat_id) || empty($target_user_name)) {
        $error_message = 'Please provide visitor name, phone, target resident, and flat selection.';
    } else {
        $in_datetime = null;
        if (!empty($visitor_date) && !empty($visitor_time)) {
            $in_datetime = $visitor_date . ' ' . $visitor_time . ':00';
        }

        $id_result = mysqli_query($conn, "SELECT MAX(id) as max_id FROM visitors");
        $id_row = mysqli_fetch_assoc($id_result);
        $next_id = ($id_row['max_id'] ?? 0) + 1;

        $sql = "INSERT INTO visitors (id, flat_id, name, phone, address, person_to_meet, reason, in_datetime, out_remark, is_in_out) VALUES ('" . $next_id . "', '" . $target_flat_id . "', '" . $visitor_name . "', '" . $visitor_phone . "', '" . $visitor_address . "', '" . $target_user_name . "', '" . $visitor_reason . "', " . ($in_datetime ? "'" . $in_datetime . "'" : 'NULL') . ", 'pending', 'out')";

        if (mysqli_query($conn, $sql)) {
            $success_message = 'Visitor request sent successfully to the selected resident.';
            $visitor_name = $visitor_phone = $visitor_address = $visitor_reason = $visitor_date = $visitor_time = '';
            $target_flat_id = '';
            $target_user_name = '';
        } else {
            $error_message = 'Failed to send visitor request. Please try again.';
        }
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
  <!-- endinject -->
  <link rel="shortcut icon" href="images/logo/earthsoc.jpg" />
  <style>
    .container {
      width: 100%;
      margin: 10 auto;
    }
  </style>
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
              <input type="text" class="form-control" id="navbar-search-input" placeholder="Search now"
                aria-label="search" aria-describedby="search">
            </div>
          </li>
        </ul>
        <ul class="navbar-nav navbar-nav-right">
          <li class="nav-item dropdown">
            <a class="nav-link count-indicator dropdown-toggle" id="notificationDropdown" href="#"
              data-toggle="dropdown">
              <i class="icon-bell mx-0"></i>
              <span class="count"></span>
            </a>
            <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list"
              aria-labelledby="notificationDropdown">
              <p class="mb-0 font-weight-normal float-left dropdown-header">Notifications</p>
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
              <a class="dropdown-item">
                <i class="ti-power-off text-primary"></i>
                Logout
              </a>
            </div>
          </li>
        </ul>
        <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button"
          data-toggle="offcanvas">
          <span class="icon-menu"></span>
        </button>
      </div>
    </nav>
    <!-- partial -->
    <div class="container-fluid page-body-wrapper">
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
      </div>
      <nav class="sidebar sidebar-offcanvas" id="sidebar">
        <ul class="nav">
          <li class="nav-item">
            <a class="nav-link" href="index.php">
              <i class="icon-grid menu-icon"></i>
              <span class="menu-title">Dashboard</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="Security_visitor.php">
              <i class="icon-grid menu-icon"></i>
              <span class="menu-title">Visitor</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="Security_complain.php">
              <i class="icon-grid menu-icon"></i>
              <span class="menu-title">Complaint</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="Security_event.php">
              <i class="icon-grid menu-icon"></i>
              <span class="menu-title">Event</span>
            </a>
          </li>
        </ul>
      </nav>
      <div class="main-panel">
        <div class="content-wrapper">
          <div class="row">
            <div class="col-md-12 grid-margin">
              <div class="row">
                <div class="col-12 col-xl-8 mb-4 mb-xl-0">
                  <h3 class="font-weight-bold">Security Visitor Request</h3>
                </div>
              </div>
            </div>
          </div>

          <?php if (!empty($success_message)): ?>
            <div class="row">
              <div class="col-md-12">
                <div class="alert alert-success" role="alert">
                  <?php echo htmlspecialchars($success_message); ?>
                </div>
              </div>
            </div>
          <?php endif; ?>
          <?php if (!empty($error_message)): ?>
            <div class="row">
              <div class="col-md-12">
                <div class="alert alert-danger" role="alert">
                  <?php echo htmlspecialchars($error_message); ?>
                </div>
              </div>
            </div>
          <?php endif; ?>

          <div class="row">
            <div class="container">
              <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Send visitor request to resident</h4>
                    <form method="post" class="forms-sample">
                      <div class="form-group">
                        <label for="visitor_name">Visitor Name</label>
                        <input type="text" class="form-control" id="visitor_name" name="visitor_name" value="<?php echo htmlspecialchars($visitor_name); ?>" placeholder="Visitor Name">
                      </div>
                      <div class="form-group">
                        <label for="visitor_phone">Contact Number</label>
                        <input type="text" class="form-control" id="visitor_phone" name="visitor_phone" value="<?php echo htmlspecialchars($visitor_phone); ?>" placeholder="Contact Number">
                      </div>
                      <div class="form-group">
                        <label for="visitor_address">Visitor Address</label>
                        <input type="text" class="form-control" id="visitor_address" name="visitor_address" value="<?php echo htmlspecialchars($visitor_address); ?>" placeholder="Visitor Address">
                      </div>
                      <div class="form-group">
                        <label for="target_flat_id">Resident to Notify</label>
                        <select class="form-control" id="target_flat_id" name="target_flat_id">
                          <option value="">Select resident</option>
                          <?php foreach ($user_list as $user): ?>
                            <option value="<?php echo htmlspecialchars($user['flat_id']); ?>" <?php echo ($target_flat_id == $user['flat_id']) ? 'selected' : ''; ?>>
                              <?php echo htmlspecialchars($user['user_name']); ?> - Flat <?php echo htmlspecialchars($user['block_number'] . ' - ' . $user['flat_number']); ?>
                            </option>
                          <?php endforeach; ?>
                        </select>
                      </div>
                      <div class="form-group">
                        <label for="visitor_reason">Reason for Visit</label>
                        <textarea class="form-control" id="visitor_reason" name="visitor_reason" rows="3" placeholder="Reason for visit"><?php echo htmlspecialchars($visitor_reason); ?></textarea>
                      </div>
                      <div class="row">
                        <div class="col-md-6">
                          <div class="form-group">
                            <label for="visitor_date">Date</label>
                            <input type="date" class="form-control" id="visitor_date" name="visitor_date" value="<?php echo htmlspecialchars($visitor_date); ?>">
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="form-group">
                            <label for="visitor_time">Time</label>
                            <input type="time" class="form-control" id="visitor_time" name="visitor_time" value="<?php echo htmlspecialchars($visitor_time); ?>">
                          </div>
                        </div>
                      </div>
                      <button type="submit" class="btn btn-primary mr-2">Send Request</button>
                      <a href="Security_visitor.php" class="btn btn-light">Cancel</a>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
