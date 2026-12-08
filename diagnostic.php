<?php
// diagnostic.php - temporary debugging file
// DELETE THIS FILE AFTER FIXING THE ISSUE

error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');

echo "<h1>Diagnostic Report - Arkan Real Estate</h1>";
echo "<h2>PHP Info</h2>";
echo "PHP Version: " . phpversion() . "<br>";

echo "<h2>Environment Test</h2>";
$dotenvPath = __DIR__ . '/.env';
echo ".env exists: " . (file_exists($dotenvPath) ? 'YES' : 'NO') . "<br>";

if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
    try {
        $dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
        $dotenv->safeLoad();
        echo ".env loaded: YES<br>";
    } catch (Exception $e) {
        echo ".env loaded: NO - " . $e->getMessage() . "<br>";
    }
} else {
    echo "vendor/autoload.php: NOT FOUND<br>";
}

echo "<h2>DB Variables</h2>";
echo "DB_HOST: " . ($_ENV['DB_HOST'] ?? 'NOT SET') . "<br>";
echo "DB_DATABASE: " . ($_ENV['DB_DATABASE'] ?? 'NOT SET') . "<br>";
echo "DB_USERNAME: " . ($_ENV['DB_USERNAME'] ?? 'NOT SET') . "<br>";
echo "DB_PASSWORD: " . (isset($_ENV['DB_PASSWORD']) ? 'SET (hidden)' : 'NOT SET') . "<br>";

echo "<h2>Database Connection Test</h2>";
try {
    $host = $_ENV['DB_HOST'] ?? '127.0.0.1';
    $port = $_ENV['DB_PORT'] ?? '3306';
    $dbname = $_ENV['DB_DATABASE'] ?? 'aqarat';
    $username = $_ENV['DB_USERNAME'] ?? 'root';
    $password = $_ENV['DB_PASSWORD'] ?? '';
    $charset = $_ENV['DB_CHARSET'] ?? 'utf8mb4';

    $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset={$charset}";
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    echo "Connection: SUCCESS<br>";

    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    echo "Tables: " . implode(', ', $tables) . "<br>";

    $count = $pdo->query("SELECT COUNT(*) FROM settings")->fetchColumn();
    echo "Settings count: " . $count . "<br>";

    $countProps = $pdo->query("SELECT COUNT(*) FROM properties")->fetchColumn();
    echo "Properties count: " . $countProps . "<br>";

} catch (PDOException $e) {
    echo "Connection: FAILED<br>";
    echo "Error: " . $e->getMessage() . "<br>";
    echo "Code: " . $e->getCode() . "<br>";
}

echo "<h2>Session Test</h2>";
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
echo "Session: " . (session_id() ? 'WORKING - ' . session_id() : 'FAILED') . "<br>";

echo "<h2>Writable Directories</h2>";
$dirs = ['public/uploads', 'public/uploads/properties'];
foreach ($dirs as $dir) {
    $path = __DIR__ . '/' . $dir;
    echo "$dir: " . (is_dir($path) ? 'EXISTS' : 'MISSING') .
         " | Writable: " . (is_writable($path) ? 'YES' : 'NO') . "<br>";
}

echo "<hr><p><small>⚠️ DELETE THIS FILE AFTER USE!</small></p>";
