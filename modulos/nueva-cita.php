
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Agendar Cita</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/citas.css">
    
</head>
<body>

    <div class="master-card">
      

        <main class="content">
            <div class="header-title">
                <h2>Programar Cita Médica</h2>
                <p>Vincula al paciente con su representante y un médico disponible.</p>
            </div>

            <form class="form-grid" id="appointmentForm" action="../modulos/procesar_cita.php" method="POST">
                
                <div class="field-group full">
                    <label>Seleccionar Paciente</label>
                    <select name="id_paciente" id="patientSelect" required>
                        <option value="" disabled selected>Seleccione un niño/a...</option>
                        
                        <?php 
                         require_once '../config/connection.php';
                    
                                $connection = new connection();
                                $pdo = $connection->connect();

                                $id_medico_sesion = $_SESSION['id_usuario'];
                                $rol_id = $_SESSION['role_id'];

                          $sql = "SELECT * FROM paciente  
                                                   INNER JOIN genero ON paciente.id_genero = genero.id_genero
                                                   INNER JOIN representante ON paciente.id_representante = representante.id_representante";
                          $stmt = $pdo->query($sql);

                        while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
                            
                          echo "<option value='".$row['id_paciente']."' repID='".$row['id_representante']."' 
                         data-rep='".$row['nombre_representante']."'>
                          ".$row['nombre_completo']."</option>";
                        
                        
                   
                        }
                        ?>
                        
                    </select>
                </div>

                <div class="field-group full">
                    <label>Representante Responsable</label>
                    <input  type="text" id="repName" placeholder="Se cargará automáticamente..." readonly style="background: #f1f5f9; cursor: not-allowed; ">
                    <input type="hidden" name="id_representante" id="repID" >
                </div>

                <div class="field-group full">
                    <label>Médicos Disponibles</label>
                    <div class="doctors-list">
                        
                        <?php 
                      
                        $sql_med = "SELECT * FROM usuarios WHERE role_id = 1";
                        $stmt = $pdo->query($sql_med);
                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                         ?>
                            <label class="doc-item">
                                <input type="radio" name="id_medico" value="<?php echo $row['id']; ?>" required>
                                <div class="doc-card">
                                    <i class="fa-solid fa-user-md"></i>
                                    <span><?php echo $row['username']; ?></span>
                                    <small><?php echo $row['role_id']; ?></small>
                                </div>
                            </label>
                        <?php }
                        ?>

                      
                    </div>
                </div>

                <div class="field-group">
                    <label>Fecha de Cita</label>
                    <input type="date" name="fecha_cita" required>
                </div>

                <div class="field-group">
                    <label>Hora</label>
                    <input type="time" name="hora_cita" required>
                </div>

                <button type="submit" class="btn-confirm">
                    <i class="fa-solid fa-calendar-check"></i> Registrar Cita en Sistema
                </button>

            </form>
        </main>
    </div>

    <script>
       
        const patientSelect = document.getElementById('patientSelect');
        const repNameInput = document.getElementById('repName');

        patientSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const repName = selectedOption.getAttribute('data-rep');
            
            repNameInput.value = repName;
            
            
            repNameInput.style.borderColor = "#3b82f6";
            setTimeout(() => repNameInput.style.borderColor = "#f1f5f9", 600);
        });
    </script>
</body>
</html>