<?php
require_once __DIR__ . '/includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php#question');
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');
$user = current_user();
$userId = $user ? (int)$user['id'] : null;

if ($name === '' || $email === '' || $message === '') {
    flash('Заполните все поля вопроса.', 'error');
    redirect('index.php#question');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    flash('Введите корректный email.', 'error');
    redirect('index.php#question');
}

try {
    $stmt = db()->prepare('INSERT INTO questions (user_id, name, email, message) VALUES (?, ?, ?, ?)');
    $stmt->bind_param('isss', $userId, $name, $email, $message);
    $stmt->execute();
    flash('Ваш вопрос отправлен. Мы скоро ответим!');
} catch (Throwable $e) {
    flash('Не удалось отправить вопрос. Проверьте, что таблица questions добавлена в базу.', 'error');
}

redirect('index.php#question');
