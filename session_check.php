<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: session_login.html");
    exit();
}
?>