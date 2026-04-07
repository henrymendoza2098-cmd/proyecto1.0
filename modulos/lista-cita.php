<?php

require_once '../config/connection.php';

$connection = new connection();
$pdo = $connection->connect();

$sql = "SELECT c.id_cita, c.fecha, c.hora, 
               p.nombre_completo as paciente, 
               u.username as medico,
               r.nombre_representante as representante
        FROM agenda_cita c
        INNER JOIN paciente p ON c.id_paciente = p.id_paciente
        INNER JOIN usuarios u ON c.id_medico = u.id
        INNER JOIN representante r ON p.id_representante = r.id_representante
        WHERE c.fecha >= CURDATE()  
        ORDER BY c.fecha ASC, c.hora ASC";
        // el curdate() sirve para mostrar solamente las citas de hoy o posteriores las de dias pasados mo las muestra
        

$stmt = $pdo->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OrienteMed - Listado de Citas</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/lista_citas.css">
   
</head>
<body>

    <div class="container">
        <div class="header-list">
            <div>
                <h2>Citas Programadas</h2>
                <p style="color: var(--text-light); margin: 5px 0 0;">Gestión de consultas pendientes</p>
            </div>
            <a href="dashboard.php?seccion=nueva-cita" class="btn-new">
                <i class="fa-solid fa-plus-circle"></i> Nueva Cita
            </a>
        </div>

        <div class="main-list-container">
            <div class="list-header">
                <div>Horario</div>
                <div>Paciente</div>
                <div>Representante</div>
                <div>Médico</div>
                <div>Estado</div>
            </div>

            <?php 
            if($stmt->rowCount() > 0):
                while($row = $stmt->fetch(PDO::FETCH_ASSOC)): 
            ?>
                <div class="appointment-row">
                    <div class="col-time">
                        <i class="fa-regular fa-clock"></i> 
                        <?php echo date("g:i A", strtotime($row['hora'])); ?>
                        <span><?php echo date("d/m/Y", strtotime($row['fecha'])); ?></span>
                    </div>

                    <div class="col-patient">
                        <?php echo $row['paciente']; ?>
                    </div>

                    <div class="col-rep">
                        <i class="fa-solid fa-user-tie"></i>
                        <?php echo $row['representante']; ?>
                    </div>

                    <div class="col-doc">
                        <i class="fa-solid fa-user-md"></i>
                        Dr. <?php echo $row['medico']; ?>
                    </div>

                    <div>
                        <span class="status-pill">Pendiente</span>
                    </div>
                </div>
            <?php 
                endwhile; 
            else:
            ?>
                <div class="no-data">
                    <i class="fa-solid fa-calendar-xmark" style="font-size: 3rem; margin-bottom: 15px; display: block; opacity: 0.3;"></i>
                    <p>No se encontraron citas próximas en la agenda.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>