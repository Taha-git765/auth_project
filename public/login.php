<?php
    require_once '../config/database.php';

    $error = '';

    if($_SERVER['REQUEST_METHOD'] === 'POST'){

        $username = $_POST['username'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $rememberMe = isset($_POST['rememberMe']);

        if(){}

    }
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auth_app</title>
</head>
<body>
    <form action="login.php" method="POST">
        <label>Username: </label>
        <input type="text" name="username" required><br>
        <label>Email: </label>
        <input type="email" name="email" required><br>
        <label>Mot de passe: </label>
        <input type="password" name="password" required><br>
        <label>
            <input type="checkbox" name="rememberMe"> Se souvenir de moi
        </label><br>
        <button type="submit">Se connecter</button>
        <p>Pas inscrit? <a href="register.php">S'inscrire</a></p>
    </form>
</body>
</html>