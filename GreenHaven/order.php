<?php
require_once __DIR__ . '/includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php#plants-order');
}

$plantId = (int)($_POST['plant_id'] ?? 0);
$name = trim($_POST['name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$email = trim($_POST['email'] ?? '');
$quantity = max(1, (int)($_POST['quantity'] ?? 1));
$comment = trim($_POST['comment'] ?? '');

if ($plantId <= 0 || $name === '' || $phone === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    flash('Заполните все поля заказа корректно.', 'error');
    redirect('index.php#plants-order');
}

try {
    $stmt = db()->prepare('SELECT id FROM plants WHERE id = ? AND is_active = 1');
    $stmt->bind_param('i', $plantId);
    $stmt->execute();
    if (!$stmt->get_result()->fetch_assoc()) {
        flash('Выбранное растение не найдено.', 'error');
        redirect('index.php#plants-order');
    }

    $userId = current_user()['id'] ?? null;
    $stmt = db()->prepare('INSERT INTO orders (user_id, plant_id, customer_name, customer_phone, customer_email, quantity, comment) VALUES (?, ?, ?, ?, ?, ?, ?)');
    $stmt->bind_param('iisssis', $userId, $plantId, $name, $phone, $email, $quantity, $comment);
    $stmt->execute();
    flash('Заказ отправлен! Мы свяжемся с вами для подтверждения.');
} catch (Throwable $e) {
    flash('Ошибка оформления заказа: ' . $e->getMessage(), 'error');
}

redirect('index.php#plants-order');
