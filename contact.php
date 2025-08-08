<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Оставить заявку</title>
    <link rel="stylesheet" href="styles.css"> <!-- Ваш CSS файл -->
    <style>
        body {
            font-family: Arial, sans-serif; /* Шрифт для всей страницы */
            background-color: #f4f4f4; /* Цвет фона */
            display: flex; /* Используем флекс для центровки */
            justify-content: center; /* Центруем по горизонтали */
            align-items: center; /* Центруем по вертикали */
            height: 100vh; /* Высота равна высоте окна */
            margin: 0; /* Убираем внешние отступы */
        }

        form {
            background: white; /* Белый фон для формы */
            padding: 20px; /* Внутренние отступы */
            border-radius: 5px; /* Закругленные углы */
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); /* Тень */
            width: 300px; /* Фиксированная ширина */
            display: flex; /* Добавим флекс для управления элементами */
            flex-direction: column; /* Выровнять элементы по колонкам */
        }

        h1 {
            text-align: center; /* Заголовок по центру */
            color: #333; /* Цвет заголовка */
        }

        label {
            display: block; /* Метки на отдельной строке */
            margin: 10px 0 5px; /* Отступы для меток */
            color: #555; /* Цвет меток */
        }

        input[type="text"],
        input[type="email"],
        textarea {
            width: 100%; /* Занимаем всю ширину формы */
            padding: 10px; /* Внутренние отступы */
            margin-bottom: 15px; /* Отступ между полями */
            border: 1px solid #ccc; /* Рамка для полей */
            border-radius: 4px; /* Закругленные углы */
            box-sizing: border-box; /* Включаем отступы в общую ширину */
        }

        button {
            background-color: #5cb85c; /* Цвет кнопки */
            color: white; /* Цвет текста на кнопке */
            padding: 10px; /* Внутренние отступы для кнопки */
            border: none; /* Убираем рамку */
            border-radius: 4px; /* Закругленные углы */
            cursor: pointer; /* Курсор при наведении */
            width: 100%; /* Занимаем всю ширину кнопки */
            margin-bottom: 10px; /* Отступ между кнопками */
        }

        button:hover {
            background-color: #4cae4c; /* Цвет кнопки при наведении */
        }

        .cancel-button {
            background-color: #d9534f; /* Цвет кнопки "Отмена" */
        }

        .cancel-button:hover {
            background-color: #c9302c; /* Цвет кнопки "Отмена" при наведении */
        }

        .button-container {
            display: flex; /* Флекс-контейнер для двух кнопок */
            justify-content: space-between; /* Разделяем пространство между кнопками */
        }

        .button-container button {
            width: 48%; /* Ширина кнопок для пропорционального отображения */
        }
    </style>
</head>
<body>
    
    <form id="contactForm" action="send_email.php" method="POST">
        <h1>Оставить заявку</h1>
        
        <label for="companyName">Название компании:</label>
        <input type="text" id="companyName" name="companyName" required>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>

        <label for="phone">Номер телефона:</label>
        <input type="text" id="phone" name="phone" required>

        <label for="message">Сообщение:</label>
        <textarea id="message" name="message" required></textarea>

        <div class="button-container">
            <button type="button" class="cancel-button" onclick="window.location.href='index.html'">Назад</button>
            <button type="submit">Отправить</button>
        </div>
    </form>


    <script>
document.getElementById('contactForm').onsubmit = function(event) {
    event.preventDefault(); // Отменяем стандартное отправление формы

    var formData = new FormData(this); // Получаем данные формы

    // Отправляем AJAX-запрос
    fetch('send_email.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.message) {
            alert(data.message); // Сообщение об успехе
            window.location.href = 'index.html'; // Перенаправляем на index.html
        } else if (data.error) {
            alert(data.error); // Сообщение об ошибке
        }
    })
    .catch(error => {
        console.error('Ошибка:', error);
    });
};
</script>

</body>
</html>
