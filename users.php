
<?php
require "auth.php";
require "db.php";

$sql = "SELECT matric, name, role FROM users";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Users List</title>
</head>
<body>

<h2>Users List</h2>

<p>
    Welcome,
    <?php echo htmlspecialchars($_SESSION["name"]); ?>
</p>

<table border="1" cellpadding="5">
    <tr>
        <th>Matric</th>
        <th>Name</th>
        <th>Level</th>
        <th colspan="2">Action</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()) { ?>

    <tr>
        <td>
            <?php echo htmlspecialchars($row["matric"]); ?>
        </td>

        <td>
            <?php echo htmlspecialchars($row["name"]); ?>
        </td>

        <td>
            <?php echo htmlspecialchars($row["role"]); ?>
        </td>

        <td>
            <a href="update.php?matric=<?php
                echo urlencode($row["matric"]);
            ?>">Update</a>
        </td>

        <td>
            <form method="POST" action="delete.php"
                  onsubmit="return confirm('Delete this user?');">

                <input type="hidden" name="matric"
                    value="<?php echo htmlspecialchars($row["matric"]); ?>">

                <input type="hidden" name="csrf"
                    value="<?php echo $_SESSION["csrf"]; ?>">

                <input type="submit" value="Delete">
            </form>
        </td>
    </tr>

    <?php } ?>

</table>

<br>

<a href="logout.php">Logout</a>

</body>
</html>
