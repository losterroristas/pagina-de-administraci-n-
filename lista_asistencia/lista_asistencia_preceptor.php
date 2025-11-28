<?php

?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Lista de Asistencia Profesor</title>

<style>
    body {
        margin: 0;
        font-family: "Segoe UI", Arial, sans-serif;
        background: url('fondo.jpg') no-repeat center center fixed;
        background-size: cover;
        backdrop-filter: blur(5px);
    }

    .container {
        width: 80%;
        max-width: 1200px;
        margin: 50px auto;
        background: rgba(255, 255, 255, 0.92);
        padding: 30px;
        border-radius: 18px;
        animation: fadein 0.5s ease;
    }

    @keyframes fadein {
        from { opacity: 0; transform: translateY(15px); }
        to { opacity: 1; transform: translateY(0); }
    }

    h1 {
        text-align: center;
        margin-bottom: 25px;
        font-size: 28px;
        letter-spacing: 1px;
        font-weight: 700;
        color: #1c3d5a;
    }

    .top-inputs {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr 0.5fr; 
        gap: 45px; 
        width: 100%;
        margin-bottom: 35px;
    }

    .top-inputs div:last-child {
        max-width: 125px; 
    }

    label {
        font-size: 14px;
        font-weight: bold;
        margin-bottom: 4px;
        color: #333;
        display: block;
    }

    .top-inputs input {
        width: 100%;
        padding: 12px 14px;
        border-radius: 10px;
        border: 1px solid #ccc;
        background: #fff;
        margin-top: 6px;
        transition: 0.2s ease;
    }

    .top-inputs input:focus {
        border-color: #4a8bd6;
        box-shadow: 0 0 5px rgba(74, 139, 214, 0.4);
        outline: none;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        text-align: center;
        font-size: 13px;
        background: #fff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 14px rgba(0,0,0,0.15);
        margin-top: 10px;
    }

    th {
        background: #e8f1ff;
        padding: 7px;
        font-weight: bold;
        color: #1c3d5a;
        border-bottom: 1px solid #ccc;
        font-size: 13px;
    }

    td {
        border: 1px solid #ddd;
        padding: 0 !important;
        height: 32px;
    }

    td input {
        width: 100%;
        height: 100%;
        border: none;
        background: transparent;
        font-size: 13px;
        text-align: center;
        outline: none !important;
        box-shadow: none !important;

        display: flex;
        justify-content: center;
        align-items: center;
    }

    td:nth-child(2) input {
        text-align: left;
        padding-left: 15px;
    }

    table th:nth-child(2),
    table td:nth-child(2) {
        width: 125px; 
    }

    td input:focus {
        background: transparent !important;
        outline: none !important;
        box-shadow: none !important;
    }

    .acciones-finales {
    display: flex;
    justify-content: center;
    gap: 25px;
    margin-top: 35px;
    }

   .acciones-finales button {
    background-color: black;
    color: white;
    border: none;
    padding: 18px 55px;
    border-radius: 50px;
    font-size: 1.1em;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s ease;
    width: 260px;     
    font-family: "Poppins", sans-serif;
    letter-spacing: 0.5px;
    }

   .acciones-finales button:hover {
    background-color: #222;
    transform: scale(1.05);
    }


    .btn-exportar {
        background-color: #4CAF50;
        color: white;
    }

    .btn-exportar:hover {
        background-color: #3e8e41;
    }

    .btn-borrar {
        background-color: #e74c3c;
        color: white;
    }

    .btn-borrar:hover {
        background-color: #c0392b;
    }
</style>

</head>
<body>

<div class="container">
    <h1>LISTA DE ASISTENCIA PRECEPTOR</h1>

    <div class="top-inputs">
        <div>
            <label>Profesor:</label>
            <input type="text" placeholder="Nombre del profesor">
        </div>
        <div>
            <label>Materia:</label>
            <input type="text" placeholder="Materia">
        </div>
        <div>
            <label>Curso y división:</label>
            <input type="text" placeholder="Curso y división">
        </div>
        <div>
            <label>Ciclo escolar:</label>
            <input type="text" placeholder="Ciclo escolar">
        </div>
    </div>

    <table>
        <tr>
            <th>#</th>
            <th>Nombre de estudiantes</th>
            <?php for ($d = 1; $d <= 30; $d++): ?>
                <th><?php echo $d; ?></th>
            <?php endfor; ?>
        </tr>

        <?php for ($i = 1; $i <= 30; $i++): ?>
        <tr>
            <td><?php echo str_pad($i, 2, '0', STR_PAD_LEFT); ?></td>
            <td><input type="text" placeholder="Nombre"></td>
            <?php for ($j = 1; $j <= 30; $j++): ?>
                <td><input type="text" maxlength="1"></td>
            <?php endfor; ?>
        </tr>
        <?php endfor; ?>
    </table>
    
    <div class="acciones-finales">
        <button class="btn-exportar">Exportar</button>
        <button class="btn-borrar">Borrar</button>
    </div>

</div>

</body>
</html>