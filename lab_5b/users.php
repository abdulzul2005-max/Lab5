
<?php
session_start();

if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';

$sql = "SELECT matric, name, role FROM users";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Users List</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h2>Users List</h2>

<table border="1" cellpadding="5">
    <tr>
    <th>Matric</th>
    <th>Name</th>
    <th>Level</th>
    <th colspan="2" style="text-align: center;">Action</th>
</tr>

    <?php
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";

        echo "<td>" . htmlspecialchars($row['matric']) . "</td>";
        echo "<td>" . htmlspecialchars($row['name']) . "</td>";
        echo "<td>" . htmlspecialchars($row['role']) . "</td>";

        echo "<td>
            <a href='update.php?matric=" . urlencode($row['matric']) . "'>Update</a>
        </td>";

        echo "<td>
            <form method='POST' action='delete.php'
                  onsubmit=\"return confirm('Are you sure you want to delete this user?');\">
                <input type='hidden' name='matric' value='" . htmlspecialchars($row['matric']) . "'>
                <input type='submit' value='Delete'
                style='background-color: #333;
                color: white;
                border: none;
                padding: 5px 10px;
                cursor: pointer;'>
            </form>
        </td>";

        echo "</tr>";
    }
    ?>

</table>

</body>
</html>
