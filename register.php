<?php
require "db.php";

$message = "";

if (isset($_POST["submit"])) {
    $matric = trim($_POST["matric"]);
    $name = trim($_POST["name"]);
    $password = $_POST["password"];
    $role = $_POST["role"];

    if ($matric == "" || $name == "" ||
        $password == "" ||
        !in_array($role, ["student", "lecturer"], true)) {

        $message = "Please enter valid details.";

    } else {
        $password = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users
                (matric, name, password, role)
                VALUES (?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $matric, $name, $password, $role);

        try {
            $stmt->execute();
            $message = "Registration successful!";
        } catch (mysqli_sql_exception $e) {
            $message = "Registration failed. Check your matric number.";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Registration</title>
</head>
<body>

<h2>Registration</h2>

<form method="POST">
    <table>
        <tr>
            <td>Matric:</td>
            <td>
                <input type="text" name="matric"
                       maxlength="10" required>
            </td>
        </tr>

        <tr>
            <td>Name:</td>
            <td>
                <input type="text" name="name"
                       maxlength="100" required>
            </td>
        </tr>

        <tr>
            <td>Password:</td>
            <td>
                <input type="password" name="password" required>
            </td>
        </tr>

        <tr>
            <td>Role:</td>
            <td>
                <select name="role" required>
                    <option value="">Please select</option>
                    <option value="student">Student</option>
                    <option value="lecturer">Lecturer</option>
                </select>
            </td>
        </tr>

        <tr>
            <td></td>
            <td>
                <input type="submit" name="submit" value="Submit">
            </td>
        </tr>
    </table>
</form>

<p><?php echo htmlspecialchars($message); ?></p>

<a href="login.php">Login</a>

</body>
</html>
