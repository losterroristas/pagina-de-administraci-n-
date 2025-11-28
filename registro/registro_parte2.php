<?php
// registro_parte2.php
// Recibir datos de la primera parte (POST)
$rol     = $_POST['rol']     ?? '';
$nombre  = $_POST['nombre']  ?? '';
$apellido= $_POST['apellido']?? '';
$dni     = $_POST['dni']     ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro - Parte 2</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');
        body {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background-image: url('../img/CHACA.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            position: relative;
            color: #fff;
        }
        body::before {
            content: "";
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background-color: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(5px);
            z-index: 0;
        }
        .login-container {
            position: relative;
            z-index: 1;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            padding: 40px 60px;
            text-align: center;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 0 20px rgba(0,0,0,0.3);
        }
        h2 { font-size: 1.5rem; margin-bottom: 30px; color: #fff; font-weight: 700; }
        label { display: block; text-align: left; color: #fff; margin: 10px 0 5px; font-size: 0.9rem; }
        input { width: 100%; padding: 12px 15px; border: none; border-radius: 4px; background-color: rgba(0,0,0,0.7); color: #fff; font-size: 1rem; outline: none; margin-bottom: 10px; }
        input::placeholder { color: #bbb; }
        .btn { width: 100%; padding: 12px; background-color: #fff; border: none; border-radius: 4px; color: #000; font-weight: 600; font-size: 1rem; margin-top: 25px; cursor: pointer; transition: 0.3s; }
        .btn:hover { background-color: #f0f0f0; }
        @media (max-width: 480px) {
            .login-container { padding: 30px 25px; max-width: 90%; }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Registro - Parte 2</h2>
        <form action="guardar_usuario.php" method="POST">
            <!-- reenviamos los datos de la parte 1 como ocultos -->
            <input type="hidden" name="rol" value="<?= htmlspecialchars($rol) ?>">
            <input type="hidden" name="nombre" value="<?= htmlspecialchars($nombre) ?>">
            <input type="hidden" name="apellido" value="<?= htmlspecialchars($apellido) ?>">
            <input type="hidden" name="dni" value="<?= htmlspecialchars($dni) ?>">

            <label>Correo electrónico:</label>
            <input type="email" name="correo" placeholder="correo@ejemplo.com" required>

            <label>Contraseña:</label>
            <input type="password" name="clave" placeholder="Cree una contraseña" required>

            <label>Teléfono móvil:</label>
            <input type="text" name="telefono" placeholder="Ej: 11 2324-5213" required>

            <button type="submit" class="btn">Registrarse</button>
        </form>
    </div>
</body>
</html>
