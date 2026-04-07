<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OrienteMed </title>
   
    <link rel="stylesheet" href="../css/pacientes.css">
</head>
<body>
    <div class="chalkboard-dust"></div>
    
    <div class="main-wrapper">
        <div class="form-card chalkboard-card">
            <header class="header chalk-title-row">
              
                <div class="titles">
                    
                    <span class="chalk-text-white-sub-stroke"><h2><i class="fas fa-users"></i> Listado de Pacientes</h2></span>
                </div>
            </header>
        
            <div class="main-wrapper-list">
    <div class="table-card">
        <header class="table-header">
            <div class="table-title">
                
               
            </div>
            <a href="dashboard.php?seccion=nuevo-paciente" class="btn-add">
                <i class="fas fa-plus"></i> Nuevo Paciente
            </a>
        </header>

        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre Completo</th>
                        <th>Género</th>
                        <th>Edad</th>
                        <th>Representante</th>
                        <th>Teléfono</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    require_once '../config/connection.php';
           
                    $connection = new connection();
                    $pdo = $connection->connect();
                    $id_medico_sesion = $_SESSION['id_usuario'];

                   
                $rol_id = $_SESSION['role_id']; 
                
                 
//si entra un medico mostrar solos los pacientes con su id_medico
                 if($rol_id == 1){
                        $sql = "SELECT * FROM paciente  
                                                   INNER JOIN genero ON paciente.id_genero = genero.id_genero
                                                   INNER JOIN representante ON paciente.id_representante = representante.id_representante
                                                   WHERE id_medico = :id_med";
                   $stmt = $pdo->prepare($sql);
                    $stmt->execute([':id_med' => $id_medico_sesion]);
                 }
//si entra un asistente mostrar todos los pacientes
                 else{
                     $sql = "SELECT * FROM paciente  
                                                   INNER JOIN genero ON paciente.id_genero = genero.id_genero
                                                   INNER JOIN representante ON paciente.id_representante = representante.id_representante";
                   $stmt = $pdo->query($sql);

                 }
                
                    

                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        ?>
                        <tr>
                        <td><?php echo $row['id_paciente']; ?></td>
                        <td><?php echo $row['nombre_completo']; ?></td>
                        <td><?php echo $fecha_nacimiento = $row['nombre_genero']; ?></td>
                        <td><?php echo $row['edad']; ?></td>
                        <td><?php echo $row['nombre_representante']; ?></td>
                        <td><?php echo $row['telefono']; ?></td>
                        <td><?php echo $row['estado']; ?></td>
                      
                            <td class="actions">
                           
                        <button onclick="abrirModalEditar(
                        '<?php echo $row['id_paciente']; ?>', 
                        '<?php echo $row['nombre_completo']; ?>', 
                        '<?php echo $row['cedula']; ?>', 
                        '<?php echo $row['nombre_representante']; ?>', 
                        '<?php echo $row['telefono']; ?>',
                        '<?php echo $row['correo']; ?>',
                        '<?php echo $row['estado']; ?>'
                        )" 
                        class="btn-icon edit" title="Editar">
                        <i class="fas fa-edit"></i>
                    </button>
                           
                            <a  href="dashboard.php?seccion=historial_paciente&id=<?php echo $row['id_paciente']; ?>" class="btn-icon view" title="Ver Historia"><i class="fas fa-eye"></i></a>
                            
                            <a href="../modulos/eliminar_paciente.php?id=<?php echo $row['id_paciente']; ?>" 
                            class="btn-icon delete" 
                            title="Eliminar" 
                            onclick="return confirm('¿Estás seguro de eliminar a este paciente? Esta acción no se puede deshacer.');">
                                <i class="fas fa-trash-alt"></i>
                            </a>
                        </td>
                        
                        </tr>
       
                        <?php
                    }
                    ?>
                  
                    </tbody>
            </table>
        </div>
    </div>
</div>
             
        </div>
    </div>

</div>
  <div id="modalEditar" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Actualizar Datos: <span id="nombreTitulo"></span></h3>
            <button class="close-btn" onclick="cerrarModalEditar()">&times;</button>
        </div>
        
        <form action="../modulos/actualizar_paciente.php" method="POST">
            <input type="hidden" name="id_paciente" id="edit_id_paciente">
            
            
            <div class="field">
                <label>Nombre del Paciente</label>
                <input type="text" name="nombre_completo" id="edit_nombre" required>
            </div>
            
            
            <div class="grid">
                <div class="field">
                    <label>Cédula Representante</label>
                    <input type="text" name="cedula" id="edit_cedula" required>
                </div>
                <div class="field">
                    <label>Nombre Representante</label>
                    <input type="text" name="nombre_representante" id="edit_rep" required>
                </div>
            </div>

            <div class="grid">
                <div class="field">
                    <label>Teléfono</label>
                    <input type="text" name="telefono" id="edit_tel" required>
                </div>
                  <div class="field">
                <label>Correo</label>
                <input type="text" name="correo" id="edit_correo" required>
            </div>
                <div class="field">
                    <label>Estado</label>
                    <input type="text" name="estado" id="edit_estado" required>
                </div>
            </div>

            <button type="submit" class="btn-save-black-stroke">Actualizar Información</button>
        </form>
    </div>
</div>
<script>
function abrirModalEditar(id, nombre, cedula, representante, telefono,correo, estado) {

    document.getElementById('modalEditar').style.display = 'flex';
    
   
    document.getElementById('edit_id_paciente').value = id;
    document.getElementById('nombreTitulo').innerText = nombre;
    document.getElementById('edit_nombre').value = nombre;
    document.getElementById('edit_cedula').value = cedula;
    document.getElementById('edit_rep').value = representante;
    document.getElementById('edit_tel').value = telefono;
    document.getElementById('edit_correo').value = correo;
    document.getElementById('edit_estado').value = estado;
}

function cerrarModalEditar() {
    document.getElementById('modalEditar').style.display = 'none';
}


window.onclick = function(event) {
    let modal = document.getElementById('modalEditar');
    if (event.target == modal) {
        cerrarModalEditar();
    }
}
</script>
</body>
</html>