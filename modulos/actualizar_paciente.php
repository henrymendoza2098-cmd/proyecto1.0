<?php
session_start();
require_once '../config/connection.php';


if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../../index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $id_paciente = $_POST['id_paciente'];
    $nombre_paci = trim($_POST['nombre_completo']);
    $cedula_rep  = trim($_POST['cedula']);
    $nombre_rep  = trim($_POST['nombre_representante']);
    $telefono    = trim($_POST['telefono']);
    $correo      = trim($_POST['correo']);
    $estado      = trim($_POST['estado']);

    $connection = new connection();
    $pdo = $connection->connect();

    try {
       
        $pdo->beginTransaction();

     
        $sql_paci = "UPDATE paciente SET 
                        nombre_completo = :nom_p, 
                        estado = :est 
                     WHERE id_paciente = :id_p";
        
        $stmt_paci = $pdo->prepare($sql_paci);
        $stmt_paci->execute([
            ':nom_p' => $nombre_paci,
            ':est'   => $estado,
            ':id_p'  => $id_paciente
        ]);

   
        $query_get_rep = $pdo->prepare("SELECT id_representante FROM paciente WHERE id_paciente = :id_p");
        $query_get_rep->execute([':id_p' => $id_paciente]);
        $res_rep = $query_get_rep->fetch(PDO::FETCH_ASSOC);
        $id_representante = $res_rep['id_representante'];

   
        $sql_rep = "UPDATE representante SET 
                        cedula = :ced, 
                        nombre_representante = :nom_r, 
                        telefono = :tel,
                        correo = :correo
                    WHERE id_representante = :id_r";
        
        $stmt_rep = $pdo->prepare($sql_rep);
        $stmt_rep->execute([
            ':ced'   => $cedula_rep,
            ':nom_r' => $nombre_rep,
            ':tel'   => $telefono,
            ':correo'=> $correo,
            ':id_r'  => $id_representante
        ]);

  
        $pdo->commit();

        echo "<script>
                alert('¡Datos actualizados con éxito!');
                window.location.href = '../home/dashboard.php?seccion=lista-paciente';
              </script>";
        exit();

    } catch (PDOException $e) {
  
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        die("Error crítico al actualizar: " . $e->getMessage());
    }
} else {
    header("Location: ../home/dashboard.php");
    exit();
}
?>