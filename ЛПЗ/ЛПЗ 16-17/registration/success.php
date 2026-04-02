<?php
session_start();

if (!isset($_SESSION['registered_email'])) {
    header('Location: index.php');
    exit();
}

$name  = $_SESSION['registered_name'];
$email = $_SESSION['registered_email'];

unset($_SESSION['registered_name']);
unset($_SESSION['registered_email']);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация успешна</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .success-details {
            background: #f5f5f5;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            text-align: left;
        }
        .success-details p {
            margin: 10px 0;
            font-size: 16px;
        }
        .regex-summary {
            background: #e3f2fd;
            border-left: 4px solid #2196F3;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="success-box">
        <h2>&#9989; Регистрация прошла успешно!</h2>
        <p>Спасибо, <?php echo htmlspecialchars($name); ?>!</p>
        <p>Ваш email: <?php echo htmlspecialchars($email); ?></p>
    </div>

    <div class="success-details">
        <h3>&#128203; Данные прошли валидацию:</h3>
        <p>&#10004;&#65039; Имя — только буквы, пробелы, дефисы</p>
        <p>&#10004;&#65039; Email — корректный формат</p>
        <p>&#10004;&#65039; Телефон — формат +7 XXX XXX-XX-XX</p>
        <p>&#10004;&#65039; Пароль — минимум 8 символов, буквы и цифры</p>
        <p>&#10004;&#65039; Дата рождения — формат ДД.ММ.ГГГГ, возраст 18+</p>
        <p>&#10004;&#65039; Индекс — 6 цифр</p>
    </div>

    <div class="info-box regex-summary">
        <h4>&#128218; Использованные регулярные выражения:</h4>
        <p><code>/^[a-zA-Zа-яА-ЯёЁ\s-]{2,30}$/u</code> — Имя</p>
        <p><code>/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/</code> — Email</p>
        <p><code>/^\+7\s\d{3}\s\d{3}-\d{2}-\d{2}$/</code> — Телефон</p>
        <p><code>/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{8,}$/</code> — Пароль</p>
        <p><code>/^\d{2}\.\d{2}\.\d{4}$/</code> — Дата рождения</p>
        <p><code>/^\d{6}$/</code> — Индекс</p>
    </div>

    <a href="index.php" class="back-link">&#8592; Зарегистрировать нового пользователя</a>
</div>
</body>
</html>
