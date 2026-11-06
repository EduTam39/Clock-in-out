<?php
    session_start();
    if (!isset($_SESSION['valid_user']) || $_SESSION['valid_user'] !== true) {
        header("Location: login.html");
        exit();
    } else {
        header("Location: menu.php");
    }
?>