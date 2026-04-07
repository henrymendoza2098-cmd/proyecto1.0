<?php
require_once '../config/connection.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];


    $connection = new connection();
    $pdo = $connection->connect();

   
    $sql = "SELECT * FROM usuarios WHERE username = :username";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['username' => $username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    

    if ($user && password_verify($password, $user['password'])) {
        

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role_id'] = $user['role_id'];

        $_SESSION['id_usuario'] = $user['id']; 


        if ($user['role_id'] == 1 || $user['role_id'] == 2) {
            header('Location: ../home/dashboard.php');
            exit();
        } else {
            echo "Acceso denegado: Rol no reconocido.";
        }
        
    } else {
      
        echo "
        <script>
            alert('Usuario o contraseña incorrectos.');
            window.location.href = '../index.php';
        </script>
        ";
        exit();
    }
}
?>




   
