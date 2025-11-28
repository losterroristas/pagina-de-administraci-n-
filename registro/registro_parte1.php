<?php
// registro_parte1.php
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro - Parte 1</title>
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
        }

        input, select {
            width: 100%;
            padding: 12px 15px;
            border: none;
            border-radius: 4px;
            background-color: rgba(0, 0, 0, 0.7);
            color: #fff;
            font-size: 1rem;
            outline: none;
            margin-bottom: 15px;
            box-sizing: border-box;
        }

        select {
            appearance: none;
            cursor: pointer;
        }

        input::placeholder { color: #bbb; }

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

        .btn:hover { background-color: #f0f0f0; }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Registro - Parte 1</h2>

        <form action="registro_parte2.php" method="POST">

            <label>¿Eres Profesor, Preceptor o Departamento?</label>
            <select name="rol" required>
                <option value="" disabled selected>Seleccionar</option>
                <option value="profesor">Profesor</option>
                <option value="preceptor">Preceptor</option>
                <option value="departamento">Departamento</option>
            </select>

            <label>Nombre:</label>
            <input type="text" 
                   name="nombre" 
                   placeholder="Ingrese su nombre" 
                   maxlength="50"
                   pattern="[A-Za-zÁÉÍÓÚáéíóúñÑ ]{1,50}" 
                   title="Solo letras, máximo 50 caracteres"
                   required>

            <label>Apellido:</label>
            <input type="text" 
                   name="apellido" 
                   placeholder="Ingrese su apellido" 
                   maxlength="50"
                   pattern="[A-Za-zÁÉÍÓÚáéíóúñÑ ]{1,50}" 
                   title="Solo letras, máximo 50 caracteres"
                   required>

            <label>DNI:</label>
            <input type="text" 
                   name="dni" 
                   placeholder="Ingrese su DNI" 
                   maxlength="8"
                   pattern="[0-9]{7,8}" 
                   title="Solo números, entre 7 y 8 dígitos"
                   required>

            <button type="submit" class="btn">Siguiente</button>
        </form>
    </div>
</body>
</html>
