<?php
    session_start();
    include "conexao.php";

    require 'PHPMailer-master/src/Exception.php';
    require 'PHPMailer-master/src/PHPMailer.php';
    require 'PHPMailer-master/src/SMTP.php';

    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;

    $erro = "";

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emailUsuario = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);

    if (!$emailUsuario) {
        $erro = "Por favor, digite um e-mail válido.";
    } else {
        global $conexao;

        $stmt = mysqli_prepare($conexao, "SELECT email FROM usuario WHERE email = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $emailUsuario);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        $existe = mysqli_stmt_num_rows($stmt) > 0;
        mysqli_stmt_close($stmt);

        $enviou = false;

        if ($existe) {
            $codigo = random_int(100000, 999999);
            $expira = date('Y-m-d H:i:s', time() + 900);

            $stmt = mysqli_prepare($conexao, "UPDATE usuario SET token_reset = ?, token_expira = ? WHERE email = ?");
            $codigoStr = (string) $codigo;
            mysqli_stmt_bind_param($stmt, "sss", $codigoStr, $expira, $emailUsuario);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'testeenvioemailphp5@gmail.com';
                $mail->Password   = 'mjyb lwxk fvqr spta';
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port       = 587;
                $mail->CharSet    = 'UTF-8';

                $mail->setFrom('testeenvioemailphp5@gmail.com', 'Meu Sistema');
                $mail->addAddress($emailUsuario);

                $mail->isHTML(true);
                $mail->Subject = 'Código de recuperação de senha';
                $mail->Body    = "Olá!<br><br>Seu código de confirmação é: <strong style='font-size:20px'>{$codigo}</strong><br><br>Ele expira em 15 minutos.";
                $mail->AltBody = "Seu código de confirmação é: {$codigo} (expira em 15 minutos).";

                $mail->send();
                $enviou = true;
            } catch (Exception $e) {
                error_log("Erro ao enviar código de recuperação: {$mail->ErrorInfo}");
            }
        }

        $_SESSION['email_recuperacao'] = $emailUsuario;
        header("Location: alterarsenha.php");
        exit;
    }
}
?>
<html>
<head>
    <title>Recuperar Senha</title>
    <style>
        body{
            background-color: #0a1f44;
            font-family: "Times New Roman", Times, serif;
            margin: 0; padding: 0;
            display: flex; justify-content: center; align-items: center;
            height: 100vh; flex-direction: column;
        }
        h2{ color: #d4af37; text-align: center; margin-bottom: 20px; }
        form{
            background-color: #112b5c; padding: 30px; border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.5);
            display: flex; flex-direction: column; width: 320px;
        }
        label{ color: #d4af37; margin-top: 10px; }
        input{
            padding: 10px; margin-top: 5px; border: 1px solid #d4af37;
            border-radius: 5px; outline: none; background-color: #f5f5f5; color: #000;
        }
        input:focus{ border-color: gold; }
        button{
            margin-top: 20px; padding: 10px; background-color: #d4af37;
            color: #0a1f44; border: none; border-radius: 5px; cursor: pointer;
            font-weight: bold; margin-bottom: 15px;
        }
        button:hover{ background-color: #c19b2e; }
        .msg-box{
            background-color: rgba(10, 31, 68, 0.8); border: 1px solid #d4af37;
            padding: 10px; border-radius: 6px; margin-bottom: 15px; text-align: center;
        }
        .msg-text{ color: #fff; font-size: 14px; display: block; }
        .btn-voltar{
            text-align: center; margin-top: 5px; color: #d4af37;
            text-decoration: none; font-size: 16px;
        }
        .btn-voltar:hover{ color: #fff; text-decoration: underline; }
    </style>
</head>
<body>
    <h2>RECUPERAR SENHA</h2>

    <form method="post" action="">

        <?php if(!empty($erro)): ?>
            <div class="msg-box">
                <span class="msg-text"><?= htmlspecialchars($erro) ?></span>
            </div>
        <?php endif; ?>

        <label>E-mail:</label>
        <input name="email" type="text" autocomplete="off" value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">

        <button type="submit">ENVIAR CÓDIGO</button>

        <a href="login.php" class="btn-voltar">Voltar para o Login</a>
    </form>
</body>
</html>
