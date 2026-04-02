<?php
    require_once '../config/database.php';

    $error = '';

   if($_SERVER['REQUEST_METHOD'] === 'POST'){

        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];

        if(empty($username) || empty($email) || empty($password)){
            $error = "Tous les champs sont obligatoires!";
        }
        else{
            $requete1 = "SELECT * FROM users WHERE username = :username OR email = :email";
            $stmt = $pdo->prepare($requete1);
            $stmt->execute([
                ':username' => $username,
                ':email' => $email
            ]);

            if($stmt->fetch())
                $error = "Cette utilisateur existe deja!";
            else{

                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                $requete2 = "INSERT INTO users(username, email, password) VALUES(:username, :email, :password)";
                $stmt = $pdo->prepare($requete2);
                $stmt->execute([
                    ':username' => $username,
                    ':email' => $email,
                    ':password' => $hashedPassword
                ]);

                header('Location: login.php');
                exit;
            }    
        }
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
    <?php if($error): ?>
        <p style="color: red;"><?php echo $error ?></p>
    <?php endif; ?>
    <form action="register.php" method="POST">
        <label>Username: </label>
        <input type="text" name="username" required><br>
        <label>Email: </label>
        <input type="email" name="email" required><br>
        <label>Mot de passe: </label>
        <input type="password" name="password" required><br>
        <button type="submit">S'inscrire</button>
    </form>
    <p>Deja inscrit? <a href="login.php">Connectez-vous</a></p>
</body>
</html>