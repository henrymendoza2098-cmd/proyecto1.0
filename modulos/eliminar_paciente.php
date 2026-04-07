<?php
require_once '../config/connection.php';

if (isset($_GET['id'])) {
    $id_paciente = $_GET['id'];

    $connection = new connection();
    $pdo = $connection->connect();

    try {

        $query_rep = $pdo->prepare("SELECT id_representante FROM paciente WHERE id_paciente = :id");
        $query_rep->execute([':id' => $id_paciente]);
        $paciente = $query_rep->fetch(PDO::FETCH_ASSOC);

        if ($paciente) {
            $id_rep = $paciente['id_representante'];


            $stmt_del_paciente = $pdo->prepare("DELETE FROM paciente WHERE id_paciente = :id");
            $stmt_del_paciente->execute([':id' => $id_paciente]);


            $query_check = $pdo->prepare("SELECT COUNT(*) as total FROM paciente WHERE id_representante = :id_rep");
            $query_check->execute([':id_rep' => $id_rep]);
            $conteo = $query_check->fetch(PDO::FETCH_ASSOC);


            if ($conteo['total'] == 0) {
                $stmt_del_rep = $pdo->prepare("DELETE FROM representante WHERE id_representante = :id_rep");
                $stmt_del_rep->execute([':id_rep' => $id_rep]);
            }


            header("Location: ../home/dashboard.php?seccion=lista-paciente&msg=eliminado");
            exit();
        } else {
   
            header("Location: ../home/dashboard.php?seccion=lista-paciente&msg=no_encontrado");
            exit();
        }

    } catch (PDOException $e) {

        die("Error de base de datos: " . $e->getMessage());
    }
} else {
    header("Location: ../home/dashboard.php?seccion=lista-paciente");
    exit();
}
?>