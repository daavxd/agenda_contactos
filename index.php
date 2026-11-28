<?php
session_start();
if (isset($_SESSION['id_user'])) {
    header("Location: dashboard_db.php");
} else {
    header("Location: login_db.php");
}
exit();
?>