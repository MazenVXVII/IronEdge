<?php
require 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $tel = $_POST['tel'] ?? null;
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $notifications = isset($_POST['notifications']) ? 1 : 0;
    
    if ($password !== $confirm_password) {
        echo "<script>
            alert('Les mots de passe ne correspondent pas.');
            window.history.back();
        </script>";
        exit;
    }
    
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    try {
        $stmt = $pdo->prepare("INSERT INTO users (nom, prenom, email, tel, password, notifications) 
                              VALUES (:nom, :prenom, :email, :tel, :password, :notifications)");
        $stmt->execute([
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':email' => $email,
            ':tel' => $tel,
            ':password' => $hashed_password,
            ':notifications' => $notifications
        ]);
        
        echo "<script>
            alert('Compte créé avec succès!');
            window.location.href = 'IronEdge.html#My IE';
        </script>";
    } catch (PDOException $e) {
        echo "<script>
            alert('Erreur: Cet email existe déjà.');
            window.history.back();
        </script>";
    }
}
?>