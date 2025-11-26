
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🎄 Navidad - Página Especial</title>

    <style>
        body {
            margin: 0;
            font-family: "Poppins", sans-serif;
            background: linear-gradient(#ffdde1, #ee9ca7);
            background-size: cover;
            color: #fff;
        }

        /* NAVBAR */
        nav {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            padding: 15px;
            position: sticky;
            top: 0;
            display: flex;
            justify-content: center;
            gap: 30px;
        }
        nav a {
            color: #fff;
            text-decoration: none;
            font-weight: bold;
        }

        /* HERO */
        .hero {
            text-align: center;
            padding: 80px 20px;
        }
        .hero h1 {
            font-size: 60px;
            text-shadow: 2px 2px #b30000;
        }

        /* FORMULARIO */
        .form-container {
            background: rgba(255, 255, 255, 0.15);
            width: 90%;
            max-width: 500px;
            margin: 40px auto;
            padding: 25px;
            border-radius: 15px;
            backdrop-filter: blur(10px);
        }
        input, textarea {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 10px;
            border: none;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #b30000;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 18px;
            cursor: pointer;
        }

        /* FOOTER */
        footer {
            text-align: center;
            padding: 20px;
            margin-top: 50px;
        }
    </style>
</head>

<body>

<nav>
    <a href="#inicio">Inicio</a>
    <a href="#registro">Registro</a>
    <a href="ver_registros.php">Ver Registros</a>
</nav>

<div class="hero" id="inicio">
    <h1>🎅 ¡Feliz Navidad! 🎄</h1>
    <p>Registra tu visita y deja un mensaje especial ✨</p>
</div>

<div class="form-container" id="registro">
    <form action="guardar.php" method="POST">
        <h2>Registrar Visita</h2>

        <input type="text" name="nombre" placeholder="Tu nombre" required>
        <input type="email" name="correo" placeholder="Tu correo" required>
        <textarea name="mensaje" rows="4" placeholder="Escribe un mensaje navideño"></textarea>

        <button type="submit">Enviar 🎁</button>
    </form>
</div>

<footer>
    <p>© 2025 Pagina Navideña – Desarrollado con ❤️ y espíritu navideño.</p>
</footer>

</body>
</html>
