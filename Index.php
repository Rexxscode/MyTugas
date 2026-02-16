<?php
require_once "bootstrap.php";
ensure_logged_in();

$user_id = (int) $_SESSION['user_id'];

/* =====================================
   FILTER & SEARCH
===================================== */
$search   = $_GET['search']   ?? "";
$category = $_GET['category'] ?? "";
$status   = $_GET['status']   ?? "";
$sort     = $_GET['sort']     ?? "newest";

$query = "SELECT * FROM todos WHERE user_id = $user_id";

/* Search */
if ($search !== "") {
    $q = mysqli_real_escape_string($conn, trim($search));
    $query .= " AND task LIKE '%$q%'";
}

/* Category Filter */
if ($category !== "" && $category !== "all") {
    $allowed = ['Umum', 'Sekolah', 'Pekerjaan', 'Private'];
    if (!in_array($category, $allowed, true)) {
        $category = "";
    }
}
if ($category !== "") {
    $c = mysqli_real_escape_string($conn, $category);
    $query .= " AND category='$c'";
}

/* Status Filter */
if ($status === "done") {
    $query .= " AND status=1";
} elseif ($status === "notyet") {
    $query .= " AND status=0";
}

$orderMap = [
    "newest" => "id DESC",
    "oldest" => "id ASC",
    "deadline_asc" => "CASE WHEN deadline IS NULL THEN 1 ELSE 0 END, deadline ASC, id DESC",
    "deadline_desc" => "CASE WHEN deadline IS NULL THEN 1 ELSE 0 END, deadline DESC, id DESC"
];
if (!isset($orderMap[$sort])) {
    $sort = "newest";
}

$query .= " ORDER BY " . $orderMap[$sort];
$result = mysqli_query($conn, $query);
$filtered_count = $result ? mysqli_num_rows($result) : 0;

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
  <?php include 'components/Header.php'; ?>
</head>
<body>

<div class="wrap">
  <!-- SIDEBAR -->
  <?php include 'components/Sidebar.php'; ?>

  <!-- MAIN -->
  <main class="main">
    <!-- TOPBAR -->
    <?php include 'components/Topbar.php'; ?>

    <section class="hero-panel">
      <div>
        <p class="hero-eyebrow">Dasbor</p>
        <h2>Selamat datang, <?= e($_SESSION['username'] ?? 'Pengguna') ?></h2>
        <p class="hero-sub">Pantau progres tugas, deadline terdekat, dan bukti kerja dalam satu tempat.</p>
      </div>
      <div class="hero-progress">
        <span class="hero-progress-label">Progres Mingguan</span>
        <strong><?= $progress ?>%</strong>
      </div>
    </section>

    <!-- KPI CARDS -->
    <?php include 'components/kpi-cards.php'; ?>

    <!-- CONTENT -->
    <div class="content">
      <!-- TODO SECTION -->
      <?php include 'components/todo-section.php'; ?>

      <!-- RIGHT SIDEBAR -->
      <div class="right-column">
        <!-- GALLERY -->
        <?php include 'components/Gallery.php'; ?>

        <!-- UPCOMING DEADLINES -->
        <?php include 'components/Deadlines.php'; ?>

        <!-- RECENT ACTIVITY -->
        <?php include 'components/Activity.php'; ?>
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

<?php include 'components/Modals.php'; ?>

<script src="js/script.js"></script>
</body>
</html>
