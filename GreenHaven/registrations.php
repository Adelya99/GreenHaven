<?php
require_once __DIR__ . '/includes/db.php';
$errors = [];
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = (string)($_POST['password'] ?? '');
    $agree = isset($_POST['agree']);

    if ($name === '') $errors[] = 'Введите имя.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Введите корректный email.';
    if (mb_strlen($password) < 6) $errors[] = 'Пароль должен быть не короче 6 символов.';
    if (!$agree) $errors[] = 'Необходимо согласиться с условиями.';

    if (!$errors) {
        try {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = db()->prepare('INSERT INTO users (name, email, password) VALUES (?, ?, ?)');
            $stmt->bind_param('sss', $name, $email, $hash);
            $stmt->execute();
            $_SESSION['user'] = ['id' => db()->insert_id, 'name' => $name, 'email' => $email, 'is_admin' => 0];
            flash('Регистрация прошла успешно. Добро пожаловать!');
            redirect('index.php');
        } catch (mysqli_sql_exception $e) {
            $errors[] = $e->getCode() === 1062 ? 'Пользователь с таким email уже существует.' : 'Ошибка базы данных: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">
    <title>Регистрация — Green Haven</title>
</head>
<body class="auth-page">
    <div class="wrapper">
        <div class="registr">
            <div class="block-reg auth-card">
                <a class="auth-back" href="index.php">← На главную</a>
                <div class="text-inter-med32">Регистрация</div>
                <?php foreach ($errors as $error): ?><div class="form-error"><?= h($error) ?></div><?php endforeach; ?>
                <form class="data" action="registrations.php" method="post">
                    <div class="txt-input">
                        <div class="text-inter-med14 __white">Имя</div>
                        <input name="name" type="text" placeholder="Введите свое имя" value="<?= h($name) ?>" required>
                    </div>
                    <div class="txt-input">
                        <div class="text-inter-med14 __white">Email</div>
                        <input name="email" type="email" placeholder="Введите свой адрес электронной почты" value="<?= h($email) ?>" required>
                    </div>
                    <div class="txt-input">
                        <div class="text-inter-med14 __white">Пароль</div>
                        <input name="password" type="password" placeholder="Введите пароль" minlength="6" required>
                    </div>
                    <label class="btn-txt__reg">
                        <input name="agree" type="checkbox" required>
                        <span class="text-inter-med9">Я согласен с условиями и политикой</span>
                    </label>
                    <button class="btn__reg" type="submit"><span class="text-inter-bold13">Зарегистрироваться</span></button>
                </form>
                <a class="auth-link" href="authorization.php">Уже есть аккаунт? Войти</a>
            </div>
        </div>
    </div>
</body>
</html>
