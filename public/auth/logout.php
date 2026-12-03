<?php
require __DIR__ . '/../../src/bootstrap.php';
csrf_check();
log_activity('logout', 'Owner logged out');
$_SESSION = [];
session_destroy();
redirect('/');
