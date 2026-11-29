<?php
require "auth.php";
require "db.php";

$matric = $_GET["matric"] ?? "";
$error = "";

if ($matric == "") {
    header("Location: users.php");
    exit();
}

if (isset($_POST["update"])) {
    if (!hash_equals($_SESSION["csrf"], $_POST["csrf"] ?? "")) {
        die("Invalid request.");
    }

    $name = trim($_POST["name"]);
    $role = $_POST["role"];

    if ($name == "" ||
        !in_array($role, ["student", "lecturer"], true)) {

        $error = "Please enter valid details.";

    } else {
        $sql = "UPDATE users
                SET name = ?, role = ?
                WHERE matric = ?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $name, $role, $matric);
        $stmt->execute();

        if ($_SESSION["matric"] === $matric) {
            $_SESSION["name"] = $name;
            $_SESSION["role"] = $role;
        }

        header("Location: users.php");
        exit();
    }
}

$sql = "SELECT * FROM users WHERE matric = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $matric);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    die("User not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Update User</title>
</head>
<body>

<h2>Update User</h2>

<p><?php echo htmlspecialchars($error); ?></p>

<form method="POST">

    <input type="hidden" name="csrf"
           value="<?php echo $_SESSION["csrf"]; ?>">

    <table>
        <tr>
            <td>Matric:</td>
            <td>
                <input type="text" name="matric"
                    value="<?php echo htmlspecialchars($user["matric"]); ?>"
                    readonly>
            </td>
        </tr>

        <tr>
            <td>Name:</td>
            <td>
                <input type="text" name="name"
                    value="<?php echo htmlspecialchars($user["name"]); ?>"
                    maxlength="100" required>
            </td>
        </tr>

        <tr>
            <td>Access Level:</td>
            <td>
                <select name="role" required>

                    <option value="student"
                        <?php
                        if ($user["role"] == "student") {
                            echo "selected";
                        }
                        ?>>
                        Student
                    </option>

                    <option value="lecturer"
                        <?php
                        if ($user["role"] == "lecturer") {
                            echo "selected";
                        }
                        ?>>
                        Lecturer
                    </option>

                </select>
            </td>
        </tr>

        <tr>
            <td></td>
            <td>
                <input type="submit" name="update" value="Update">

                <a href="users.php">Cancel</a>
            </td>
        </tr>
    </table>

</form>

</body>
</html>
