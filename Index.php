<?php
include "config.php";
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* =====================================
   FILTER & SEARCH
===================================== */
$search   = $_GET['search']   ?? "";
$category = $_GET['category'] ?? "";
$status   = $_GET['status']   ?? "";

$query = "SELECT * FROM todos WHERE user_id = $user_id";

/* Search */
if ($search !== "") {
    $q = mysqli_real_escape_string($conn, $search);
    $query .= " AND task LIKE '%$q%'";
}

/* Category Filter */
if ($category !== "" && $category !== "all") {
    $c = mysqli_real_escape_string($conn, $category);
    $query .= " AND category='$c'";
}

/* Status Filter */
if ($status === "done") {
    $query .= " AND status=1";
} elseif ($status === "notyet") {
    $query .= " AND status=0";
}

$query .= " ORDER BY id DESC";
$result = mysqli_query($conn, $query);

/* =====================================
   DASHBOARD DATA
===================================== */
$total  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM todos WHERE user_id = $user_id"))['c'] ?? 0;
$done   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM todos WHERE user_id = $user_id AND status=1"))['c'] ?? 0;
$notyet = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM todos WHERE user_id = $user_id AND status=0"))['c'] ?? 0;

// Get today's tasks count
$today = date('Y-m-d');
$today_tasks = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM todos WHERE user_id = $user_id AND DATE(created_at) = '$today'"))['c'] ?? 0;

// Get overdue tasks
$overdue_tasks = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM todos WHERE user_id = $user_id AND deadline < '$today' AND status=0"))['c'] ?? 0;

$progress = $total > 0 ? round(($done / $total) * 100) : 0;

// Get recent activities
$recent_activities = mysqli_query($conn, "SELECT * FROM todos WHERE user_id = $user_id ORDER BY created_at DESC LIMIT 5");

// Get upcoming deadlines (next 3 days)
$upcoming_deadlines = mysqli_query($conn, "SELECT * FROM todos WHERE user_id = $user_id AND deadline BETWEEN '$today' AND DATE_ADD('$today', INTERVAL 3 DAY) AND status=0 ORDER BY deadline ASC LIMIT 3");
?>

<!doctype html>
<html lang="id">
<head>
  <?php include 'components/header.php'; ?>
</head>
<body>

<div class="wrap">
  <!-- SIDEBAR -->
  <?php include 'components/sidebar.php'; ?>

  <!-- MAIN -->
  <main class="main">
    <!-- TOPBAR -->
    <?php include 'components/topbar.php'; ?>

    <!-- KPI CARDS -->
    <?php include 'components/kpi-cards.php'; ?>

    <!-- CONTENT -->
    <div class="content">
      <!-- TODO SECTION -->
      <?php include 'components/todo-section.php'; ?>

      <!-- RIGHT SIDEBAR -->
      <div style="display: flex; flex-direction: column; gap: 24px;">
        <!-- GALLERY -->
        <?php include 'components/gallery.php'; ?>

        <!-- UPCOMING DEADLINES -->
        <?php include 'components/deadlines.php'; ?>

        <!-- RECENT ACTIVITY -->
        <?php include 'components/activity.php'; ?>
      </div>
    </div>
  </main>
</div>

<!-- MOBILE OVERLAY -->
<div id="overlay" class="overlay"></div>

<!-- TOAST NOTIFICATION -->
<div id="toast" class="toast" style="display:none">
  <span id="toast-icon"></span>
  <span id="toast-message"></span>
</div>

///<?php include 'components/modals.php'; ?>

<script src="js/script.js"></script>
</body>
</html>