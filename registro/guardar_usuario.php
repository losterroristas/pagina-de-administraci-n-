<?php
// Conectar a la base de datos
$conn = new mysqli('localhost', 'root', '', 'db pasantia');

// Verificar conexión
if ($conn->connect_error) {
    die('Error de conexión: ' . $conn->connect_error);
}

$rol      = $_POST['rol']      ?? '';
$nombre   = $_POST['nombre']   ?? '';
$apellido = $_POST['apellido'] ?? '';
$dni      = $_POST['dni']      ?? '';
$correo   = $_POST['correo']   ?? '';
$clave    = $_POST['clave']    ?? '';
$telefono = $_POST['telefono'] ?? '';

$registro_exitoso = false;
$error_msg = "";

// Validar campos vacíos
if (empty($rol) || empty($nombre) || empty($apellido) || empty($dni) ||
    empty($correo) || empty($clave) || empty($telefono)) {

    $error_msg = "❌ Todos los campos son obligatorios.";
}

// Solo continuar si no hay error
if ($error_msg === "") {

    // Validar si el correo ya existe
    $check = $conn->prepare("SELECT id FROM usuarios WHERE correo = ?");
    $check->bind_param("s", $correo);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $error_msg = "❌ El correo ya está registrado. Elige otro.";
    }
}

// Validar contraseña
if ($error_msg === "") {

    if (strlen($clave) < 8 ||
        !preg_match('/[A-Z]/', $clave) ||
        !preg_match('/[0-9]/', $clave)) {

        $error_msg = " La contraseña debe tener mínimo 8 caracteres, una mayúscula y un número.";
    }
}

// Insertar solo si no hubo errores
if ($error_msg === "") {

    // Encriptar la clave antes de guardarla
    $clave_encriptada = password_hash($clave, PASSWORD_BCRYPT);

    // Preparar e insertar los datos
    $sql = "INSERT INTO usuarios (rol, nombre, apellido, dni, correo, clave, telefono)
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssss", $rol, $nombre, $apellido, $dni, $correo, $clave_encriptada, $telefono);

    if ($stmt->execute()) {
        $registro_exitoso = true;
    }

    $stmt->close();
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro Finalizado</title>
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
            max-width: 420px;
            box-shadow: 0 0 20px rgba(0,0,0,0.3);
        }
        h2 { font-size: 1.6rem; margin-bottom: 15px; color: #fff; font-weight: 700; }
        p { font-size: 1rem; margin: 10px 0 20px; color: #ddd; }

        .alert {
            background: rgba(255, 0, 0, 0.35);
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
            border-left: 4px solid #ff4d4d;
            font-weight: 600;
            color: #ffe5e5;
        }

        .btn {
            width: 100%;
            padding: 12px;
            background-color: #fff;
            border: none;
            border-radius: 4px;
            color: #000;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: 0.3s;
        }
        .btn:hover { background-color: #f0f0f0; }
        .success { color: #7CFC00; font-weight: bold; }
    </style>
</head>
<body>
    <div class="login-container">

        <?php if ($error_msg !== ""): ?>
            <div class="alert"><?= $error_msg ?></div>
        <?php endif; ?>

        <?php if($registro_exitoso): ?>
            <h2>Registro Exitoso</h2>
            <p class="success">¡Gracias por registrarte, <?= htmlspecialchars($nombre) ?>!</p>

            <form action="../login.php/login.php" method="get">
                <button class="btn" type="submit">Volver al inicio</button>
            </form>

        <?php else: ?>
            <h2>Error en el registro</h2>

            <form action="registro_parte1.php" method="get">
                <button class="btn" type="submit">Intentar de nuevo</button>
            </form>

        <?php endif; ?>
    </div>
</body>
</html>
