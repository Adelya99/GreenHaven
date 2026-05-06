<?php
require_once __DIR__ . '/../includes/db.php';
require_admin();
$flash = flash();

$statusLabels = ['new'=>'Новый','processing'=>'В работе','done'=>'Готов','cancelled'=>'Отменён'];
$questionStatusLabels = ['new'=>'Новый','answered'=>'Отвечен','closed'=>'Закрыт'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['status'], $_POST['order_id'])) {
        $orderId = (int)$_POST['order_id'];
        $status = $_POST['status'];
        if (array_key_exists($status, $statusLabels)) {
            $stmt = db()->prepare('UPDATE orders SET status = ? WHERE id = ?');
            $stmt->bind_param('si', $status, $orderId);
            $stmt->execute();
            flash('Статус заказа обновлён.');
        }
        redirect('index.php');
    }

    if (isset($_POST['question_status'], $_POST['question_id'])) {
        $questionId = (int)$_POST['question_id'];
        $status = $_POST['question_status'];
        if (array_key_exists($status, $questionStatusLabels)) {
            $stmt = db()->prepare('UPDATE questions SET status = ? WHERE id = ?');
            $stmt->bind_param('si', $status, $questionId);
            $stmt->execute();
            flash('Статус вопроса обновлён.');
        }
        redirect('index.php#questions');
    }
}

$orders = db()->query("SELECT o.*, p.title AS plant_title, p.price, u.email AS user_email
    FROM orders o
    JOIN plants p ON p.id = o.plant_id
    LEFT JOIN users u ON u.id = o.user_id
    ORDER BY o.created_at DESC")->fetch_all(MYSQLI_ASSOC);
$plants = db()->query('SELECT * FROM plants ORDER BY id DESC')->fetch_all(MYSQLI_ASSOC);
$questions = [];
try {
    $questions = db()->query("SELECT q.*, u.email AS user_email FROM questions q LEFT JOIN users u ON u.id = q.user_id ORDER BY q.created_at DESC")->fetch_all(MYSQLI_ASSOC);
} catch (Throwable $e) {
    $questions = [];
}

$totalRevenue = 0;
$newOrders = 0;
foreach ($orders as $order) {
    $totalRevenue += (float)$order['price'] * (int)$order['quantity'];
    if ($order['status'] === 'new') $newOrders++;
}
$newQuestions = array_reduce($questions, fn($c, $q) => $c + ($q['status'] === 'new' ? 1 : 0), 0);
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/style.css">
    <title>Админка</title>
</head>
<body class="admin-body">
    <main class="admin-page admin-page--pro">
        <div class="admin-head admin-glass">
            <div>
                <p class="admin-kicker">Green Haven</p>
                <p>Заказы, вопросы пользователей и каталог растений в одном месте</p>
            </div>
            <div class="admin-actions">
                <a href="../index.php">На сайт</a>
                <a href="../logout.php">Выйти</a>
            </div>
        </div>
        <?php if ($flash): ?><div class="flash flash--<?= h($flash['type']) ?>"><?= h($flash['message']) ?></div><?php endif; ?>

        <section class="admin-stats">
            <article class="admin-stat-card"><span>Заказов</span><strong><?= count($orders) ?></strong><small><?= $newOrders ?> новых</small></article>
            <article class="admin-stat-card"><span>Выручка</span><strong><?= number_format($totalRevenue, 0, ',', ' ') ?> ₽</strong><small>по всем заявкам</small></article>
            <article class="admin-stat-card"><span>Вопросов</span><strong><?= count($questions) ?></strong><small><?= $newQuestions ?> новых</small></article>
            <article class="admin-stat-card"><span>Растений</span><strong><?= count($plants) ?></strong><small>в каталоге</small></article>
        </section>

        <section class="admin-section admin-glass">
            <div class="admin-section__title"><h2>Заказы</h2><span>Меняйте статус прямо в таблице</span></div>
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>№</th><th>Растение</th><th>Клиент</th><th>Контакты</th><th>Кол-во</th><th>Сумма</th><th>Дата</th><th>Статус</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td>#<?= (int)$order['id'] ?></td>
                            <td><strong><?= h($order['plant_title']) ?></strong></td>
                            <td><?= h($order['customer_name']) ?></td>
                            <td><?= h($order['customer_phone']) ?><br><?= h($order['customer_email']) ?></td>
                            <td><?= (int)$order['quantity'] ?></td>
                            <td><?= number_format((float)$order['price'] * (int)$order['quantity'], 0, ',', ' ') ?> ₽</td>
                            <td><?= h($order['created_at']) ?></td>
                            <td>
                                <form method="post" class="status-form">
                                    <input type="hidden" name="order_id" value="<?= (int)$order['id'] ?>">
                                    <select name="status" onchange="this.form.submit()">
                                        <?php foreach ($statusLabels as $key => $label): ?>
                                            <option value="<?= $key ?>" <?= $order['status'] === $key ? 'selected' : '' ?>><?= $label ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$orders): ?><tr><td colspan="8">Заказов пока нет.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="admin-section admin-glass" id="questions">
            <div class="admin-section__title"><h2>Вопросы пользователей</h2></div>
            <div class="admin-question-grid">
                <?php foreach ($questions as $question): ?>
                    <article class="admin-question-card">
                        <div class="admin-question-card__top">
                            <strong><?= h($question['name']) ?></strong>
                            <span><?= h($question['created_at']) ?></span>
                        </div>
                        <a href="mailto:<?= h($question['email']) ?>"><?= h($question['email']) ?></a>
                        <p><?= nl2br(h($question['message'])) ?></p>
                        <form method="post" class="status-form">
                            <input type="hidden" name="question_id" value="<?= (int)$question['id'] ?>">
                            <select name="question_status" onchange="this.form.submit()">
                                <?php foreach ($questionStatusLabels as $key => $label): ?>
                                    <option value="<?= $key ?>" <?= $question['status'] === $key ? 'selected' : '' ?>><?= $label ?></option>
                                <?php endforeach; ?>
                            </select>
                        </form>
                    </article>
                <?php endforeach; ?>
                <?php if (!$questions): ?><p class="admin-empty">Вопросов пока нет.</p><?php endif; ?>
            </div>
        </section>

        <section class="admin-section admin-glass">
            <div class="admin-section__title"><h2>Растения в каталоге</h2></div>
            <div class="admin-grid">
                <?php foreach ($plants as $plant): ?>
                    <article class="admin-plant-card">
                        <img src="../<?= h($plant['image']) ?>" alt="<?= h($plant['title']) ?>">
                        <div>
                            <h3><?= h($plant['title']) ?></h3>
                            <p><?= h($plant['description']) ?></p>
                            <strong><?= number_format((float)$plant['price'], 0, ',', ' ') ?> ₽</strong>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    </main>
</body>
</html>
