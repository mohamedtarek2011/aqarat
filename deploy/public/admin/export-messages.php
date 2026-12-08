<?php
/**
 * Admin Messages CSV Export - Standalone
 */
error_reporting(0);
ini_set('display_errors', 0);

// Load minimal bootstrap for DB only
define('BASE_PATH', dirname(__DIR__, 2));
define('PUBLIC_PATH', BASE_PATH . '/public');
define('SRC_PATH', BASE_PATH . '/src');
require_once BASE_PATH . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(BASE_PATH);
$dotenv->safeLoad();

date_default_timezone_set('Africa/Cairo');
mb_internal_encoding('UTF-8');
mb_http_output('UTF-8');

// Manually start session
$sessionLifetime = (int)($_ENV['SESSION_LIFETIME'] ?? 120);
$sessionSecure = $_ENV['SESSION_SECURE'] === 'true';
$sessionHttpOnly = $_ENV['SESSION_HTTP_ONLY'] === 'true';
$sessionSameSite = $_ENV['SESSION_SAME_SITE'] ?? 'Strict';
session_set_cookie_params([
    'lifetime' => $sessionLifetime * 60,
    'path' => '/',
    'domain' => '',
    'secure' => $sessionSecure,
    'httponly' => $sessionHttpOnly,
    'samesite' => $sessionSameSite,
]);
session_start();

// Check admin
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    exit('Unauthorized');
}

// Create DB connection
$host = $_ENV['DB_HOST'] ?? '127.0.0.1';
$port = $_ENV['DB_PORT'] ?? '3306';
$dbname = $_ENV['DB_DATABASE'] ?? 'aqarat';
$username = $_ENV['DB_USERNAME'] ?? 'root';
$password = $_ENV['DB_PASSWORD'] ?? '';
$charset = $_ENV['DB_CHARSET'] ?? 'utf8mb4';
$collation = $_ENV['DB_COLLATION'] ?? 'utf8mb4_unicode_ci';
$dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset={$charset}";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];
$pdo = new PDO($dsn, $username, $password, $options);
$pdo->exec("SET NAMES {$charset} COLLATE {$collation}");

$params = [];

$sql = "
    SELECT cm.*, p.title as property_title
    FROM contact_messages cm
    LEFT JOIN properties p ON cm.property_id = p.id
    WHERE 1=1
";

if (!empty($_GET['status']) && $_GET['status'] !== 'all') {
    $sql .= " AND cm.status = :status";
    $params['status'] = $_GET['status'];
}

if (!empty($_GET['search'])) {
    $sql .= " AND (cm.name LIKE :search OR cm.email LIKE :search OR cm.message LIKE :search OR cm.property_id LIKE :search)";
    $params['search'] = '%' . $_GET['search'] . '%';
}

if (!empty($_GET['property_id'])) {
    $sql .= " AND cm.property_id = :property_id";
    $params['property_id'] = (int)$_GET['property_id'];
}

$sql .= " ORDER BY cm.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$messages = $stmt->fetchAll();

// CSV headers
$headers = [
    'ID',
    'Name',
    'Email',
    'Phone',
    'Subject',
    'Message',
    'Property ID',
    'Property Title',
    'Status',
    'Notes',
    'Is Read',
    'IP Address',
    'Created At',
];

$statusMap = [
    'new' => 'جديد',
    'contacted' => 'تم التواصل',
    'viewing' => 'معاينة',
    'closed' => 'تم الإغلاق',
];

$filename = 'messages_' . date('Y-m-d_H-i-s') . '.csv';
header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Pragma: no-cache');
header('Expires: 0');

echo "\xEF\xBB\xBF";

$output = fopen('php://output', 'w');
fputcsv($output, $headers);

foreach ($messages as $msg) {
    fputcsv($output, [
        $msg['id'],
        $msg['name'],
        $msg['email'],
        $msg['phone'] ?? '',
        $msg['subject'] ?? '',
        $msg['message'],
        $msg['property_id'] ?? '',
        $msg['property_title'] ?? '',
        $statusMap[$msg['status']] ?? $msg['status'],
        $msg['notes'] ?? '',
        $msg['is_read'] ? 'نعم' : 'لا',
        $msg['ip_address'] ?? '',
        $msg['created_at'],
    ]);
}

fclose($output);
exit;