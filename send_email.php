<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$mail = new PHPMailer(true);

// Проверяем метод запроса
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    try {
        // Настройки сервера
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'danilatan04@gmail.com'; // Ваш email
        $mail->Password = 'lpkwlvvcshkpbylb'; // Ваш пароль или токен
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // Включение TLS
        $mail->Port = 587; // TCP-порт для TLS

        // Получатели
        $mail->setFrom('danilatan04@gmail.com', 'Site');
        $mail->addAddress('danilatan04@gmail.com', 'Mysite'); // Добавить получателя

        // Содержание письма
        $mail->isHTML(true);
        $mail->Subject = 'New message from: ' . $_POST['companyName']; // Тема письма
        $mail->Body    = 'Компания: ' . htmlspecialchars($_POST['companyName']) . '<br>' .
                         'Email: ' . htmlspecialchars($_POST['email']) . '<br>' .
                         'Телефон: ' . htmlspecialchars($_POST['phone']) . '<br>' .
                         'Сообщение: ' . nl2br(htmlspecialchars($_POST['message'])); // Тело письма

        // Отправка письма
        $mail->send();
        echo json_encode(['message' => 'Письмо успешно отправлено']);
    } catch (Exception $e) {
        echo json_encode(['error' => "Письмо не может быть отправлено. Ошибка: {$mail->ErrorInfo}"]);
    }
} else {
    // Не POST-запрос
    echo json_encode(['error' => 'Неверный запрос']);
}
?>
