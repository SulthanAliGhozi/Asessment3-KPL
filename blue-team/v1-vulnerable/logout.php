<?php
/**
 * Logout — hapus session dan redirect ke beranda
 */
require_once __DIR__ . '/config.php';

session_destroy();
header('Location: index.php');
exit;
