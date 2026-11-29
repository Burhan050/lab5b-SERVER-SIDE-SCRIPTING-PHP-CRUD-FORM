<?php
require "auth.php";
require "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (!hash_equals($_SESSION["csrf"], $_POST["csrf"] ?? "")) {
        die("Invalid request.");
    }

    $matric = $_POST["matric"] ?? "";

    if ($matric != "") {

        $sql = "DELETE FROM users WHERE matric = ?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $matric);
        $stmt->execute();

        if ($_SESSION["matric"] === $matric) {
            $_SESSION = [];
            session_destroy();

            header("Location: login.php");
            exit();
        }
    }
}

header("Location: users.php");
exit();
?>
