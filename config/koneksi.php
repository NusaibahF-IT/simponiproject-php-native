<?php
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/demo_store.php';

simponi_session_start();

$conn = null;
$db_error = null;

if (!simponi_is_guest()) {
    $host = getenv('DB_HOST') ?: '127.0.0.1';
    $user = getenv('DB_USER') ?: 'root';
    $pass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : 'root';
    $db   = getenv('DB_NAME') ?: 'simponi_bps';
    $port = (int)(getenv('DB_PORT') ?: 3306);

    mysqli_report(MYSQLI_REPORT_OFF);
    $conn = @mysqli_connect($host, $user, $pass, $db, $port);
    if (!$conn) {
        $db_error = mysqli_connect_error();
    }
}

function simponi_query($conn, string $sql)
{
    if (simponi_is_guest() || !$conn) {
        return simponi_demo_query($sql);
    }
    return mysqli_query($conn, $sql);
}

function simponi_fetch_assoc($result): ?array
{
    if ($result instanceof SimponiDemoResult) {
        return $result->fetchAssoc();
    }
    if ($result instanceof mysqli_result) {
        return mysqli_fetch_assoc($result);
    }
    return null;
}

function simponi_num_rows($result): int
{
    if ($result instanceof SimponiDemoResult) {
        return $result->numRows();
    }
    if ($result instanceof mysqli_result) {
        return mysqli_num_rows($result);
    }
    return 0;
}
