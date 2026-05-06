<?php
require_once __DIR__ . '/includes/db.php';
$errors = [];
$email = trim($_POST['email'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = (string)($_POST['password'] ?? '');
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Введите корректный email.';
    if ($password === '') $errors[] = 'Введите пароль.';

    if (!$errors) {
        try {
            $stmt = db()->prepare('SELECT id, name, email, password, is_admin FROM users WHERE email = ? LIMIT 1');
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $user = $stmt->get_result()->fetch_assoc();
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user'] = ['id' => (int)$user['id'], 'name' => $user['name'], 'email' => $user['email'], 'is_admin' => (int)$user['is_admin']];
                flash('Вы успешно вошли.');
                redirect(is_admin() ? 'admin/index.php' : 'index.php');
            }
            $errors[] = 'Неверный email или пароль.';
        } catch (Throwable $e) {
            $errors[] = 'Ошибка базы данных: ' . $e->getMessage();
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
    <title>Вход</title>
</head>
<body class="auth-page">
    <div class="wrapper">
        <div class="registr">
            <div class="block-reg auth-card">
                <a class="auth-back" href="index.php">← На главную</a>
                <div class="text-inter-med32">Войти</div>
                <div class="text-inter-med16">Введите свои учетные данные для доступа к вашей учетной записи</div>
                <?php foreach ($errors as $error): ?><div class="form-error"><?= h($error) ?></div><?php endforeach; ?>
                <form class="data" action="authorization.php" method="post">
                    <div class="txt-input">
                        <div class="text-inter-med14 __white">Email</div>
                        <input name="email" type="email" placeholder="Введите свой адрес электронной почты" value="<?= h($email) ?>" required>
                    </div>
                    <div class="txt-input">
                        <div class="text-inter-med14 __white">Пароль</div>
                        <input name="password" type="password" placeholder="Введите пароль" required>
                    </div>
                    <label class="btn-txt__reg">
                        <input name="remember" type="checkbox">
                        <span class="text-inter-med9">Помнить в течение 30 дней</span>
                    </label>
                    <button class="btn__reg" type="submit"><span class="text-inter-bold13">Войти</span></button>
                </form>
                <a class="auth-link" href="registrations.php">Нет аккаунта? Зарегистрироваться</a>
            </div>
        </div>
    </div>
</body>
</html>
