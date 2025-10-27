<?php
require_once __DIR__ . '/../../config/config.php';

session_destroy();
header('Location: ../../public/index.php');
exit();
?>