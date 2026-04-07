<?php
session_start();
require_once '../../config/connection.php';


if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../../index.php");
    exit();
}

$id_medico_actual = $_SESSION['id_usuario'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Datos del Tutor
    $nombre_tutor = $_POST['nombre_tutor'];
    $telefono_tutor = $_POST['telefono_tutor'];
    $correo_tutor = $_POST['correo_tutor'];
    $cedula = $_POST['cedula'];
    $n_archivo_tutor = $_FILES['imagen_tutor']['name'];  
    $archivo_tutor = $_FILES['imagen_tutor']['tmp_name']; 

    $ruta ="../../image/" .$n_archivo_tutor;
    $base_datos =" ../image/" .$n_archivo_tutor;
    move_uploaded_file($archivo_tutor, $ruta);
    
    // Datos del Paciente
    $nombre_completo = $_POST['nombre_completo'];
    $fecha_nacimiento = $_POST['fecha_nacimiento'];
    $id_genero = $_POST['id_genero'];
    $edad = $_POST['edad'];
    $estado = $_POST['estado'];
    $peso = $_POST['peso']; 
    $talla = $_POST['talla'];
    $imc = $_POST['imc'];
    $n_archivo_nino = $_FILES['imagen_nino']['name'];
    $archivo_nino = $_FILES['imagen_nino']['tmp_name'];

    $ruta2 ="../../image/" .$n_archivo_nino;
    $base_datos2 = "../image/" .$n_archivo_nino;
    move_uploaded_file($archivo_nino, $ruta2);


    // Conexión a la base de datos


    $connection = new connection();
    $pdo = $connection->connect();

    try {
       //por si no se registra uno tampoco el otro
        $pdo->beginTransaction();

        // Insertar Representante
        $sql_tutor = "INSERT INTO representante (cedula, nombre_representante,foto_tutor, telefono, correo) 
                      VALUES (:cedula, :nombre_tutor, :base_datos, :telefono_tutor, :correo_tutor)";
        $stmt = $pdo->prepare($sql_tutor);
        $stmt->execute([
            ':cedula'         => $cedula, 
            ':nombre_tutor'   => $nombre_tutor, 
            ':base_datos'     => $base_datos,
            ':telefono_tutor' => $telefono_tutor, 
            ':correo_tutor'   => $correo_tutor
        ]);

        $id_representante = $pdo->lastInsertId();

        //Insertar Paciente vinculado al médico y al representante
        $sql = "INSERT INTO paciente (nombre_completo,foto, edad, fecha_nacimiento, id_genero, id_representante, estado, id_medico, peso, talla, imc) 
        VALUES (:nombre_completo,:base_datos2, :edad, :fecha_nacimiento, :id_genero, :id_representante, :estado, :id_med, :peso, :talla, :imc)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nombre_completo'  => $nombre_completo, 
            ':base_datos2'      => $base_datos2,
            ':edad'             => $edad, 
            ':fecha_nacimiento' => $fecha_nacimiento, 
            ':id_genero'        => $id_genero, 
            ':id_representante' => $id_representante,
            ':estado'           => $estado,
            ':id_med'           => $id_medico_actual,
            ':peso'             => $peso,
            ':talla'            => $talla,
            ':imc'              => $imc
        ]);

    // Confirmamos todos los cambios
        $pdo->commit();

        echo "<script>alert('Paciente registrado exitosamente.'); 
        window.location.href = '../../home/dashboard.php?seccion=nuevo-paciente';</script>";
        exit();

    } catch (PDOException $e) {
        // en caso de que falle  se revierte lox cambios para que no haya paciente sin representante
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        die("Error al registrar: " . $e->getMessage());
    }
}
?>