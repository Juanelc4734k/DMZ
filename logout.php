<?php
session_start();

// Vulnerable: No CSRF protection on logout
session_destroy();

header('Location: index.php');
exit();
?>
