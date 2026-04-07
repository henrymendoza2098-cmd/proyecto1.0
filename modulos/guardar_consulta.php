<?php
session_start();
require_once '../config/connection.php';


if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST'){

    $id_paciente  = $_POST['id_paciente'];
    $id_medico    = $_SESSION['id_usuario']; // El médico que tiene la sesión abierta
    $motivo       = trim($_POST['motivo']);
    $diagnostico  = trim($_POST['diagnostico']);
    $tratamiento  = trim($_POST['tratamiento']);
    $proxima_cita = !empty($_POST['proxima_cita']) ? $_POST['proxima_cita'] : null;

$connection = new connection();
$pdo = $connection->connect();  

try{

$sql = "INSERT INTO consultas (id_paciente, id_medico, motivo, diagnostico, tratamiento, proxima_cita, fecha_consulta) 
                VALUES (:id_p, :id_m, :motivo, :diag, :trat, :prox, NOW())";
        
        $stmt = $pdo->prepare($sql);
        
        $stmt->execute([
            ':id_p'    => $id_paciente,
            ':id_m'    => $id_medico,
            ':motivo'  => $motivo,
            ':diag'    => $diagnostico,
            ':trat'    => $tratamiento,
            ':prox'    => $proxima_cita
        ]);


        // 4. Redireccionar con éxito al historial del paciente
        echo "<script>
                alert('Consulta registrada correctamente.');
                window.location.href = '../home/dashboard.php?seccion=historial_paciente&id=" . $id_paciente . "';
              </script>";
        exit();

}catch (PDOException $e) {
        die("Error al guardar la consulta: " . $e->getMessage());
    }

}else{
    header("Location: ../home/dashboard.php?seccion=lista-paciente");
    exit();
}





