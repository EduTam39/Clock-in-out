<?php
    session_start();
    if (isset($_SESSION['valid_user']) && $_SESSION['valid_user'] === true) {
        unset($_SESSION['valid_user']);
        unset($_SESSION['logged_user']);
        header("Location: login.php");
        session_destroy();
        exit();
    }
?>