<?php
session_start();
require_once '../config/connection.php';


if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../../index.php");
    exit();
}



if ($_SERVER['REQUEST_METHOD'] == 'POST'){
    $id_paciente = $_POST['id_paciente'];
    $id_medico = $_POST['id_medico'];
    $fecha_cita = $_POST['fecha_cita'];
    $hora_cita = $_POST['hora_cita'];
    //aun no se sabe si se va a dejar el registro del id representante
    $id_representante = $_POST['id_representante'];
    

    $connection = new connection();
    $pdo = $connection->connect();
    try{
        $pdo->beginTransaction();
        $sql = "INSERT INTO agenda_cita (id_paciente, id_medico, fecha, hora, id_representante) 
                VALUES (:id_p, :id_m, :fecha, :hora, :id_r)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':id_p' => $id_paciente,
            ':id_m' => $id_medico,
            ':fecha' => $fecha_cita,
            ':hora' => $hora_cita,
            ':id_r' => $id_representante
        ]);
        $pdo->commit();
        echo "<script>alert('Cita registrada exitosamente.'); 
        window.location.href = '../home/dashboard.php?seccion=nueva-cita';</script>";
        exit();
        } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        die("Error al registrar: " . $e->getMessage());
    }
}


