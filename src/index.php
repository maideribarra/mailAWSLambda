<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Enviar correo</title>
</head>
<body>

<h2>Formulario correo</h2>

<form action="send_mail.php" method="POST">

    <input
        type="email"
        name="to"
        placeholder="Destinatario"
        required
    >

    <br><br>

    <input
        type="text"
        name="subject"
        placeholder="Asunto"
    >

    <br><br>

    <textarea
        name="message"
        placeholder="Mensaje"
    ></textarea>

    <br><br>

    <button type="submit">
        Enviar
    </button>

</form>

</body>
</html>