

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Gestión Pediátrica</title>
    <link rel="stylesheet" href="css/styles.css">
   
</head>
<body>

    <div class="master-container">
        
        <div class="info-panel">
            <h1><i class="fa-solid fa-baby-carriage"></i>OrienteMed</h1>
            <p>Sistema de Gestión de Pacientes y Consultas.</p>
            
            <ul class="feat-list">
                <li><i class="fa-solid fa-clipboard-user"></i> Historias Clínicas Pediátricas</li>
                <li><i class="fa-solid fa-calendar-check"></i> Agenda de Citas Inteligente</li>
                <li><i class="fa-solid fa-chart-line"></i> Curvas de Crecimiento OMS</li>
                <li><i class="fa-solid fa-syringe"></i> Control de Vacunación</li>
            </ul>
        </div>

        <div class="auth-panel">
            <div class="card-nav">
                <div class="nav-indicator" id="indicator"></div>
                <button class="nav-btn active" id="btn-to-login">Acceder</button>
                <button class="nav-btn" id="btn-to-register">Registrar</button>
            </div>

            <div class="form-slide-container" id="form-wrapper">
                
                <div class="form-content">
                    <h2>Bienvenido de nuevo</h2>
                    <form action="inicioSesion/login.php" method="POST">
                        <div class="input-group">
                            <label>Usuario Hospitalario</label>
                            <input id="username" name="username" type="text" placeholder="Nombre de usuario" required>
                        </div>
                        <div class="input-group">
                            <label>Contraseña</label>
                            <input id="password" name="password" type="password" placeholder="••••••••" required>
                        </div>
                        <button type="submit" class="btn-submit">Iniciar Sesión</button>
                    </form>
                </div>

                <div class="form-content">
                    <h2>Crear nueva cuenta</h2>
                    <form  action="inicioSesion/registro.php" method="POST">
                        <div class="input-group">
                            <label>Nombre de Usuario</label>
                            <input id="username" name="username" type="text" placeholder="Ej: dra_garcia" required>
                        </div>
                        <div class="input-group">
                            <label>Contraseña</label>
                            <input id="password" name="password" type="password" placeholder="Crea una clave segura" required>
                        </div>
                        <div class="input-group">
                            <label>Selecciona tu Rol</label>
                            <div class="role-selection">
                                <div class="role-option">
                                    <input  type="radio"  name="role_id" id="role_id2" value="2" checked>
                                    <label   for="role_id2" class="role-label">
                                        <i class="fa-solid fa-user-gear"></i>
                                        <span>Asistente</span>
                                    </label>
                                </div>
                                <div class="role-option">
                                    <input type="radio"  name="role_id" id="role_id" value="1" checked>
                                    <label for="role_id" class="role-label">
                                        <i class="fa-solid fa-stethoscope"></i>
                                        <span>Médico</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn-submit">Finalizar Registro</button>
                    </form>
                </div>

            </div> </div> </div> <script>
        const wrapper = document.getElementById('form-wrapper');
        const indicator = document.getElementById('indicator');
        const btnLogin = document.getElementById('btn-to-login');
        const btnRegister = document.getElementById('btn-to-register');

        btnRegister.addEventListener('click', () => {
            wrapper.classList.add('show-register');
            // Ajuste del indicador móvil
            indicator.style.left = 'calc(50% + 5px)';
            btnRegister.classList.add('active');
            btnLogin.classList.remove('active');
        });

        btnLogin.addEventListener('click', () => {
            wrapper.classList.remove('show-register');
            indicator.style.left = '5px';
            btnLogin.classList.add('active');
            btnRegister.classList.remove('active');
        });
    </script>
</body>
</html>
 