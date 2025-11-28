<?php
session_start();

// NOMBRE DE BASE DE DATOS SIN ESPACIO (EDITAR AQUÍ)
$conn = new mysqli('localhost', 'root', '', 'db pasantia');

if ($conn->connect_error) {
    die('Error de conexión: ' . $conn->connect_error);
}

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $correo = trim($_POST['email'] ?? '');
    $clave  = trim($_POST['password'] ?? '');

    if ($correo === '' || $clave === '') {
        $mensaje = "Completa todos los campos.";
    } else {
        $stmt = $conn->prepare("SELECT * FROM usuarios WHERE correo = ?");
        $stmt->bind_param("s", $correo);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($usuario = $resultado->fetch_assoc()) {

            if (password_verify($clave, $usuario['clave'])) {

            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nombre'] = $usuario['nombre'];
            $_SESSION['usuario_rol'] = $usuario['rol'];

            // Redirección según el rol
            if ($usuario['rol'] === 'profesor') {
                header("Location: ../administracion/profesor.php");
                exit;
            }

            if ($usuario['rol'] === 'preceptor') {
                header("Location: ../administracion/preceptor.php");
                exit;
            }

            if ($usuario['rol'] === 'departamento') {
                header("Location: ../administracion/departamento.php");
                exit;
            }

            // Por si acaso
            header("Location: ../administracion/departamento.php");
            exit;
            
            }else {
                $mensaje = "Contraseña incorrecta.";
            }

        } else {
            $mensaje = "El correo no está registrado.";
        }
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Sistema de Comunicación Escolar</title>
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
            background-image: url('../img/CHACA.jpg'); /* Fondo */
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            position: relative;
            color: #fff;
        }

        /* Efecto difuminado sobre el fondo */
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

        .logo {
            width: 100px;
            margin-bottom: 20px;
        }

        h2 {
            font-size: 1.5rem;
            margin-bottom: 30px;
            color: #fff;
            font-weight: 700;
        }

        label {
            display: block;
            text-align: left;
            color: #fff;
            margin: 10px 0 5px;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
        }

        input[type="email"], 
        input[type="password"] {
            width: 100%;
            padding: 12px 15px;
            border: none;
            border-radius: 4px;
            background-color: rgba(0,0,0,0.7);
            color: #fff;
            font-size: 1rem;
            outline: none;
        }

        input::placeholder {
            color: #bbb;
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
            margin-top: 25px;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn:hover {
            background-color: #f0f0f0;
        }

        .register-link {
            margin-top: 20px;
            font-size: 0.9rem;
            color: #fff;
        }

        .register-link a {
            color: #66a3ff;
            text-decoration: none;
            font-weight: 500;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        .title-main {
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 30px;
            color: #fff;
        }

        @media (max-width: 480px) {
            .login-container {
                padding: 30px 25px;
                max-width: 90%;
            }
            .title-main {
                font-size: 1.1rem;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <img src="../img/LOGO CHACA.png" alt="Logo" class="logo">
        <h2>Sistema de comunicación escolar</h2>

        <form method="post" action="">
            <label for="email">CORREO ELECTRÓNICO</label>
            <input type="email" id="email" name="email" placeholder="chaca@gmail.com.ar" required>

            <label for="password">CONTRASEÑA</label>
            <input type="password" id="password" name="password" placeholder="*************" required>

            <div class="register-link">
                ¿No está registrado? Ingrese <a href="../registro/registro_parte1.php">AQUÍ</a>
            </div>

            <button type="submit" class="btn">INICIAR SESIÓN</button>
        </form>
    </div>
</body>
</html>