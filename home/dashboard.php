<?php
  session_start();
 
if (isset($_SESSION['usuario']) || isset($_SESSION['role_id'])) {
   $usuario = $_SESSION['username'];
   $rol_id = $_SESSION['role_id'];
   $id_medico = $_SESSION['id_usuario'];
   
   
} else {
   header("Location:../index.php");
   exit();
}

require_once '../config/connection.php';
$connection = new connection();
$pdo = $connection->connect();

$sql ="SELECT id, username FROM usuarios";
$stmt = $pdo->query($sql);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Control - Clínica OrienteMed</title>
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body>

    <nav class="sidebar">
        <div class="sidebar-header">
            <div class="logo-icon">+</div>
            <span class="logo-text">Orien<span>Me</span></span>
        </div>

        <ul class="nav-links">
            <li>
                <a href="dashboard.php?seccion=dashboard" class="active"><i class="fas fa-th-large"></i> <span>Dashboard</span></a>
            </li>
            
           <li class="has-submenu">
           <a href="#"><i class="fas fa-user-injured"></i> <span>Gestión de Pacientes</span> <i class="fas fa-chevron-down arrow"></i></a>
    
            <ul class="submenu">
                <li><a href="dashboard.php?seccion=nuevo-paciente">Registrar Nuevo</a></li>
                <li><a href="dashboard.php?seccion=lista-paciente">Lista de pacientes</a></li>
            </ul>
          </li>
            <li>
                <a href="dashboard.php?seccion=consultas"><i class="fas fa-stethoscope"></i> <span>Gestión de Consultas</span></a>
            </li>
            <li class="has-submenu">
                <a href="#"><i class="fas fa-user-injured"></i> <span>Gestión de citas</span> <i class="fas fa-chevron-down arrow"></i></a>
                 <ul class="submenu">
                <li><a href="dashboard.php?seccion=nueva-cita"> Nueva Cita</a></li>
                <li><a href="dashboard.php?seccion=lista-cita">Lista de Citas</a></li>
                <li><a href="dashboard.php?seccion=calendario">Calendario</a></li>
            </ul>
            </li>
            <li>
                <a href="dashboard.php?seccion=recetario"><i class="fas fa-pills"></i> <span>Recetario</span></a>
            </li>
            <li>
                <a href="dashboard.php?seccion=seguridad"><i class="fas fa-shield-alt"></i> <span>Seguridad</span></a>
            </li>
        </ul>

        <div class="sidebar-footer">
            <a href="../inicioSesion/cerrarSesion.php"><i class="fas fa-sign-out-alt"></i> <span>Cerrar Sesión</span></a>
        </div>
    </nav>

    <main class="main-content">
        <header class="top-bar">
            <h2>Panel General</h2>
            <div class="user-info">
                <span>Dr. <?php echo $usuario ?></span>
                <img src="https://via.placeholder.com/40" alt="Avatar">
            </div>
        </header>

        <section class="content-body">
    <?php
   
    $seccion = isset($_GET['seccion']) ? $_GET['seccion'] : 'dashboard';

    switch ($seccion) {
        case 'nuevo-paciente':
            include('../modulos/nuevo-paciente.php');
            break;
        
        case 'lista-paciente':
            include('../modulos/lista-paciente.php');
            break;    
            
        case 'consultas':
            echo "<h1>Gestión de Consultas</h1><p>Listado de consultas médicas realizadas.</p>";
            break;

        case 'agenda':
            echo "<h1>Agenda Médica</h1><p>Calendario de citas próximas.</p>";
            break;

        case 'recetario':
            include('../modulos/recetarios.php');
            break;     

        case 'seguridad':
            echo "<h1>cambiar contraseña</h1>";
            break;  
            
        case 'historial_paciente':
            include('../modulos/historial_paciente.php');
            break;

        case 'nueva-cita':
            include('../modulos/nueva-cita.php');
            break;
        
        case 'lista-cita':
            include('../modulos/lista-cita.php');
            break;
            
        case 'calendario':
            include('../modulos/calendario.php');
            break;    

        case 'dashboard':
        default:
            ?>
            <div class="welcome-card">
                <h1>Bienvenido de nuevo, Dr. <?php echo $usuario ?></h1>
                <p> Resumen de la actividad de hoy.</p>
            </div>
            <div class="stats-grid">
                <div class="stat-box"><h3>12</h3><p>Pacientes Hoy</p></div>
                <div class="stat-box"><h3>5</h3><p>Consultas Pendientes</p></div>
                <div class="stat-box"><h3>8</h3><p>Recetas Emitidas</p></div>
            </div>
            <?php
            break;
    }
    ?>
</section>
    </main>

</body>
</html>
