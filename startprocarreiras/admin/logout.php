<?php
// admin/logout.php
session_start();
$_SESSION['admin_autenticado'] = false;
session_destroy();
header("Location: index.php");
exit;