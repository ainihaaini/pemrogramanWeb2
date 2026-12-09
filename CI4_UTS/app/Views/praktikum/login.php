<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h2>Form Login</h2>
<?php if (isset($_GET['error'])): ?><p style="color:red">Username atau password salah.</p><?php endif; ?>

<form action="prosesLogin.php" method="post">

    Username :
    <input type="text" name="username">
    <br><br>

    Password :
    <input type="password" name="password">
    <br><br>

    <input type="submit" value="Login">

</form>

</body>
</html>