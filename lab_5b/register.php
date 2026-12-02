
<?php
include 'db.php';

$message = "";

if (isset($_POST['submit'])) {

    $matric = trim($_POST['matric']);
    $name = trim($_POST['name']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    if ($matric == "" || $name == "" || $password == "" || $role == "") {
        $message = "Please fill in all fields.";
    } else {

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (matric, name, password, role)
                VALUES (?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt, "ssss",
            $matric, $name, $hashedPassword, $role
        );

        try {
    if (mysqli_stmt_execute($stmt)) {
        $message = "Registration successful!";
    }
} catch (mysqli_sql_exception $e) {

    if ($e->getCode() == 1062) {
        $message = "This matric number is already registered!";
    } else {
        $message = "Registration failed. Please try again.";
    }
}

mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registration</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h2>Registration Form</h2>

<form method="POST" action="">

    Matric:
    <input type="text" name="matric" maxlength="10" required>
    <br><br>

    Name:
    <input type="text" name="name" maxlength="100" required>
    <br><br>

    Password:
    <input type="password" name="password" required>
    <br><br>

    Role:
    <select name="role" required>
        <option value="">Please select</option>
        <option value="student">student</option>
        <option value="lecturer">lecturer</option>
    </select>
    <br><br>

    <input type="submit" name="submit" value="Submit">

</form>

<p><?php echo htmlspecialchars($message); ?></p>

</body>
</html>
