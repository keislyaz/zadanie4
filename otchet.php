<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Отчёт — Задание 4</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f0f2f5;
            margin: 0;
            padding: 30px;
        }
        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        h1, h2 {
            text-align: center;
            color: #1e466e;
        }
        .screenshot {
            margin: 30px 0;
            text-align: center;
        }
        .screenshot img {
            max-width: 100%;
            border: 2px solid #ccc;
            border-radius: 12px;
        }
        .desc {
            margin-top: 10px;
            font-size: 14px;
            color: #2c5a2e;
            font-style: italic;
        }
        hr {
            margin: 40px 0;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>📋 Задание 4 — Отчёт</h1>
    <p><strong>Студент:</strong> Подушкина Кристина (u82357)</p>
    <p><strong>Форма:</strong> <a href="index.php" target="_blank">http://u82357.kubsu-dev.ru/zadanie4/index.php</a></p>
    <p><strong>Репозиторий GitHub:</strong> <a href="https://github.com/keislyaz/zadanie4" target="_blank">https://github.com/keislyaz/zadanie4</a></p>

    <hr>

    <h2>1. Подключение</h2>
    <div class="screenshot">
        <img src="1_ssh_connect.png" alt="SSH">
        <div class="desc">📸 Скриншот 1 — Подключение</div>
    </div>

    <h2>2. Создаем папку на сервере</h2>
    <div class="screenshot">
        <img src="2_mkdir_zadanie4.png" alt="mkdir">
        <div class="desc">📸 Скриншот 2 — Создаем папку на сервере</div>
    </div>

    <h2>3. Создаем папку zadanie4 на рабочем столе своего пк и переходим в эту папку, закидываем туда form.php и index.php, которые были в файле с сайта moodle. А также скопировать файл db.sql из папки zadanie3 в папку zadanie4</h2>
    <div class="screenshot">
        <img src="3_local_folder.png" alt="локальная папка">
        <div class="desc">📸 Скриншот 3 — Папка на ПК с файлами</div>
    </div>

    <h2>4. Перенесем файлы на сервер</h2>
    <div class="screenshot">
        <img src="4_scp_upload.png" alt="scp">
        <div class="desc">📸 Скриншот 4 — Перенос файлов на сервер</div>
    </div>

    <h2>5. Проверим на сервере файлы</h2>
    <div class="screenshot">
        <img src="5_ls_server.png" alt="ls">
        <div class="desc">📸 Скриншот 5 — Проверка файлов на сервере</div>
    </div>

    <h2>6. Проверяем форму</h2>
    <div class="screenshot">
        <img src="6_form_view.png" alt="форма">
        <div class="desc">📸 Скриншот 6 — Проверяем форму</div>
    </div>

</div>
</body>
</html>