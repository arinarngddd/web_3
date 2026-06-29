<?php
// Настройки подключения к БД
// Настройки подключения к БД
$db_host = 'localhost'; // Добавлено отсутствующее определение хоста
$db_user = 'u82362';
$db_pass = '8237381';   
$db_name = 'u82362';

// Подключение к MySQL
try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Записываем детали ошибки в лог сервера
    error_log("DB Connection Error: " . $e->getMessage());
    
    // Показываем пользователю нейтральное сообщение
    die("Произошла ошибка при подключении к базе данных. Пожалуйста, попробуйте позже.");
}

// Массив допустимых языков (для валидации)
$allowed_languages = [
    'Pascal', 'C', 'C++', 'JavaScript', 'PHP', 'Python',
    'Java', 'Haskell', 'Clojure', 'Prolog', 'Scala', 'Go'
];

// Массив допустимых значений пола
$allowed_genders = ['male', 'female'];

// Инициализация переменных для данных формы и ошибок
$form_data = [
    'fio' => '',
    'phone' => '',
    'email' => '',
    'birthdate' => '',
    'gender' => '',
    'bio' => '',
    'contract_agreed' => false,
    'languages' => []
];

$errors = [];
$success = false; // Изменено: $success_message на $success для совместимости с form.php

// Обработка отправки формы
if ($_SERVER['REQUEST_METHOD'] === 'GET' && !empty($_GET['success'])) {
    $success = true;
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Заполняем $form_data из $_POST (ИСПРАВЛЕНО: приведены ключи к правильным именам)
    $form_data['fio'] = trim($_POST['fio'] ?? '');
    $form_data['phone'] = trim($_POST['phone'] ?? '');
    $form_data['email'] = trim($_POST['email'] ?? '');
    $form_data['birthdate'] = trim($_POST['birthdate'] ?? '');
    $form_data['gender'] = $_POST['gender'] ?? '';
    $form_data['bio'] = trim($_POST['bio'] ?? '');
    $form_data['contract_agreed'] = isset($_POST['contract']);
    $form_data['languages'] = $_POST['languages'] ?? [];

    // --- Валидация ---
    // (оставляем существующую валидацию, но ИСПРАВЛЯЕМ ключи ошибок)

    // ФИО: только буквы, пробелы, длина ≤150
    if (empty($form_data['fio'])) {
        $errors['fio'] = 'ФИО обязательно для заполнения.';
    } elseif (!preg_match('/^[а-яА-Яa-zA-Z\s]+$/u', $form_data['fio'])) {
        $errors['fio'] = 'ФИО должно содержать только буквы и пробелы.';
    } elseif (strlen($form_data['fio']) > 150) {
        $errors['fio'] = 'ФИО не должно превышать 150 символов.';
    }

    // Телефон: ИСПРАВЛЕНА валидация - от 10 до 15 цифр
    if (empty($form_data['phone'])) {
        $errors['phone'] = 'Телефон обязателен.';
    } elseif (!preg_match('/^\+?\d{10,15}$/', $form_data['phone'])) {
        $errors['phone'] = 'Телефон должен содержать от 10 до 15 цифр.';
    }

    // Email
    if (empty($form_data['email'])) {
        $errors['email'] = 'Email обязателен.';
    } elseif (!filter_var($form_data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Некорректный формат email.';
    }

    // Дата рождения
    if (empty($form_data['birthdate'])) {
        $errors['birthdate'] = 'Дата рождения обязательна.';
    } else {
        $date = DateTime::createFromFormat('Y-m-d', $form_data['birthdate']);
        if (!$date || $date->format('Y-m-d') !== $form_data['birthdate']) {
            $errors['birthdate'] = 'Некорректная дата. Используйте формат ГГГГ-ММ-ДД.';
        } else {
            $today = new DateTime('today');
            if ($date > $today) {
                $errors['birthdate'] = 'Дата рождения не может быть позже сегодняшнего дня.';
            }
        }
    }

    // Пол
    if (empty($form_data['gender'])) {
        $errors['gender'] = 'Выберите пол.';
    } elseif (!in_array($form_data['gender'], $allowed_genders)) {
        $errors['gender'] = 'Недопустимое значение пола.';
    }

    // Любимые языки (хотя бы один)
    if (empty($form_data['languages'])) {
        $errors['languages'] = 'Выберите хотя бы один язык программирования.';
    } else {
        foreach ($form_data['languages'] as $lang) {
            if (!in_array($lang, $allowed_languages)) {
                $errors['languages'] = 'Выбран недопустимый язык.';
                break;
            }
        }
    }

    // Биография
    if (empty($form_data['bio'])) {
        $errors['bio'] = 'Биография обязательна.';
    } elseif (strlen($form_data['bio']) > 5000) {
        $errors['bio'] = 'Биография должна быть не длиннее 5000 символов.';
    }

    // Чекбокс согласия
    if (!$form_data['contract_agreed']) {
        $errors['contract'] = 'Необходимо подтвердить ознакомление с контрактом.';
    }

    // Если ошибок нет, сохраняем в БД
    if (empty($errors)) {
        try {
            $pdo->beginTransaction();

            // 1. Вставка в таблицу applications (ИСПРАВЛЕНО: добавлена буква s)
            $stmt = $pdo->prepare("
                INSERT INTO applications 
                (fio, phone, email, birthdate, gender, bio, contract_agreed)
                VALUES (:fio, :phone, :email, :birthdate, :gender, :bio, :contract_agreed)
            ");
            $stmt->execute([
                ':fio' => $form_data['fio'],
                ':phone' => $form_data['phone'],
                ':email' => $form_data['email'],
                ':birthdate' => $form_data['birthdate'],
                ':gender' => $form_data['gender'],
                ':bio' => $form_data['bio'],
                ':contract_agreed' => $form_data['contract_agreed'] ? 1 : 0
            ]);

            $application_id = $pdo->lastInsertId();

            // 2. Вставка в application_languages (ИСПРАВЛЕНО: добавлена буква s)
            $lang_map = [];
            // ИСПРАВЛЕНО: language -> programming_languages
            $stmt = $pdo->query("SELECT id, name FROM programming_languages");
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $lang_map[$row['name']] = $row['id'];
            }

            // ИСПРАВЛЕНО: application_language -> application_languages
            $stmt = $pdo->prepare("INSERT INTO application_languages (application_id, language_id) VALUES (?, ?)");
            foreach ($form_data['languages'] as $lang_name) {
                if (isset($lang_map[$lang_name])) {
                    $stmt->execute([$application_id, $lang_map[$lang_name]]);
                }
            }

            $pdo->commit();
            // ИСПРАВЛЕНО: редирект вместо отображения сообщения
            header('Location: ' . $_SERVER['PHP_SELF'] . '?success=1');
            exit();

        } catch (Exception $e) {
            $pdo->rollBack();
            $errors['db'] = 'Ошибка при сохранении в БД: ' . $e->getMessage();
        }
    }
}

// Получаем список языков для отображения в формы
$languages_from_db = [];
try {
    // ИСПРАВЛЕНО: language -> programming_languages
    $stmt = $pdo->query("SELECT name FROM programming_languages ORDER BY name");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $languages_from_db[] = $row['name'];
    }
} catch (PDOException $e) {
    error_log("Database error fetching languages: " . $e->getMessage());
    $languages_from_db = [];
}

// Если запрос не дал результатов или произошла ошибка, используем статический список
if (empty($languages_from_db)) {
    $languages_from_db = $allowed_languages;
}

// Показываем форму
include 'form.php';
?>