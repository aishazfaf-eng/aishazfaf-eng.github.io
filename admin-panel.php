<?php
session_start();
include 'config.php';

if (is_admin()) {
    header('Location: admin/dashboard.php');
} else {
    header('Location: admin/login.php');
}
exit();
?>

