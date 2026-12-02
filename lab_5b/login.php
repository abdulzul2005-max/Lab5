
<?php
session_start();
include 'db.php';

$error = "";

if (isset($_POST['login'])) {

    $matric = trim($_POST['matric']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE matric = ?";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "s", $matric);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {

        $_SESSION['matric'] = $user['matric'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];

        header("Location: users.php");
        exit();

    } else {
        $error = "Invalid matric number or password!";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>

<body>

<h2>Login</h2>

<form method="POST" action="">

    Matric:
    <input type="text" name="matric" required>
    <br><br>

    Password:
    <input type="password" name="password" required>
    <br><br>

    <input type="submit" name="login" value="Login">

</form>

<p style="color:red;">
    <?php echo htmlspecialchars($error); ?>
</p>

<p>
    Don't have an account?
    <a href="register.php">Register here</a>
</p>

</body>
</html>
