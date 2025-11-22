<?php
require 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            session_start();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_name'] = $user['prenom'] . ' ' . $user['nom'];
            
            echo "<script>
            localStorage.setItem('loggedIn', 'true');
            localStorage.setItem('username', '" . addslashes($user['prenom']) . "');
            window.location.href = 'IronEdge.html#Accueil';
        </script>";
        } else {
            echo "<script>
                alert('Email ou mot de passe incorrect.');
                window.history.back();
            </script>";
        }
    } catch (PDOException $e) {
        echo "<script>
            alert('Erreur de connexion.');
            window.history.back();
        </script>";
    }
}
?>