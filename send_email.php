function sendMail($to, $subject, $message)
{
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'jedidiahhustle@gmail.com';
    $mail->Password = 'dkom krlg puvg zrdv';
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

   
        $mail->Timeout = 5; // prevents long loading

        $mail->setFrom('jedidiahhustle@gmail.com', 'SmartPark');
        $mail->addAddress($to);

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $message;

        $mail->send();

    } catch (Exception $e) {
        // ❌ DO NOT DIE — just continue
    }
}