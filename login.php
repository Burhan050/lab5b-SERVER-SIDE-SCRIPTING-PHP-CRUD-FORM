
<?php
session_start();
require "db.php";

$error = "";

if (isset($_POST["login"])) {
    $matric = trim($_POST["matric"]);
    $password = $_POST["password"];

    $sql = "SELECT * FROM users WHERE matric = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $matric);
    $stmt->execute();

    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user["password"])) {
        session_regenerate_id(true);

        $_SESSION["matric"] = $user["matric"];
        $_SESSION["name"] = $user["name"];
        $_SESSION["role"] = $user["role"];

        header("Location: users.php");
        exit();
    } else {
        $error = "Invalid username or password, try login again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login</title>
</head>
<body>

<h2>Login</h2>

<form method="POST">
    <table>
        <tr>
            <td>Matric:</td>
            <td>
                <input type="text" name="matric" required>
            </td>
        </tr>

        <tr>
            <td>Password:</td>
            <td>
                <input type="password" name="password" required>
            </td>
        </tr>

        <tr>
            <td></td>
            <td>
                <input type="submit" name="login" value="Login">
            </td>
        </tr>
    </table>
</form>

<p style="color:red;">
    <?php echo htmlspecialchars($error); ?>
</p>

<p>
    <a href="register.php">Register</a> here if you have not.
</p>

</body>
</html>
