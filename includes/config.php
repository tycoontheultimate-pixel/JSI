<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'js1_lss_db');

// System Configuration
define('SITE_NAME', 'JS1 Learning Support System');
define('SITE_URL', 'http://localhost/js1_lss');
define('ADMIN_URL', 'http://localhost/js1_lss/admin');

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("
    <div style='font-family:Arial;padding:40px;text-align:center;'>
        <h2 style='color:red;'>Database Connection Failed</h2>
        <p>Please make sure XAMPP is running and the database <strong>js1_lss_db</strong> has been imported.</p>
        <p>Error: " . $conn->connect_error . "</p>
    </div>");
}

$conn->set_charset("utf8");

// Start session if not started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Helper functions
function sanitize($data) {
    global $conn;
    return mysqli_real_escape_string($conn, htmlspecialchars(strip_tags(trim($data))));
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
}

function isStudentLoggedIn() {
    return isset($_SESSION['student_id']) && !empty($_SESSION['student_id']);
}

function requireAdmin() {
    if (!isAdminLoggedIn()) {
        redirect(ADMIN_URL . '/login.php');
    }
}

function requireStudent() {
    if (!isStudentLoggedIn()) {
        redirect(SITE_URL . '/login.php');
    }
}

function getTotalCount($table) {
    global $conn;
    $result = $conn->query("SELECT COUNT(*) as total FROM $table WHERE status='active'");
    if ($result) {
        $row = $result->fetch_assoc();
        return $row['total'];
    }
    return 0;
}
?>
