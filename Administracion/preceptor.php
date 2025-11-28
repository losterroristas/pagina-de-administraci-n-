<?php
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preceptor</title>
    <style>
        body {
            font-family: "Poppins", sans-serif;
            background: url('../img/CHACA.jpg') no-repeat center center fixed;
            background-size: cover;
            margin: 0;
            padding: 0;
            color: white;
            text-align: center;
        }

        header {
            background-color: #3b99fc;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
            font-weight: bold;
        }

        header img {
            height: 40px;
            vertical-align: middle;
        }

        header .user {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        main {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: calc(100vh - 80px);
        }

        h1 {
            font-size: 2.5em;
            font-style: italic;
            margin-bottom: 40px;
        }

        .btn {
            background-color: black;
            color: white;
            border: none;
            padding: 20px 60px;
            border-radius: 50px;
            font-size: 1.1em;
            font-weight: 500;
            margin: 15px 0;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 300px;
        }

        .btn:hover {
            background-color: #222;
            transform: scale(1.05);
        }
    </style>
</head>
<body>
    <header>
        <div>
            <img src="../img/LOGO CHACA.png" alt="Logo"> E.E.S.T.N°6 “CHACABUCO”
        </div>
        <div class="user">
            <span></span>
            <img src="../img/klipartz.com.png" alt="Perfil" style="height:30px;">
        </div>
    </header>

    <main>
        <h1>PRECEPTOR</h1>
        <button class="btn" onclick="location.href='../lista_asistencia/lista_asistencia_preceptor.php'">LISTA DE ASISTENCIA</button>
        <button class="btn" onclick="location.href='../mensajeria_profesor/mensajeria_preceptor.php'">MENSAJERÍA</button>
        <button class="btn" onclick="location.href='../login.php/login.php'">CERRAR SESION</button>
    </main>
</body>
</html>
