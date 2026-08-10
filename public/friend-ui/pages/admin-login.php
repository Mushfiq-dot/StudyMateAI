<?php
session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = trim($_POST["password"] ?? "");

    if (
        $email === "raisazahin1708@gmail.com" &&
        $password === "raisazahin"
    ) {

        $_SESSION["admin_logged_in"] = true;

        header("Location: admin-dashboard.php");
        exit;
    }

    $error = "Invalid email or password.";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login</title>

<style>
body{
    margin:0;
    font-family:Arial,sans-serif;
    background:#f5f7fa;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}
.login-box{
    width:380px;
    background:#fff;
    padding:35px;
    border-radius:18px;
    box-shadow:0 15px 40px rgba(0,0,0,.12);
}
h2{
    margin-top:0;
}
input{
    width:100%;
    padding:13px;
    margin-top:15px;
    border:1px solid #ddd;
    border-radius:10px;
    box-sizing:border-box;
}
button{
    width:100%;
    margin-top:20px;
    padding:13px;
    background:#111827;
    color:white;
    border:none;
    border-radius:10px;
    cursor:pointer;
}
button:hover{
    background:#0f6f64;
}
.error{
    color:red;
    margin-top:10px;
}
</style>

</head>

<body>

<div class="login-box">

<h2>Admin Login</h2>

<?php if($error): ?>
<p class="error"><?php echo $error; ?></p>
<?php endif; ?>

<form method="POST">

<input
type="email"
name="email"
placeholder="Email"
required
>

<input
type="password"
name="password"
placeholder="Password"
required
>

<button type="submit">
Login
</button>

</form>

</div>

</body>
</html>