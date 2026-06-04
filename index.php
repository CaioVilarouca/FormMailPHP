<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Mail</title>
</head>
<body>
    <form action="index.php" method="post">
        <label>Nome:</label>
        <input type="text" name="Name" required><br>

        <label>Email:</label>
        <input type="email" name="Email" required><br>

        <label>Mensagem:</label>
        <textarea 
            name="Message" 
            cols="30" 
            rows="10" 
            placeholder="Informe sobre o que se trata"
            required
        ></textarea><br>

        <input type="submit" value="Enviar">
    </form>

    <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $recipient = "caiovilarouca@gmail.com";
            $name = $_POST["Name"];
            $email = $_POST["Email"];
            $message = $_POST["Message"];
            $subject = "Novo formulário em PHP";

            $postEmail = "
                <html>
                <body>
                    <h3>Formulário em PHP</h3>
                    <p>
                        <strong>Nome:</strong> $name<br>
                        <strong>E-mail:</strong> $email<br><br>
                        <strong>Mensagem:</strong><br>
                        $message<br><br>
                        Atenciosamente,<br>
                        <strong>$name</strong>.
                    </p>
                </body>
                </html>
            ";

            $headers = "MIME-Version: 1.0\r\n";
            $headers .= "Content-type: text/html; charset=UTF-8\r\n";
            $headers .= "From: Formulário PHP <no-reply@seudominio.com>\r\n";
            $headers .= "Reply-To: $email\r\n";

            if (mail($recipient, $subject, $postEmail, $headers)) {
                echo "<p>E-mail enviado com sucesso!</p>";
            } else {
                echo "<p>Erro ao enviar e-mail.</p>";
            }
        }
    ?>
</body>
</html>