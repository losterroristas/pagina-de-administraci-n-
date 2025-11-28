<?php
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MENSAJERIA PROFESOR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@700&display=swap');

        body {
            background-image: url('../img/CHACA.jpg'); 
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            font-family: Arial, sans-serif;
            backdrop-filter: blur(5px); 
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            text-align: center;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('../img/CHACA.jpg');
            background-size: cover;
            background-position: center;
            filter: blur(5px); 
            z-index: -1; 
        }

        .header-section {
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            width: 100%;
            margin-bottom: 20px;
            padding-top: 150px;
        }

        .logo-container {
            position: absolute;
            top: 20px;
            left: 20px;
            z-index: 10;
        }

        .logo {
            width: 80px;
            height: auto;
        }

        .title-container {
            position: absolute;
            top: 110px; 
            left: 50%;
            transform: translateX(-50%);
            text-align: center;
            width: max-content;
        }

        .white-line {
            border: none;
            height: 3px;
            background-color: transparent;
            opacity: 1;
            width: 99vw;
            max-width: none;
            margin: 1px auto;
        }

        .title {
            color: #ffffff;
            font-size: 3rem;
            font-weight: bold;
            margin: -25px 0 0 0;
            font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
        }

        .chat-container {
            display: flex;
            width: 800px;
            height: 500px;
            margin: 40px auto;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
            border-radius: 15px;
            overflow: hidden;
            background: white;
            font-family: sans-serif;
        }

        .chat-sidebar {
            background: #111;
            width: 30%;
            padding: 10px;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            gap: 10px;
        }

        .contact {
            background: #222;
            color: white;
            padding: 10px;
            border-radius: 8px;
            cursor: pointer;
            text-align: center;
            transition: background 0.3s;
        }

        .contact:hover, .contact.active {
            background: #222;
        }

        .chat-window {
            width: 70%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            background: #f9f9f9;
        }

        .chat-header {
            text-align: center;
            font-weight: bold;
            padding: 10px;
            background: transparent;
            color: #0077ff;
            font-size: 18px;
        }

        .chat-messages {
            padding: 20px;
            height: 100%;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .message {
            max-width: 70%;
            padding: 10px 15px;
            border-radius: 15px;
            font-size: 14px;
            line-height: 1.4;
        }

        .message-received {
            background: #000;
            color: white;
            align-self: flex-start;
        }

        .message-sent {
            background: #00bfff;
            color: white;
            align-self: flex-end;
        }

        .chat-input {
            display: flex;
            padding: 10px;
            background: white;
            border-top: 1px solid #ccc;
        }

        .chat-input input {
            flex-grow: 1;
            padding: 10px;
            border: none;
            border-radius: 8px;
            outline: none;
            font-size: 14px;
        }

        .chat-input button {
            margin-left: 10px;
            padding: 10px 15px;
            background: #0077ff;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        .btn-custom {
            background-color: #fff;
            border: 1px solid #000;
            color: #000;
            padding: 30px 100px;
            font-size: 1.2rem;
            font-weight: bold;
            border-radius: 5px;
            margin-top: 120px;
        }

        .btn-custom:hover {
            background-color: #e9ecef;
        }

        .right-navbar {
            position: fixed;
            top: 0;
            right: 0;
            height: 150vh;
            width: 100px;
            background-color: transparent;
            border-left: 2px solid #ccc;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            z-index: 1000;
            padding: 20px 0;
        }

        .right-navbar .icon {
            margin: 50px 0;
            width: 40px;
            height: 40px;
            cursor: pointer;
            transition: transform 0.2s;
            position: relative;
        }

        .right-navbar .icon:hover {
            transform: scale(1.1);
        }

        .right-navbar .icon img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            transition: all 0.3s ease-in-out;
        }

        .dropdown-menu {
            display: none;
            position: absolute;
            right: 50px;
            top: 0;
            background: white;
            border: 1px solid #ccc;
            box-shadow: 2px 2px 8px rgba(0, 0, 0, 0.15);
            padding: 8px;
            border-radius: 6px;
            font-size: 12px;
            white-space: nowrap;
            z-index: 1001;
            animation: fadeIn 0.3s ease-in-out;
        }

        .dropdown-menu p {
            margin: 0;
            padding: 5px 10px;
            cursor: pointer;
            border-radius: 4px;
        }

        .dropdown-menu p:hover {
            background-color: #f1f1f1;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateX(10px); }
            to { opacity: 1; transform: translateX(0); }
        }

        @media (max-width: 768px) {
            .title {
                font-size: 1.5rem;
            }

            .logo {
                width: 80px;
            }

            .chat-container {
                flex-direction: column;
                width: 95%;
                height: auto;
            }

            .chat-sidebar, .chat-window {
                width: 100%;
            }

            .chat-input {
                flex-direction: column;
                gap: 10px;
            }

            .chat-input button {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="header-section">
            <div class="logo-container">
                <img src="../img/LOGO CHACA.png" alt="Logo" class="logo">
            </div>
            <div class="title-container">
                <hr class="white-line">
                <h1 class="title">MENSAJERIA PROFESOR</h1>
            </div>
        </div>

        <div class="chat-container">
            <div class="chat-sidebar">
                <?php for ($i=0; $i<12; $i++): ?>
                    <div class="contact <?= $i===0 ? 'active' : '' ?>">Contacto <?= $i+1 ?></div>
                <?php endfor; ?>
            </div>
            <div class="chat-window">
                <div class="chat-header">Chat activo</div>
                <div class="chat-messages">
                    <div class="message message-received">Hola Profesor</div>
                    <div class="message message-sent">Hola, ¿cómo estás?</div>
                    <div class="message message-received">¿Revisó las tareas?</div>
                    <div class="message message-sent">Sí, ya las tengo corregidas.</div>
                </div>
                <div class="chat-input">
                    <input type="text" placeholder="Escribir mensaje..." />
                    <button>ENVIAR</button>
                </div>
            </div>
        </div>
    </div>

<script>
    const input = document.querySelector(".chat-input input");
    const button = document.querySelector(".chat-input button");
    const chat = document.querySelector(".chat-messages");

    /* --- Cargar mensajes guardados --- */
    function cargarMensajes() {
        const guardados = localStorage.getItem("chat_profesor");
        if (guardados) {
            chat.innerHTML = guardados;
        }
    }

    /* --- Guardar mensajes --- */
    function guardarMensajes() {
        localStorage.setItem("chat_profesor", chat.innerHTML);
    }

    /* --- Enviar mensaje --- */
    function enviarMensaje() {
        const texto = input.value.trim();
        if (texto === "") return;

        const nuevoMensaje = document.createElement("div");
        nuevoMensaje.classList.add("message", "message-sent");
        nuevoMensaje.textContent = texto;

        chat.appendChild(nuevoMensaje);

        input.value = "";
        chat.scrollTop = chat.scrollHeight;

        guardarMensajes(); // <-- guarda el chat actualizado
    }

    /* --- Eventos --- */
    button.addEventListener("click", enviarMensaje);

    input.addEventListener("keypress", function(e) {
        if (e.key === "Enter") enviarMensaje();
    });

    /* --- Cargar al iniciar --- */
    cargarMensajes();
</script>

</body>
</html>
