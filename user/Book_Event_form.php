<?php
include("../database/connection.php");
include("../session/session_start.php");
include("../session/session_check.php");

// Use 'userid' from session, fallback to fetching it if only email is set
$userid = isset($_SESSION['userid']) ? $_SESSION['userid'] : 0;
$email = isset($_SESSION['email']) ? $_SESSION['email'] : (isset($_SESSION['username']) ? $_SESSION['username'] : '');

$flat_no = "";
$flat_id = null;
if ($userid > 0 || !empty($email)) {
    // Fetch User Info and Flat ID
    $user_query = "SELECT u.id, u.name, a.flat_id, f.flat_number, f.block_number 
                   FROM user u 
                   LEFT JOIN allotments a ON u.id = a.user_id 
                   LEFT JOIN flats f ON a.flat_id = f.id 
                   WHERE u.id = '$userid' OR u.email = '$email' OR u.name = '$email'";
    $user_result = mysqli_query($conn, $user_query);
    
    if ($user_result && mysqli_num_rows($user_result) > 0) {
        $user_data = mysqli_fetch_assoc($user_result);
        $userid = $user_data['id'];
        $flat_id = $user_data['flat_id'];
        if ($user_data['flat_number']) {
            $flat_no = $user_data['flat_number'] . " - " . $user_data['block_number'];
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $description = isset($_POST['description']) ? mysqli_real_escape_string($conn, trim($_POST['description'])) : '';
    $contact = isset($_POST['contact']) ? mysqli_real_escape_string($conn, trim($_POST['contact'])) : '';
    $meeting_date = isset($_POST['meetingDate']) ? mysqli_real_escape_string($conn, $_POST['meetingDate']) : '';
    $meeting_time = isset($_POST['meetingTime']) ? mysqli_real_escape_string($conn, $_POST['meetingTime']) : '';
    $flat_id = isset($_POST['flat_id']) ? intval($_POST['flat_id']) : $flat_id;

    if (empty($flat_id) || empty($meeting_date) || empty($meeting_time)) {
        echo "<script>alert('Missing required fields. Please select a date and time and ensure your flat is allocated.'); window.history.back();</script>";
        exit;
    }

    $start_datetime = $meeting_date . ' ' . $meeting_time;
    $title = 'Event Booking for Flat ' . ($flat_no ?: $flat_id);
    $location = $flat_no ?: 'Flat ' . $flat_id;
    $category = 'User Event';

    $insert_sql = "INSERT INTO events (title, description, start_date, end_date, location, flat_id, category) 
                   VALUES ('$title', '$description', '$start_datetime', '$start_datetime', '$location', '$flat_id', '$category')";

    if (mysqli_query($conn, $insert_sql)) {
        echo "<script>alert('Event booked successfully.'); window.location.href='events.php';</script>";
        exit;
    } else {
        echo "<script>alert('Error booking event: " . mysqli_real_escape_string($conn, mysqli_error($conn)) . "'); window.history.back();</script>";
        exit;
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
              <img src="images/faces/face28.jpg" alt="profile"/>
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
          <div class="sidebar-bg-options selected" id="sidebar-light-theme"><div class="img-ss rounded-circle bg-light border mr-3"></div>Light</div>
          <div class="sidebar-bg-options" id="sidebar-dark-theme"><div class="img-ss rounded-circle bg-dark border mr-3"></div>Dark</div>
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
            <div class="add-items d-flex px-3 mb-0">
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
      <div class="main-panel">
        <div class="content-wrapper">
          <div class="row">
            <div class="col-md-12 grid-margin">
              <div class="row">
                <div class="col-12 col-xl-8 mb-4 mb-xl-0">
                  <h3 class="font-weight-bold"> User Name-</h3>
                  <h6 class="font-weight-normal mb-0">Login id-  </h6>
                </div>
                <div class="col-12 col-xl-4">
                 <div class="justify-content-end d-flex">
                  
                 </div>
                </div>
              </div>
            </div>
          </div>
            
              
          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Book Event</h4>
                    <p class="card-description">
                     Write the information of your event with date and time
                    </p>
                    <form class="forms-sample" method="post" action="Book_Event_form.php">
                      <input type="hidden" name="flat_id" value="<?php echo htmlspecialchars($flat_id); ?>">
                      <div class="form-group row">
                        <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Flat_No</label>
                        <div class="col-sm-9">
                          <input type="text" class="form-control" id="exampleInputUsername2" placeholder="Flat_No" value="<?php echo htmlspecialchars($flat_no); ?>" readonly>
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="exampleTextarea1"  class="col-sm-3 col-form-label">Description</label>
                        <div class="col-sm-9">
                            <textarea class="form-control" id="exampleTextarea1" name="description" rows="4"></textarea>
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="exampleInputMobile" class="col-sm-3 col-form-label">Contact</label>
                        <div class="col-sm-9">
                          <input type="text" class="form-control" id="exampleInputMobile" name="contact" placeholder="Mobile number">
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="meetingDate" class="col-sm-3 col-form-label">Date</label>
                        <div class="col-sm-9">
                            <input type="date" class="form-control" id="meetingDate" name="meetingDate" value="<?php echo date('Y-m-d'); ?>">
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="meetingTime" class="col-sm-3 col-form-label">Time</label>
                        <div class="col-sm-9">
                            <input type="time" class="form-control" id="meetingTime" name="meetingTime" value="<?php echo date('H:i'); ?>">
                        </div>
                      </div>
                      <div class="form-check form-check-flat form-check-primary">
                        <label class="form-check-label">
                          <input type="checkbox" class="form-check-input">
                          Remember me
                        </label>
                      </div>
                      <button type="submit" class="btn btn-primary mr-2">Submit</button></a>
                      <button class="btn btn-light">Cancel</button>
                    </form>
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

