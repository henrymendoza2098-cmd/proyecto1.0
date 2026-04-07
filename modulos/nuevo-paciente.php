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
                    
                    <span class="chalk-text-white-sub-stroke">Gestion y registro del paciente</span>
                </div>
            </header>

            <form action="../modulos/moduloRegistro/registropaciente.php" method="POST" enctype="multipart/form-data">
                <div class="main-layout">
                    <div class="left-side">
                        <div class="section-block chalk-border-black-top">
                            <h2 class="section-title chalk-text-white-stroke">1. Quién es el Niño?</h2>
                            <div class="field full">
                                <label class="chalk-label-white-stroke" >Nombre Completo</label>
                                <input name="nombre_completo" id="nombre_completo" type="text" placeholder="Escribe el nombre aquí..." class="chalk-input-black-border">
                            </div>
                            <div class="grid">
                                <div class="field">
                                    <label class="chalk-label-white-stroke">Cuándo nació?</label>
                                    <input name="fecha_nacimiento" id="fecha_nacimiento" type="date" class="chalk-input-black-border">
                                </div>
                                
                                                    <div class="field">
                            <label class="chalk-label-white-stroke">Género</label>
                            <select name="id_genero" id="id_genero" class="chalk-input-black-border" required>
                                <option value="" disabled selected>Elegir...</option>
                                <option value="1">Masculino</option>
                                <option value="2">Femenino</option>
                            </select>
                        </div>
                         <div class="field">
                                    <label class="chalk-label-white-stroke">Edad</label>
                                    <input name="edad" id="edad" type="number" placeholder="00" class="chalk-input-black-border">
                                
                                </div>
                                 <div class="field">
                                    <label class="chalk-label-white-stroke">Estado</label>
                                    <input name="estado" id="estado" type="text" placeholder="activo" class="chalk-input-black-border">
                                
                                </div>
                            </div>
                        </div>

                        <div class="section-block chalk-border-black-top">
                            <h2 class="section-title chalk-text-white-stroke">2. Datos del Tutor/a</h2>
                            <div class="grid">
                                <div class="field">
                                    <label class="chalk-label-white-stroke">Cédula / ID Legal</label>
                                    <input name="cedula" id="cedula" type="text" placeholder="Número de ID..." class="chalk-input-black-border">
                                </div>
                                <div class="field">
                                    <label class="chalk-label-white-stroke">Nombre del Tutor</label>
                                    <input name="nombre_tutor" id="nombre_tutor" type="text" placeholder="Responsable legal..." class="chalk-input-black-border">
                                </div>
                            </div>
                            <div class="grid">
                                <div class="field">
                                    <label  class="chalk-label-white-stroke">Teléfono</label>
                                    <input name="telefono_tutor" id="telefono_tutor" type="number" placeholder="04XX-XXXXXXX..." class="chalk-input-black-border">
                                </div>
                                <div class="field">
                                    <label class="chalk-label-white-stroke">Correo (Tiza Opcional)</label>
                                    <input name="correo_tutor" id="correo_tutor" type="email" placeholder="tutor@..." class="chalk-input-black-border">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="right-side">
                        <div class="section-block clinical-box-chalk chalk-border-black">
                            <h2 class="section-title chalk-text-white-stroke">3. Pizarra Médica Hoy</h2>
                          <div class="field">
                                <label class="chalk-label-white-stroke">Peso Actual (kg)</label>
                                <input name="peso" id="peso" type="number" step="0.01" placeholder="0.00" class="chalk-input-black-border">
                          </div>
                         <div class="field">
                                <label class="chalk-label-white-stroke">Talla / Altura (cm)</label>
                                <input name="talla" id="talla" type="number" step="0.01" placeholder="000.0" class="chalk-input-black-border">
                        </div>
                        <div class="field">
                                <label class="chalk-label-white-stroke">IMC</label>
                                <input name="imc" id="imc" type="text" placeholder="--" readonly class="chalk-input-black-border">
                        </div>
                    </div>

                        <div class="section-block upload-section-chalk chalk-border-black-top">
                            <h2 class="section-title chalk-text-white-stroke">4.Visual (Fotos)</h2>
                            <div class="upload-grid-chalk">
                                <div class="upload-btn-chalk chalk-border-dash-black">
                                    <span class="chalk-text-white-stroke chalk-icon">📸 Foto Niño</span>                                   
                                    <input type="file" name="imagen_nino">

                                </div>
                                <div class="upload-btn-chalk chalk-border-dash-black">
                                    <span class="chalk-text-white-stroke chalk-icon">👤 Foto Tutor</span>
                                    <input type="file" name="imagen_tutor">

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-save-black-stroke chalk-effect-btn">Guardar y Registrar</button>
            </form>
        </div>
    </div>

    <script>
    const inputPeso = document.getElementById('peso');
    const inputTalla = document.getElementById('talla');
    const inputIMC = document.getElementById('imc');

    function calcular() {
        const peso = parseFloat(inputPeso.value);
        const tallaCm = parseFloat(inputTalla.value);

        if (peso > 0 && tallaCm > 0) {
            const tallaMetros = tallaCm / 100;
            const resultado = (peso / (tallaMetros * tallaMetros)).toFixed(2);
            inputIMC.value = resultado;
        } else {
            inputIMC.value = "";
        }
    }

    inputPeso.addEventListener('input', calcular);
    inputTalla.addEventListener('input', calcular);
   </script>
</body>
</html>