<?php
// Obtenemos la lista de pacientes registrados en tu BD
$sql_pacientes = "SELECT id_paciente, nombre_completo FROM paciente WHERE estado = 1";
$stmt_p = $pdo->query($sql_pacientes);
$pacientes = $stmt_p->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="welcome-card">
    <h1><i class="fas fa-pills"></i> Generar Receta Médica</h1>
    <p>Complete los datos para generar el documento imprimible.</p>
</div>

<div class="form-container" style="background: white; padding: 20px; border-radius: 8px; margin-top: 20px;">
    <form action="../acciones/guardar_receta.php" method="POST">
        <div class="input-group" style="margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 5px; font-weight: 600;">Seleccionar Paciente:</label>
            <select name="id_paciente" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                <option value="">-- Seleccione un paciente --</option>
                <?php foreach ($pacientes as $p): ?>
                    <option value="<?php echo $p['id_paciente']; ?>"><?php echo $p['nombre_completo']; ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="input-group" style="margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 5px; font-weight: 600;">Diagnóstico:</label>
            <textarea name="diagnostico" rows="3" placeholder="Ej: Faringitis aguda..." required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;"></textarea>
        </div>

        <div class="input-group" style="margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 5px; font-weight: 600;">Tratamiento y Posología:</label>
            <textarea name="tratamiento" rows="6" placeholder="Ej: Amoxicilina 500mg cada 8 horas por 7 días..." required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;"></textarea>
        </div>

        <button type="submit" class="btn-login" style="width: auto; padding: 10px 30px; cursor: pointer;">
            <i class="fas fa-print"></i> Generar e Imprimir
        </button>
    </form>
</div>