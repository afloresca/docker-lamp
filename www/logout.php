<?php
session_start();
include 'includes/auth.php';

adminLogout();
header('Location: index.php');
exit;
?>