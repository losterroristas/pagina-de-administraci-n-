<?php
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MENSAJERIA PRECEPTOR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* TODO EL MISMO CSS QUE ME PASASTE, NO SE MODIFICÓ NADA */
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

        .chat-window {
            width: 70%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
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
                <h1 class="title">MENSAJERIA PRECEPTOR</h1>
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

                <div class="chat-messages" id="chat">
                    <!-- SE CARGAN MENSAJES GUARDADOS -->
                </div>

                <div class="chat-input">
                    <input type="text" id="mensaje" placeholder="Escribir mensaje...">
                    <button id="btnEnviar">ENVIAR</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const input = document.getElementById("mensaje");
        const button = document.getElementById("btnEnviar");
        const chat = document.getElementById("chat");

        /* ========= CARGAR MENSAJES GUARDADOS ========= */
        function cargarChat() {
            const guardado = localStorage.getItem("chat_preceptor");
            if (guardado) chat.innerHTML = guardado;
        }
        cargarChat();

        /* ========= ENVIAR MENSAJE ========= */
        function enviarMensaje() {
            const texto = input.value.trim();
            if (texto === "") return;

            const nuevo = document.createElement("div");
            nuevo.classList.add("message", "message-sent");
            nuevo.textContent = texto;

            chat.appendChild(nuevo);

            // Guardar historial
            localStorage.setItem("chat_preceptor", chat.innerHTML);

            input.value = "";
            chat.scrollTop = chat.scrollHeight;
        }

        button.addEventListener("click", enviarMensaje);
        input.addEventListener("keypress", e => { if (e.key === "Enter") enviarMensaje(); });
    </script>

</body>
</html>
