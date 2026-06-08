<?php
session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);

    if (empty($name) || empty($email)) {
        $error = "All fields are required.";
    } else {

        $_SESSION['name'] = $name;
        $_SESSION['email'] = $email;

        setcookie(
            "user_name",
            $name,
            time() + (86400 * 7),
            "/"
        );

        header("Location: dashboard.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Authentication Form</title>
</head>

<body>

    <h2>Authentication Demo</h2>

    <p style="color:red;">
        <?php echo $error; ?>
</p>
    
<form method="POST">
    
        <label>Name:</label>
        <br>
        <input type="text" name="name">
    <br><br>
   
         <label>Email:</label>
        <br>
        <input type="email" name="email">
    <br><br>

         <button type="submit">
            Submit
        </button>
    
</form>


</body>
</html>