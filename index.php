<?php
session_start();

if (isset($_SESSION["matric"])) {
    header("Location: users.php");
} else {
    header("Location: login.php");
}

exit();
?>
