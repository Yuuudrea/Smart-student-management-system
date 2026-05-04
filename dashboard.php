<?php
require_once __DIR__ . '/includes/auth.php';
require_role(['admin', 'teacher', 'student']);
if ($_SESSION['role'] === 'teacher') { header('Location: ' . APP_URL . '/teacher/dashboard.php'); exit; }
if ($_SESSION['role'] === 'student') { header('Location: ' . APP_URL . '/student/dashboard.php'); exit; }

$page_title = 'Admin Dashboard';
$active_page = 'dashboard';
$stats = [
    'students' => $conn->query("SELECT COUNT(*) c FROM students")->fetch_assoc()['c'],
    'teachers' => $conn->query("SELECT COUNT(*) c FROM teachers")->fetch_assoc()['c'],
    'courses' => $conn->query("SELECT COUNT(*) c FROM courses")->fetch_assoc()['c'],
    'subjects' => $conn->query("SELECT COUNT(*) c FROM subjects")->fetch_assoc()['c'],
    'activities' => $conn->query("SELECT COUNT(*) c FROM activities")->fetch_assoc()['c'],
    'attendance' => $conn->query("SELECT COUNT(*) c FROM attendance WHERE attendance_date = CURDATE()")->fetch_assoc()['c'],
    'announcements' => v4_ready($conn) ? $conn->query("SELECT COUNT(*) c FROM announcements")->fetch_assoc()['c'] : 0,
    'unread' => v4_ready($conn) ? get_unread_notification_count($conn, (int)$_SESSION['user_id']) : 0,
    'honors' => (int)($conn->query("SELECT COUNT(*) c FROM (SELECT student_id, AVG(final_grade) avg_grade FROM grades GROUP BY student_id HAVING avg_grade >= 90) x")->fetch_assoc()['c'] ?? 0),
    'parents' => table_exists($conn, 'parent_guardians') ? (int)($conn->query("SELECT COUNT(*) c FROM parent_guardians")->fetch_assoc()['c'] ?? 0) : 0,
];

$courseLabels = [];$courseData=[];
$q = $conn->query("SELECT c.course_code, COUNT(s.id) total FROM courses c LEFT JOIN students s ON s.course_id=c.id GROUP BY c.id ORDER BY c.course_code");
while($r=$q->fetch_assoc()){ $courseLabels[]=$r['course_code']; $courseData[]=(int)$r['total']; }

$attLabels=[];$attData=[];
$q = $conn->query("SELECT status, COUNT(*) total FROM attendance GROUP BY status");
while($r=$q->fetch_assoc()){ $attLabels[]=ucfirst($r['status']); $attData[]=(int)$r['total']; }

$pfLabels=[];$pfData=[];
$q = $conn->query("SELECT remarks, COUNT(*) total FROM grades GROUP BY remarks");
while($r=$q->fetch_assoc()){ $pfLabels[]=$r['remarks']; $pfData[]=(int)$r['total']; }

$recentActivities = $conn->query("SELECT a.*, sub.subject_code FROM activities a LEFT JOIN subjects sub ON sub.id=a.subject_id ORDER BY a.created_at DESC LIMIT 6");
$logs = $conn->query("SELECT l.*, u.full_name FROM activity_logs l LEFT JOIN users u ON u.id=l.user_id ORDER BY l.created_at DESC LIMIT 6");
include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/sidebar.php';
include __DIR__ . '/includes/navbar.php';
?>
<div class="page-title">
    <h1>Admin Dashboard</h1>
    <p>Overview of students, teachers, attendance, grades, and activities.</p>
</div>

