<?php
  require_once '../config/connection.php';
  session_start();

   if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $role_id = $_POST['role_id'];

  
    $connection = new connection();
    $pdo = $connection->connect();

    try {
        $sql = "INSERT INTO usuarios (username, password, role_id) VALUES (:username, :password, :role_id)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':username' => $username, ':password' => $password, ':role_id' => $role_id]);
        echo"
        <script>
        alert('usuario registardo.');
        window.location.href = '../index.php';
        </script>
        ";
        
        exit();
    } catch (PDOException $e) {
        die("Error al registrar el usuario: " . $e->getMessage());
    }
    }
    ?>