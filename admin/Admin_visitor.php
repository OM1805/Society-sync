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
            <!-- <div class="list-wrapper px-3">
              <ul class="d-flex flex-column-reverse todo-list">
                <li>
                  <div class="form-check">
                    <label class="form-check-label">
                      <input class="checkbox" type="checkbox">
                      Team review meeting at 3.00 PM
                    </label>
                  </div>
                  <i class="remove ti-close"></i>
                </li>
                <li>
                  <div class="form-check">
                    <label class="form-check-label">
                      <input class="checkbox" type="checkbox">
                      Prepare for presentation
                    </label>
                  </div>
                  <i class="remove ti-close"></i>
                </li>
                <li>
                  <div class="form-check">
                    <label class="form-check-label">
                      <input class="checkbox" type="checkbox">
                      Resolve all the low priority tickets due today
                    </label>
                  </div>
                  <i class="remove ti-close"></i>
                </li>
                <li class="completed">
                  <div class="form-check">
                    <label class="form-check-label">
                      <input class="checkbox" type="checkbox" checked>
                      Schedule meeting for next week
                    </label>
                  </div>
                  <i class="remove ti-close"></i>
                </li>
                <li class="completed">
                  <div class="form-check">
                    <label class="form-check-label">
                      <input class="checkbox" type="checkbox" checked>
                      Project review
                    </label>  
                  </div>
                  <i class="remove ti-close"></i>
                </li>
              </ul>
            </div> -->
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
          <!-- To do section tab ends -->
          <!--  -->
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
            <a class="nav-link" href="index.php">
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
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addVisitorModal">
                      Add Visitor
                    </button>
                  </div>
                </div>
              </div>

            </div>
          </div>
          <div class="row">
            <div class="col-md-12 mb-4">
              <h2>Visitor Management</h2>
            </div>
          </div>

          <?php
          $sql_visitors = "SELECT v.*, f.flat_number, f.block_number, u.name AS added_by 
                           FROM visitors AS v 
                           LEFT JOIN flats AS f ON v.flat_id = f.id 
                           LEFT JOIN user AS u ON v.user_id = u.id
                           ORDER BY v.created_at DESC";
          $result_visitors = mysqli_query($conn, $sql_visitors);
          ?>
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
                          <th class="pl-0  pb-2 border-bottom">Added By</th>
                          <th class="pl-0  pb-2 border-bottom">Flat / Account</th>
                          <th class="border-bottom pb-2">Date</th>
                          <th class="border-bottom pb-2">Time</th>
                          <th class="border-bottom pb-2">Status</th>
                          <th class="border-bottom pb-2">Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        if (mysqli_num_rows($result_visitors) > 0) {
                          while ($visitor = mysqli_fetch_assoc($result_visitors)) {
                            $status_class = ($visitor['status'] == 'approved') ? 'badge-success' : 'badge-danger';
                            $flat_info = ($visitor['flat_number']) ? $visitor['flat_number'] . " - " . $visitor['block_number'] : "Personal";
                        ?>
                            <tr>
                              <td class='pl-0'><?php echo htmlspecialchars($visitor["name"]); ?></td>
                              <td><?php echo htmlspecialchars($visitor["added_by"] ?: "Unknown"); ?></td>
                              <td><?php echo htmlspecialchars($flat_info); ?></td>
                              <td>
                                <p class='mb-0'><span class='font-weight-bold mr-2'><?php echo date('d/m/y', strtotime($visitor["in_datetime"])); ?></span></p>
                              </td>
                              <td class='text-muted'><?php echo date('h:i a', strtotime($visitor["in_datetime"])); ?></td>
                              <td>
                                <div class="badge <?php echo $status_class; ?>"><?php echo ucfirst($visitor['status']); ?></div>
                              </td>
                              <td>
                                <?php if ($visitor['status'] == 'approved'): ?>
                                  <a href="action_reject_visitor.php?id=<?php echo $visitor['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to reject this visitor?')">Reject</a>
                                <?php else: ?>
                                  <button class="btn btn-secondary btn-sm" disabled>Rejected</button>
                                <?php endif; ?>
                              </td>
                            </tr>
                        <?php
                          }
                        } else {
                          echo "<tr><td colspan='7'>No visitors found</td></tr>";
                        }
                        ?>
                      </tbody>
                    </table>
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
                      <label>Select User (Added By)</label>
                      <select name="user_id" class="form-control" required>
                        <option value="">Select User</option>
                        <?php
                        $user_sql = "SELECT id, name FROM user ORDER BY name";
                        $user_res = mysqli_query($conn, $user_sql);
                        while ($u = mysqli_fetch_assoc($user_res)) {
                          $selected = ($u['id'] == $_SESSION['userid']) ? "selected" : "";
                          echo "<option value='{$u['id']}' $selected>{$u['name']}</option>";
                        }
                        ?>
                      </select>
                    </div>
                    <div class="form-group">
                      <label>Select Flat (Optional)</label>
                      <select name="flat_id" class="form-control">
                        <option value="">No Flat / Personal</option>
                        <?php
                        $flat_sql = "SELECT id, flat_number, block_number FROM flats ORDER BY block_number, flat_number";
                        $flat_res = mysqli_query($conn, $flat_sql);
                        while ($flat = mysqli_fetch_assoc($flat_res)) {
                          echo "<option value='{$flat['id']}'>{$flat['flat_number']} - {$flat['block_number']}</option>";
                        }
                        ?>
                      </select>
                    </div>
                    <div class="form-group">
                      <label>Visitor Address</label>
                      <textarea name="address" class="form-control" placeholder="Enter address"></textarea>
                    </div>
                    <div class="form-group">
                      <label>Person to Meet</label>
                      <input type="text" name="person_to_meet" class="form-control" placeholder="Optional">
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