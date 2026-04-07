<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clínica Salud - Inicio de Sesión</title>
    <link rel="stylesheet" href="css/styles.css">
   
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <div class="logo">
               
                <h1>Registrarse</h1>
            </div>
            <form action="inicioSesion/registro.php" method="POST">
                <div class="input-group">
                    <label for="username">Usuario o Correo</label>
                    <input type="text" id="username" name="username" required placeholder="ejemplo:Ana">
                </div>
                
                <div class="input-group">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" required placeholder="••••••••">
                </div>
                <h3>Seleccione el Rol:</h3>
                <div class="field">
                    <select name="role_id" id="role_id" required>
                        <option value="1">Medico</option>
                        <option value="2">Asistente</option>
                    </select>

                </div>
                
                <button type="submit" class="btn-login">Registrarse</button>
            </form>
        </div>
    </div>
</body>
</html>