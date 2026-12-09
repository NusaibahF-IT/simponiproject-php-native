<?php
require_once __DIR__ . '/../config/session.php';

simponi_set_auth_session([
    'id' => 0,
    'username' => 'guest',
    'nama' => 'Guest Demo',
    'role' => 'guest',
]);

header("Location: ../dashboard/index.php");
exit;
