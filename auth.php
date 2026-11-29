<?php
session_start();

if (!isset($_SESSION["matric"])) {
    header("Location: login.php");
    exit();
}

if (!isset($_SESSION["csrf"])) {
    $_SESSION["csrf"] = bin2hex(random_bytes(32));
}