<div class="stat-grid">
    <div class="stat-card"><i class="fa-solid fa-user-graduate"></i><span>Total Students</span><h3><?= $stats['students'] ?></h3></div>
    <div class="stat-card"><i class="fa-solid fa-chalkboard-user"></i><span>Total Teachers</span><h3><?= $stats['teachers'] ?></h3></div>
    <div class="stat-card"><i class="fa-solid fa-layer-group"></i><span>Total Courses</span><h3><?= $stats['courses'] ?></h3></div>
    <div class="stat-card"><i class="fa-solid fa-book"></i><span>Total Subjects</span><h3><?= $stats['subjects'] ?></h3></div>
    <div class="stat-card"><i class="fa-solid fa-list-check"></i><span>Total Activities</span><h3><?= $stats['activities'] ?></h3></div>
    <div class="stat-card"><i class="fa-solid fa-calendar-day"></i><span>Attendance Today</span><h3><?= $stats['attendance'] ?></h3></div>
    <div class="stat-card"><i class="fa-solid fa-bullhorn"></i><span>Announcements</span><h3><?= $stats['announcements'] ?></h3></div>
    <div class="stat-card"><i class="fa-solid fa-bell"></i><span>Unread Notifications</span><h3><?= $stats['unread'] ?></h3></div>
    <div class="stat-card"><i class="fa-solid fa-medal"></i><span>Honor Students</span><h3><?= $stats['honors'] ?></h3></div>
    <div class="stat-card"><i class="fa-solid fa-user-shield"></i><span>Parent Accounts</span><h3><?= $stats['parents'] ?></h3></div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-4"><div class="glass-card content-card"><h5>Students per Course</h5><canvas id="courseChart"></canvas></div></div>
    <div class="col-lg-4"><div class="glass-card content-card"><h5>Attendance Summary</h5><canvas id="attendanceChart"></canvas></div></div>
    <div class="col-lg-4"><div class="glass-card content-card"><h5>Passed / Failed</h5><canvas id="passChart"></canvas></div></div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="glass-card content-card">
            <h5>Recent Activities</h5>
            <div class="table-responsive"><table class="table"><thead><tr><th>Title</th><th>Subject</th><th>Deadline</th><th>Status</th></tr></thead><tbody>
                <?php while($a=$recentActivities->fetch_assoc()): ?>
                <tr><td><?= e($a['title']) ?></td><td><?= e($a['subject_code']) ?></td><td><?= e($a['deadline']) ?></td><td><span class="badge-soft"><?= e($a['status']) ?></span></td></tr>
                <?php endwhile; ?>
            </tbody></table></div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="glass-card content-card">
            <h5>Recent Login / Activity Logs</h5>
            <div class="table-responsive"><table class="table"><thead><tr><th>User</th><th>Action</th><th>Date</th></tr></thead><tbody>
                <?php while($l=$logs->fetch_assoc()): ?>
                <tr><td><?= e($l['full_name']) ?></td><td><?= e($l['action']) ?></td><td><?= e($l['created_at']) ?></td></tr>
                <?php endwhile; ?>
            </tbody></table></div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const courseLabels = <?= json_encode($courseLabels) ?>;
    const courseData = <?= json_encode($courseData) ?>;
    const attLabels = <?= json_encode($attLabels) ?>;
    const attData = <?= json_encode($attData) ?>;
    const pfLabels = <?= json_encode($pfLabels) ?>;
    const pfData = <?= json_encode($pfData) ?>;

    if (typeof Chart === 'undefined') {
        console.error('Chart.js did not load. Check your internet/CDN connection.');
        return;
    }

    new Chart(document.getElementById('courseChart'), {
        type: 'bar',
        data: {
            labels: courseLabels,
            datasets: [{ label: 'Students', data: courseData, borderWidth: 1 }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    new Chart(document.getElementById('attendanceChart'), {
        type: 'doughnut',
        data: {
            labels: attLabels,
            datasets: [{ data: attData, borderWidth: 1 }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    new Chart(document.getElementById('passChart'), {
        type: 'pie',
        data: {
            labels: pfLabels,
            datasets: [{ data: pfData, borderWidth: 1 }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });
});
</script>
<?php include __DIR__ . '/includes/footer.php'; ?>
