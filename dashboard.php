<?php
session_start();

if (!isset($_SESSION['name']) || !isset($_SESSION['email'])) {
    header("Location: form.php");
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Dashboard</title>
</head>

<body>

    <h1>Dashboard</h1>

    <h3>Welcome, <?php echo $_SESSION['name']; ?></h3>

    <p>Email: <?php echo $_SESSION['email']; ?></p>

    <hr>

    <h3>Session Data</h3>

    <pre>
<?php
print_r($_SESSION);
?>
</pre>

    <hr>

    <h3>Cookie Data</h3>

    <?php

    if (isset($_COOKIE['user_name'])) {
        echo "Cookie Value: " . $_COOKIE['user_name'];
    } else {
        echo "Cookie not found.";
    }

    ?>

    <br><br>

    <a href="logout.php">Logout</a>

</body>

</html>