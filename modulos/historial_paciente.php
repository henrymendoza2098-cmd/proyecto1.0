
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Historial Clínico</title>
    <link rel="stylesheet" href="../css/historial_paciente.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <div class="history-container">

    <?php
require_once '../config/connection.php';

    $connection = new connection();
    $pdo = $connection->connect();
    $id_paciente = $_GET['id'];

         $sql = "SELECT * FROM paciente  
                   INNER JOIN genero ON paciente.id_genero = genero.id_genero
                   INNER JOIN representante ON paciente.id_representante = representante.id_representante
                    WHERE id_paciente = :id_paci";
     $stmt = $pdo->prepare($sql);
      $stmt->execute([':id_paci' => $id_paciente]);
        
  while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    ?>
     <aside class="patient-sidebar">
    <div class="fichas-flex-container">
        
        <div class="ficha-seccion">
            <div class="card">
                <img src="<?php echo $row['foto']; ?>" alt="Foto de perfil">
            </div>
            
           

            <div class="info-card">
                <div class="info-section">
                    <h2>Nombre Paciente:</h2>
            <h3><?php echo $row['nombre_completo']; ?></h3>
           
            <h3>.</h3>
                    <span class="info-label">Edad</span>
                    <span class="info-value"><i class="fa-solid fa-cake-candles"></i> <?php echo $row['edad']; ?></span>
                    <span class="info-label">fecha de Nacimiento</span>
                    <span class="info-value"><i class="fa-solid fa-calendar-day"></i> <?php echo $row['fecha_nacimiento']; ?></span>
                </div>
                <div class="info-section">
                    <span class="info-label">Peso / Talla</span>
                    <span class="info-value"><i class="fa-solid fa-weight-scale"></i> <?php echo $row['peso']; ?>kg / <?php echo $row['talla']; ?>cm</span>
                </div>
            </div>
        </div>

        <div class="ficha-seccion">
            <div class="card">
                <img src="<?php echo $row['foto_tutor']; ?>" alt="Foto Representante">
            </div>
           
                 
                   
               
            
            <div class="info-card" style="background: #f8fafc; border: 1px dashed #cbd5e1;">
                  <h2>Nombre Tutor:</h2>
                    <h3><?php echo $row['nombre_representante']; ?>
                    <h3>.</h3>
                <div class="info-section">
                    <span class="info-label">Documento / Cédula</span>
                    <span class="info-value"><i class="fa-solid fa-id-card"></i> <?php echo $row['cedula']; ?></span>
                </div>
                <div class="info-section">
                    <span class="info-label">Contacto</span>
                    <span class="info-value"><i class="fa-solid fa-phone"></i> <?php echo $row['telefono']; ?></span>
                </div>
                <div class="info-section">
                    <span class="info-label">Correo</span>
                    <span class="info-value"><i class="fa-solid fa-envelope"></i> <?php echo $row['correo']; ?></span>
                </div>
            </div>
        </div>

    </div> </aside>
        


                        <?php
                        $id_paci_actual = $row['id_paciente'];
                        $nombre_paci_actual = $row['nombre_completo'];
                }
                ?>


        <main class="main-history">
            
            <div class="history-nav">
                <div class="nav-slider" id="slider"></div>
                <button class="nav-tab active" onclick="switchTab('consultas', 0)">
                    <i class="fa-solid fa-stethoscope"></i> Consultas
                </button>
                <button class="nav-tab" onclick="switchTab('recetario', 1)">
                    <i class="fa-solid fa-pills"></i> Recetario
                </button>
            </div>

            <section id="consultas" class="tab-content active">
                <button class="btn-full-action" onclick="abrirModal(<?php echo $id_paci_actual; ?>, '<?php echo $nombre_paci_actual; ?>')">
            <i class="fas fa-stethoscope"></i> 
            Registrar Nueva Consulta
        </button>
                

              <?php


    $sql_consultas = "SELECT c.*, u.username as nombre_medico 
                      FROM consultas c 
                      INNER JOIN usuarios u ON c.id_medico = u.id 
                      WHERE c.id_paciente = :id_p 
                      ORDER BY c.fecha_consulta DESC";
    
    $stmt_c = $pdo->prepare($sql_consultas);
    $stmt_c->execute([':id_p' => $id_paciente]);

    if ($stmt_c->rowCount() > 0) {
        while ($consulta = $stmt_c->fetch(PDO::FETCH_ASSOC)) {
            ?>
            <div class="history-item">
                <div class="item-header">
                    <span class="item-date"><?php echo date('d/m/Y - H:i', strtotime($consulta['fecha_consulta'])); ?></span>
                    <span class="item-doctor">Dr. <?php echo $consulta['nombre_medico']; ?></span>
                </div>
                <div class="item-body">
                    <strong>Motivo:</strong> <?php echo $consulta['motivo']; ?><br>
                    <strong>Diagnóstico:</strong> <?php echo $consulta['diagnostico']; ?><br>
                    <strong>Tratamiento:</strong> <?php echo $consulta['tratamiento']; ?>
                    <?php if($consulta['proxima_cita']): ?>
                        <br><small><strong>Próxima cita:</strong> <?php echo date('d/m/Y', strtotime($consulta['proxima_cita'])); ?></small>
                    <?php endif; ?>
                </div>
            </div>
            <?php
        }
    } else {
        echo "<p class='text-muted'>No hay consultas registradas para este paciente.</p>";
    }
    ?>
            </section>



            <section id="recetario" class="tab-content">
                

                <div class="history-item" style="border-left: 5px solid #3b82f6;">
                    <div class="item-header">
                        <span class="item-date">20 de Marzo, 2026</span>
                        <span class="item-doctor">Tratamiento Actual</span>
                    </div>
                    <div class="item-body">
                        <i class="fa-solid fa-capsules"></i> <strong>Acetaminofén Jarabe:</strong> 5ml cada 6 horas por 3 días.<br>
                        <i class="fa-solid fa-droplet"></i> <strong>Suero Oral:</strong> Libre demanda.
                    </div>
                </div>
            </section>

        </main>
    </div>



   
        <div id="modalConsulta" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Nueva Consulta: <span id="nombrePacienteModal"></span></h3>
            <button class="close-btn" onclick="cerrarModal()">&times;</button>
        </div>
        
        <form action="../modulos/guardar_consulta.php" method="POST">
            <input type="hidden" name="id_paciente" id="idPacienteInput">
            
            <div class="field">
                <label>Motivo de la Consulta</label>
                <input type="text" name="motivo" required placeholder="Ej: Control de rutina">
            </div>
            
            <div class="field">
                <label>Diagnóstico / Observaciones</label>
                <textarea name="diagnostico" rows="4" required placeholder="Escriba el diagnóstico aquí..."></textarea>
            </div>
            
            <div class="grid">
                <div class="field">
                    <label>Tratamiento Sugerido</label>
                    <input type="text" name="tratamiento" placeholder="Medicamentos o indicaciones">
                </div>
                <div class="field">
                    <label>Próxima Cita (Opcional)</label>
                    <input type="date" name="proxima_cita">
                </div>
            </div>

            <button type="submit" class="btn-save-black-stroke">Guardar Consulta</button>
        </form>
    </div>
    
</div>
<script>
function abrirModal(id, nombre) {
    document.getElementById('modalConsulta').style.display = 'flex';
    document.getElementById('idPacienteInput').value = id;
    document.getElementById('nombrePacienteModal').innerText = nombre;
}

function cerrarModal() {
    document.getElementById('modalConsulta').style.display = 'none';
}

// Cerrar si hace clic fuera de la caja blanca
window.onclick = function(event) {
    let modal = document.getElementById('modalConsulta');
    if (event.target == modal) {
        cerrarModal();
    }
}
</script>
 <script>
        function switchTab(tabId, index) {
        
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.remove('active');
            });
         
            document.querySelectorAll('.nav-tab').forEach(btn => {
                btn.classList.remove('active');
            });


            document.getElementById(tabId).classList.add('active');
            event.currentTarget.classList.add('active');

        
            const slider = document.getElementById('slider');
            slider.style.left = index === 0 ? '6px' : 'calc(50% - 0px)';
        }
    </script>
</body>
</html>