<?php
include("../database/connection.php");
include("../session/session_start.php");
include("../session/session_check.php");

// Use 'userid' from session, fallback to fetching it if only email is set
$userid = isset($_SESSION['userid']) ? $_SESSION['userid'] : 0;
$email = isset($_SESSION['email']) ? $_SESSION['email'] : (isset($_SESSION['username']) ? $_SESSION['username'] : '');

$username = "Guest";
$flat_id = 0;
$flat_info = "Personal Account";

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
        $username = $user_data['name'] ?: "User";
        $userid = $user_data['id'];
        if ($user_data['flat_id']) {
            $flat_id = $user_data['flat_id'];
            $flat_info = $user_data['flat_number'] . " - " . $user_data['block_number'];
        }
    }
}

// Fetch Visitors for this user (or their flat for legacy data)
$message = isset($_GET['message']) ? mysqli_real_escape_string($conn, $_GET['message']) : '';
$visitor_result = null;
if ($userid > 0) {
    $visitor_sql = "SELECT v.*, CASE
                        WHEN v.is_in_out = 'in' THEN 'approved'
                        WHEN v.is_in_out = 'out' AND v.out_remark = 'pending' THEN 'pending'
                        WHEN v.is_in_out = 'out' THEN 'rejected'
                        ELSE 'pending'
                      END AS status
                      FROM visitors v
                      WHERE v.flat_id = '$flat_id'
                      ORDER BY v.created_at DESC";
    $visitor_result = mysqli_query($conn, $visitor_sql);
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
  <link rel="stylesheet" href="css/vertical-layout-light/style.css">
  <link rel="shortcut icon" href="images/logo/earthsoc.jpg" />
</head>

<body>
  <div class="container-scroller">
    <!-- partial:partials/_navbar.html -->
    <nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
      <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
        <a class="navbar-brand brand-logo mr-5" href="index.php"><img src="images/logo/synclogo.jpg" class="mr-2" alt="logo" /></a>
        <a class="navbar-brand brand-logo-mini" href="index.php"><img src="images/logo/earthsoc.jpg" alt="logo" /></a>
      </div>
      <div class="navbar-menu-wrapper d-flex align-items-center justify-content-end">
        <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
          <span class="icon-menu"></span>
        </button>
        <ul class="navbar-nav navbar-nav-right">
          <li class="nav-item nav-profile dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" id="profileDropdown">
              <img src="images/faces/face28.jpg" alt="profile" />
            </a>
            <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="profileDropdown">
              <a href="edit profile.html" class="dropdown-item">
                <i class="ti-settings text-primary"></i>
                Settings
              </a>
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
                  <h3 class="font-weight-bold"> Welcome <?php echo $username; ?></h3>
                  <h6 class="font-weight-normal mb-0">Flat: <?php echo $flat_info; ?></h6>
                </div>
                <div class="col-12 col-xl-4">
                  <div class="justify-content-end d-flex">
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addVisitorModal">
                      Add Visitor
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <?php if (!empty($message)): ?>
            <div class="row">
              <div class="col-md-12">
                <div class="alert alert-success" role="alert">
                  <?php echo htmlspecialchars($message); ?>
                </div>
              </div>
            </div>
          <?php endif; ?>

          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <p class="card-title mb-0">Visitor List</p>
                  <div class="table-responsive">
                    <table class="table table-borderless">
                      <thead>
                        <tr>
                          <th class="pl-0  pb-2 border-bottom">Name</th>
                          <th class="border-bottom pb-2">Date</th>
                          <th class="border-bottom pb-2">Time</th>
                          <th class="border-bottom pb-2">Phone Number</th>
                          <th class="border-bottom pb-2">Status</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        if ($visitor_result && mysqli_num_rows($visitor_result) > 0) {
                          while ($visitor = mysqli_fetch_assoc($visitor_result)) {
                            $visitor_status = $visitor['status'];
                            if ($visitor_status === 'approved') {
                              $status_class = 'badge-success';
                            } elseif ($visitor_status === 'pending') {
                              $status_class = 'badge-warning';
                            } else {
                              $status_class = 'badge-danger';
                            }
                        ?>
                            <tr>
                              <td class="pl-0"><?php echo htmlspecialchars($visitor['name']); ?></td>
                              <td>
                                <p class="mb-0"><span class="font-weight-bold mr-2"><?php echo date('d/m/y', strtotime($visitor['in_datetime'])); ?></span></p>
                              </td>
                              <td class="text-muted"><?php echo date('h:i a', strtotime($visitor['in_datetime'])); ?></td>
                              <td class="text-muted"><?php echo htmlspecialchars($visitor['phone']); ?></td>
                              <td class="font-weight-medium">
                                <div class="badge <?php echo $status_class; ?>"><?php echo ucfirst($visitor_status); ?></div>
                                <?php if ($visitor_status === 'pending'): ?>
                                  <div class="mt-2">
                                    <a href="action_visitor_decision.php?id=<?php echo $visitor['id']; ?>&decision=approved" class="btn btn-sm btn-success">Allow</a>
                                    <a href="action_visitor_decision.php?id=<?php echo $visitor['id']; ?>&decision=rejected" class="btn btn-sm btn-danger">Deny</a>
                                  </div>
                                <?php endif; ?>
                              </td>
                            </tr>
                        <?php
                          }
                        } else {
                          echo "<tr><td colspan='5'>No visitors found for your flat.</td></tr>";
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

        <!-- Add Visitor Modal -->
        <div class="modal fade" id="addVisitorModal" tabindex="-1" role="dialog" aria-labelledby="addVisitorModalLabel" aria-hidden="true">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="addVisitorModalLabel">Add Visitor</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <form action="action_add_visitor.php" method="POST">
                <input type="hidden" name="flat_id" value="<?php echo $flat_id; ?>">
                <div class="modal-body">
                  <div class="form-group">
                    <label>Visitor Name</label>
                    <input type="text" name="name" class="form-control" required placeholder="Enter visitor name">
                  </div>
                  <div class="form-group">
                    <label>Contact Number</label>
                    <input type="text" name="phone" class="form-control" required placeholder="Enter phone number">
                  </div>
                  <div class="form-group">
                    <label>Address</label>
                    <textarea name="address" class="form-control" placeholder="Enter address"></textarea>
                  </div>
                  <div class="form-group">
                    <label>Person to Meet</label>
                    <input type="text" name="person_to_meet" class="form-control" value="<?php echo $username; ?>" readonly>
                  </div>
                  <div class="form-group">
                    <label>Reason</label>
                    <input type="text" name="reason" class="form-control" placeholder="Reason for visit">
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label>Date</label>
                        <input type="date" name="date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label>Time</label>
                        <input type="time" name="time" class="form-control" value="<?php echo date('H:i'); ?>" required>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                  <button type="submit" class="btn btn-primary">Save Visitor</button>
                </div>
              </form>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>

  <!-- plugins:js -->
  <script src="../vendors/js/vendor.bundle.base.js"></script>
  <script src="../vendors/chart.js/Chart.min.js"></script>
  <script src="../vendors/datatables.net/jquery.dataTables.js"></script>
  <script src="../vendors/datatables.net-bs4/dataTables.bootstrap4.js"></script>
  <script src="js/dataTables.select.min.js"></script>
  <script src="js/off-canvas.js"></script>
  <script src="js/hoverable-collapse.js"></script>
  <script src="js/template.js"></script>
  <script src="js/settings.js"></script>
  <script src="js/todolist.js"></script>
</body>


</html>
