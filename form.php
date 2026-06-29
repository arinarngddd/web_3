<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Анкета | Лабораторная работа №3</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Анкета</h1>

    <?php if ($success): ?>
        <div class="success">✅ <?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="errors">
            <ul>
                <?php foreach ($errors as $field => $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="index.php">
        <div class="form-group">
            <label for="fio">ФИО *</label>
            <input type="text" id="fio" name="fio" value="<?= htmlspecialchars($form_data['fio']) ?>" required>
            <?php if (isset($errors['fio'])): ?>
                <span class="field-error"><?= $errors['fio'] ?></span>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="phone">Телефон *</label>
            <input type="tel" id="phone" name="phone" value="<?= htmlspecialchars($form_data['phone']) ?>" required>
            <?php if (isset($errors['phone'])): ?>
                <span class="field-error"><?= $errors['phone'] ?></span>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="email">E-mail *</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($form_data['email']) ?>" required>
            <?php if (isset($errors['email'])): ?>
                <span class="field-error"><?= $errors['email'] ?></span>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="birthdate">Дата рождения *</label>
            <input type="date" id="birthdate" name="birthdate" value="<?= htmlspecialchars($form_data['birthdate']) ?>" required>
            <?php if (isset($errors['birth_date'])): ?>
                <span class="field-error"><?= $errors['birthdate'] ?></span>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label>Пол *</label>
            <div class="radio-group">
                <label><input type="radio" name="gender" value="male" <?= $form_data['gender'] === 'male' ? 'checked' : '' ?> required> Мужской</label>
                <label><input type="radio" name="gender" value="female" <?= $form_data['gender'] === 'female' ? 'checked' : '' ?>> Женский</label>
            </div>
            <?php if (isset($errors['gender'])): ?>
                <span class="field-error"><?= $errors['gender'] ?></span>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="languages">Любимые языки программирования *</label>
            <select id="languages" name="languages[]" multiple size="6" required>
                <?php foreach ($languages_from_db as $lang): ?>
                    <option value="<?= htmlspecialchars($lang) ?>" <?= in_array($lang, $form_data['languages']) ? 'selected' : '' ?>><?= htmlspecialchars($lang) ?></option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['languages'])): ?>
                <span class="field-error"><?= $errors['languages'] ?></span>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="bio">Биография</label>
            <textarea id="bio" name="bio" rows="6"><?= htmlspecialchars($form_data['bio']) ?></textarea>
            <?php if (isset($errors['bio'])): ?>
                <span class="field-error"><?= $errors['bio'] ?></span>
            <?php endif; ?>
        </div>

        <div class="form-group checkbox">
    <label>
        <input type="checkbox" name="contract" value="1" <?= $form_data['contract_agreed'] ? 'checked' : '' ?>>
        Я ознакомлен(а) с контрактом *
    </label>
    <?php if (isset($errors['contract'])): ?>
        <span class="field-error"><?= $errors['contract'] ?></span>
    <?php endif; ?>
</div>

        <button type="submit">💾 Сохранить</button>
    </form>

    <div class="footer-links">
        <a href="view.php"> Посмотреть заявки</a>
    </div>
</div>
</body>
</html>