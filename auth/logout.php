<?php
require_once __DIR__ . '/../config/session.php';

simponi_clear_auth_session();
header("Location: ../index.php");
exit;
