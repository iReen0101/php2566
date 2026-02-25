<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login LDAP</title>
</head>
<body>
    <form action="./auth_ldap.php" method="post">
        <label for="username">Login</label>
        <input type="text" name="username" id="username"><br> 
        <label for="password">Password</label>
        <input type="password" name="password" id="password"><br>
        <input type="submit" value="submit">
    </form>
</body>
</html>