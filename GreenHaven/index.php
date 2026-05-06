<?php
require_once __DIR__ . '/includes/db.php';
$user = current_user();
$flash = flash();
$plants = [];
try {
    $result = db()->query("SELECT * FROM plants WHERE is_active = 1 ORDER BY id ASC");
    $plants = $result->fetch_all(MYSQLI_ASSOC);
} catch (Throwable $e) {
    $plants = [];
}
?>
<!doctype html>
<html lang="ru">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="assets/css/style.css" />
    <title>Green Haven</title>
</head>

<body>
    <div class="wrapper">
        <header class="header" id="top">
            <div class="header__content">
                <a class="header_logo" href="index.php#top" aria-label="Логотип"></a>

                <nav class="menu-list" id="main-menu">
                    <a class="text-monal-med20" href="#plants-order">растения</a>
                    <a class="text-monal-med20" href="#categories">категории</a>
                    <a class="text-monal-med20" href="#articles">статьи</a>
                    <a class="text-monal-med20" href="#care">уход</a>
                    <a class="text-monal-med20" href="#community">сообщество</a>
                    <a class="text-monal-med20" href="#question">вопрос</a>
                </nav>
                <div class="block__icon">
                    <div class="search">
                        <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M16.0291 17.6031C11.6325 21.1052 5.48654 20.1361 2.23116 16.1196C-0.910854 12.2419 -0.71435 6.64782 2.69425 3.1073C6.21621 -0.550654 11.7534 -1.03898 15.7673 1.9617C17.2054 3.03656 18.2793 4.404 18.9787 6.05922C19.6823 7.72405 19.896 9.45619 19.652 11.2426C19.4088 13.0207 18.6991 14.6052 17.5441 16.0839C17.6375 16.145 17.7372 16.189 17.8086 16.2604C19.0783 17.5242 20.3432 18.7927 21.613 20.0564C21.9139 20.3559 22.0637 20.7048 21.9744 21.1251C21.7971 21.9617 20.8008 22.2845 20.1619 21.7103C19.8623 21.4417 19.5868 21.1457 19.3023 20.8614C18.2593 19.8195 17.217 18.7769 16.174 17.735C16.1308 17.6938 16.0854 17.6553 16.0291 17.6031ZM17.5558 9.88544C17.5668 5.63958 14.1375 2.20689 9.88041 2.20071C5.63495 2.19453 2.20848 5.59974 2.18993 9.84286C2.17138 14.099 5.59372 17.5413 9.86392 17.5613C14.0922 17.5812 17.5448 14.1354 17.5558 9.88544Z"
                                fill="white" />
                        </svg>
                    </div>
                    <a class="btn__exit" href="<?= $user ? 'logout.php' : 'authorization.php' ?>">
                        <svg width="23" height="20" viewBox="0 0 23 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M20.883 10.1006H9.34375" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M18.0783 7.67059L20.8843 10.1006L18.0783 12.5306" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M15.6781 6.35825C15.3619 3.37492 14.0777 2.29158 8.9698 2.29158C2.16467 2.29158 2.16467 4.21658 2.16467 9.99992C2.16467 15.7833 2.16467 17.7083 8.9698 17.7083C14.0777 17.7083 15.3619 16.6249 15.6781 13.6416" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <div class="text-monal-med16"><?= $user ? 'Выйти' : 'Войти' ?></div>
                    </a>
                    <?php if (is_admin()): ?><a class="admin-link text-monal-med16" href="admin/index.php">Админка</a><?php endif; ?>
                </div>
                <button class="burger" type="button" aria-label="Открыть меню" aria-expanded="false">
                    <span></span><span></span><span></span>
                </button>
            </div>
        </header>
        <div class="content">
            <div class="content__width">
                <div class="block__txt">
                    <div class="text__reg-semibold">
                        <div class="text-inter-reg96">Вдохни жизнь</div>
                        <div class="text-inter-semibold96">в свой дом</div>
                    </div>
                    <div class="text-monal-reg20 __right">
                        Простые и понятные советы по уходу за растениями. От первых
                        листьев до настоящего домашнего сада.
                    </div>
                </div>
                <button class="btn__content">
                    <div class="text-monal-reg18">Начать изучение</div>
                </button>
                <div class="block__txt-card">
                    <div class="text-monal-reg20 _w400">
                        Неважно, новичок вы или уже коллекционируете растения — мы поможем
                        вам вырастить зелёное пространство
                    </div>
                    <div class="content__card">
                        <div class="card1">
                            <div class="block__txt-inter-monal">
                                <div class="text-inter-med36 right2">Green Haven</div>
                                <div class="text-monal-reg16 right2">
                                    это выбор тех, кто стремится к совершенству.
                                </div>
                            </div>
                            <div class="text-inter-med32 right2">24 490 человек</div>
                        </div>
                        <div class="img__card"></div>
                        <div class="img__card img__card2"></div>
                    </div>
                </div>
            </div>
        </div>

        <?php if ($flash): ?>
            <div class="flash flash--<?= h($flash['type']) ?>"><?= h($flash['message']) ?></div>
        <?php endif; ?>
        <section class="content2 order-slider" id="plants-order">
            <div class="txt__block">
                <div class="text-inter-semibold40">Заказать растение</div>
                <div class="text-monal-med24">Выберите растение в слайдере и оставьте заявку на заказ</div>
            </div>
            <div class="slider-shell">
                <button class="slider-btn slider-btn--prev" type="button" aria-label="Предыдущие растения">‹</button>
                <div class="plants-slider" data-slider>
                    <?php foreach ($plants as $plant): ?>
                        <article class="order-card">
                            <img class="order-card__img" src="<?= h($plant['image']) ?>" alt="<?= h($plant['title']) ?>">
                            <div class="order-card__body">
                                <div class="order-card__top">
                                    <h3 class="text-inter-semibold28"><?= h($plant['title']) ?></h3>
                                    <div class="order-card__price"><?= number_format((float)$plant['price'], 0, ',', ' ') ?> ₽</div>
                                </div>
                                <p class="text-monal-med18"><?= h($plant['description']) ?></p>
                                <div class="order-card__tags">
                                    <span>Свет: <?= h($plant['light']) ?></span>
                                    <span>Полив: <?= h($plant['watering']) ?></span>
                                    <span>Сложность: <?= h($plant['difficulty']) ?></span>
                                </div>
                                <form class="order-form" action="order.php" method="post">
                                    <input type="hidden" name="plant_id" value="<?= (int)$plant['id'] ?>">
                                    <input name="name" type="text" placeholder="Ваше имя" value="<?= h($user['name'] ?? '') ?>" required>
                                    <input name="phone" type="tel" placeholder="Телефон" required>
                                    <input name="email" type="email" placeholder="Email" value="<?= h($user['email'] ?? '') ?>" required>
                                    <div class="order-form__row">
                                        <input name="quantity" type="number" min="1" value="1" required>
                                        <button class="btn__content order-form__btn" type="submit">Заказать</button>
                                    </div>
                                </form>
                            </div>
                        </article>
                    <?php endforeach; ?>
                    <?php if (!$plants): ?>
                        <div class="order-card order-card--empty">Подключите базу данных и импортируйте database.sql, чтобы вывести растения.</div>
                    <?php endif; ?>
                </div>
                <button class="slider-btn slider-btn--next" type="button" aria-label="Следующие растения">›</button>
            </div>
        </section>
        <div class="content2" id="popular-plants">
            <div class="txt__block">
                <div class="text-inter-semibold40">Популярные растения</div>
                <div class="text-monal-med24">
                    Неприхотливые, красивые и идеально подходят для дома
                </div>
            </div>
            <div class="list-plants__card">
                <div class="list-plants">
                    <div class="plants__card">
                        <div class="block-txt__plants">
                            <div class="text-inter-semibold28">Monstera Deliciosa</div>
                            <div class="text-monal-med18">
                                Эффектное растение с крупными резными листьями. Быстро растёт
                                и легко адаптируется к домашним условиям.
                            </div>
                        </div>
                        <div class="block-txt__plants2">
                            <div class="rectangle__txt">
                                <svg width="25" height="25" viewBox="0 0 25 25" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="12.5" cy="12.5" r="11.5" stroke="#012816" stroke-width="2" />
                                </svg>
                                <div class="text-monal-med18">Свет: рассеянный</div>
                            </div>
                            <div class="rectangle__txt">
                                <svg width="25" height="25" viewBox="0 0 25 25" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="12.5" cy="12.5" r="11.5" stroke="#012816" stroke-width="2" />
                                </svg>
                                <div class="text-monal-med18">Полив: умеренный</div>
                            </div>
                            <div class="rectangle__txt">
                                <svg width="25" height="25" viewBox="0 0 25 25" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="12.5" cy="12.5" r="11.5" stroke="#012816" stroke-width="2" />
                                </svg>
                                <div class="text-monal-med18">Сложность: лёгкая</div>
                            </div>
                        </div>
                    </div>
                    <div class="img__plants"></div>
                    <div class="plants__card">
                        <div class="block-txt__plants">
                            <div class="text-inter-semibold28">Snake Plant</div>
                            <div class="text-monal-med18">
                                Практически неубиваемое растение. Подходит тем, кто забывает
                                поливать.
                                <br />
                                <br />
                            </div>
                        </div>
                        <div class="block-txt__plants2">
                            <div class="rectangle__txt">
                                <svg width="25" height="25" viewBox="0 0 25 25" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="12.5" cy="12.5" r="11.5" stroke="#012816" stroke-width="2" />
                                </svg>
                                <div class="text-monal-med18">Свет: любой</div>
                            </div>
                            <div class="rectangle__txt">
                                <svg width="25" height="25" viewBox="0 0 25 25" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="12.5" cy="12.5" r="11.5" stroke="#012816" stroke-width="2" />
                                </svg>
                                <div class="text-monal-med18">Полив: редкий</div>
                            </div>
                            <div class="rectangle__txt">
                                <svg width="25" height="25" viewBox="0 0 25 25" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="12.5" cy="12.5" r="11.5" stroke="#012816" stroke-width="2" />
                                </svg>
                                <div class="text-monal-med18">Сложность: очень лёгкая</div>
                            </div>
                        </div>
                    </div>
                    <div class="img__plants img__plants2"></div>
                </div>
                <div class="list-plants">
                    <div class="img__plants img__plants3"></div>
                    <div class="plants__card">
                        <div class="block-txt__plants">
                            <div class="text-inter-semibold28">Fiddle Leaf Fig</div>
                            <div class="text-monal-med18">
                                Стильное растение с крупными листьями, которое часто
                                используют в интерьерах.
                                <br />
                            </div>
                        </div>
                        <div class="block-txt__plants2">
                            <div class="rectangle__txt">
                                <svg width="25" height="25" viewBox="0 0 25 25" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="12.5" cy="12.5" r="11.5" stroke="#012816" stroke-width="2" />
                                </svg>
                                <div class="text-monal-med18">Свет: яркий</div>
                            </div>
                            <div class="rectangle__txt">
                                <svg width="25" height="25" viewBox="0 0 25 25" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="12.5" cy="12.5" r="11.5" stroke="#012816" stroke-width="2" />
                                </svg>
                                <div class="text-monal-med18">Полив: регулярный</div>
                            </div>
                            <div class="rectangle__txt">
                                <svg width="25" height="25" viewBox="0 0 25 25" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="12.5" cy="12.5" r="11.5" stroke="#012816" stroke-width="2" />
                                </svg>
                                <div class="text-monal-med18">Сложность: средняя</div>
                            </div>
                        </div>
                    </div>
                    <div class="img__plants img__plants4"></div>
                    <div class="plants__card">
                        <div class="block-txt__plants">
                            <div class="text-inter-semibold28">Golden Pothos</div>
                            <div class="text-monal-med18">
                                Идеален для подвесных кашпо. Быстро растёт и очищает воздух.
                                <br />
                                <br />
                            </div>
                        </div>
                        <div class="block-txt__plants2">
                            <div class="rectangle__txt">
                                <svg width="25" height="25" viewBox="0 0 25 25" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="12.5" cy="12.5" r="11.5" stroke="#012816" stroke-width="2" />
                                </svg>
                                <div class="text-monal-med18">Свет: любой</div>
                            </div>
                            <div class="rectangle__txt">
                                <svg width="25" height="25" viewBox="0 0 25 25" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="12.5" cy="12.5" r="11.5" stroke="#012816" stroke-width="2" />
                                </svg>
                                <div class="text-monal-med18">Полив: умеренный</div>
                            </div>
                            <div class="rectangle__txt">
                                <svg width="25" height="25" viewBox="0 0 25 25" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="12.5" cy="12.5" r="11.5" stroke="#012816" stroke-width="2" />
                                </svg>
                                <div class="text-monal-med18">Сложность: лёгкая</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="content3" id="categories">
            <div class="txt__block">
                <div class="text-inter-semibold40">Категории</div>
                <div class="text-monal-med24">
                    Выбирайте растения под свой стиль жизни, освещение и опыт
                </div>
            </div>
            <div class="list-card__content3">
                <div class="card__content3">
                    <div class="text-inter-med128">1</div>
                    <div class="list-plants__card">
                        <div class="text-inter-med28">Комнатные растения</div>
                        <div class="text-monal-reg16 text__just">
                            Комнатные растения превращают любое пространство в живую и
                            гармоничную среду. Они не только украшают интерьер, но и создают
                            ощущение спокойствия и комфорта.
                        </div>
                    </div>
                </div>
                <div class="card__content3">
                    <div class="text-inter-med128">2</div>
                    <div class="list-plants__card">
                        <div class="text-inter-med28">Суккуленты</div>
                        <div class="text-monal-reg16 text__just">
                            Суккуленты — идеальный выбор для тех, кто ценит красоту без
                            лишних усилий. Эти растения накапливают влагу в листьях, поэтому
                            легко переносят редкий полив и сухой воздух. <br /><br />
                        </div>
                    </div>
                </div>
                <div class="card__content3">
                    <div class="text-inter-med128">3</div>
                    <div class="list-plants__card">
                        <div class="text-inter-med28">Для новичков</div>
                        <div class="text-monal-reg16 text__just">
                            Если вы только начинаете знакомство с растениями, этот раздел
                            для вас. Здесь собраны виды, которые легко адаптируются к разным
                            условиям и не требуют сложного ухода.
                        </div>
                    </div>
                </div>
                <div class="card__content3">
                    <div class="text-inter-med128">4</div>
                    <div class="list-plants__card">
                        <div class="text-inter-med28">Для тени</div>
                        <div class="text-monal-reg16 text__just">
                            Не хватает солнечного света? Это не проблема. Существуют
                            растения, которые прекрасно чувствуют себя в тени или при
                            рассеянном освещении. Они сохраняют насыщенный цвет листьев и
                            продолжают расти/
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="content2" id="articles">
            <div class="txt__block">
                <div class="text-inter-semibold40">Статьи</div>
                <div class="text-monal-med24">Полезные статьи и гайды</div>
            </div>
            <div class="content4">
                <div class="img-txt__content4">
                    <div class="img-plants__content4"></div>
                    <div class="list-plants__card _w319">
                        <div class="text-inter-semibold24">
                            Как ухаживать за монстерой
                        </div>
                        <div class="text-monal-med20 text__just">
                            Монстера — одно из самых популярных комнатных растений, но чтобы
                            она действительно радовала крупными здоровыми листьями, важно
                            понимать её потребности. В этом руководстве вы узнаете, где
                            лучше разместить растение, какой свет...
                        </div>
                    </div>
                </div>
                <div class="img-plants__content4 img-plants__content4-2"></div>
                <div class="img-txt__content4">
                    <div class="img-plants__content4 img-plants__content4-3"></div>
                    <div class="list-plants__card _w292">
                        <div class="text-inter-semibold24">5 ошибок новичков</div>
                        <div class="text-monal-med20 text__just">
                            Большинство проблем с растениями возникает не из-за сложности
                            ухода, а из-за распространённых...
                        </div>
                    </div>
                </div>
                <div class="img-plants__content4 img-plants__content4-4"></div>
            </div>
        </div>
        <div class="content5" id="care">
            <div class="img-plants__content5"></div>
            <div class="block-txt__content5">
                <div class="txt__block">
                    <div class="text-inter-semibold40">Уход за растениями</div>
                    <div class="text-monal-med24">
                        Разберёмся вместе: без сложных терминов и лишней теории
                    </div>
                </div>
                <div class="txt-block__content5">
                    <div class="line"></div>
                    <div class="block__care">
                        <div class="text-inter-semibold32">Полив</div>
                        <div class="text-monal-med24">
                            Самая частая ошибка — перелив. Большинство растений лучше слегка
                            пересушить, чем залить. Проверяйте почву пальцем перед поливом.
                        </div>
                    </div>
                    <div class="line"></div>
                    <div class="block__care">
                        <div class="text-inter-semibold32">Освещение</div>
                        <div class="text-monal-med24">
                            Свет — ключ к здоровью растения. Даже самые неприхотливые виды
                            не выживут в полной темноте.
                        </div>
                    </div>
                    <div class="line"></div>
                    <div class="block__care">
                        <div class="text-inter-semibold32">Пересадка</div>
                        <div class="text-monal-med24">
                            Растениям нужно пространство для роста. Пересаживайте их раз в
                            1–2 года, выбирая горшок немного больше предыдущего.
                        </div>
                    </div>
                    <div class="line"></div>
                    <div class="block__care">
                        <div class="text-inter-semibold32">Удобрения</div>
                        <div class="text-monal-med24">
                            Подкормка помогает растениям расти быстрее и выглядеть ярче.
                            Используйте удобрения в период активного роста (весна–лето).
                        </div>
                    </div>
                    <div class="line"></div>
                </div>
            </div>
        </div>
        <div class="content6" id="community">
            <div class="txt__block">
                <div class="text-inter-semibold40">Сообщество</div>
                <div class="text-monal-med24">
                    Люди делятся своими результатами и вдохновляют других
                </div>
            </div>
            <div class="card__content6">
                <div class="card__comments">
                    <div class="img__comments"></div>
                    <div class="block__comments">
                        <div class="text-inter-semibold20">Мария Г.</div>
                        <div class="text-monal-med14 text__just _w224">
                            “Раньше у меня погибали все растения. Теперь у меня настоящий
                            зелёный уголок!”
                        </div>
                    </div>
                </div>
                <div class="card__comments">
                    <div class="img__comments img__comments2"></div>
                    <div class="block__comments">
                        <div class="text-inter-semibold20">Алексей К.</div>
                        <div class="text-monal-med14 text__just _w224">
                            “Благодаря вашим советам я наконец понял, как правильно поливать
                            растения.”
                        </div>
                    </div>
                </div>
                <div class="card__comments">
                    <div class="img__comments img__comments3"></div>
                    <div class="block__comments">
                        <div class="text-inter-semibold20">Мария Г.</div>
                        <div class="text-monal-med14 text__just _w224">
                            “Раньше у меня погибали все растения. Теперь у меня настоящий
                            зелёный уголок!”
                        </div>
                    </div>
                </div>
                <div class="card__comments">
                    <div class="img__comments img__comments4"></div>
                    <div class="block__comments">
                        <div class="text-inter-semibold20">Алексей К.</div>
                        <div class="text-monal-med14 text__just _w224">
                            “Благодаря вашим советам я наконец понял, как правильно поливать
                            растения.”
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="content7" id="question">
            <div class="forma">
                <div class="forma__filling">
                    <div class="txt__block">
                        <div class="text-inter-semibold40">Задайте свой вопрос</div>
                        <div class="text-monal-med24">
                            Не нашли ответ? Напишите нам — поможем разобраться
                        </div>
                    </div>
                    <form class="question-form" action="question.php" method="post">
                        <label class="txt-line__content7">
                            <span class="text-monal-med24">Имя</span>
                            <input class="question-input" name="name" type="text" placeholder="Введите имя" value="<?= h($user['name'] ?? '') ?>" required>
                        </label>
                        <label class="txt-line__content7">
                            <span class="text-monal-med24">Email</span>
                            <input class="question-input" name="email" type="email" placeholder="Введите email" value="<?= h($user['email'] ?? '') ?>" required>
                        </label>
                        <label class="txt-line__content7">
                            <span class="text-monal-med24">Сообщение</span>
                            <textarea class="question-input" type="text" name="message" placeholder="Напишите вопрос" required></textarea>
                        </label>
                        <button class="btn__content7" type="submit">
                            <div class="text-inter-bold24">Отправить</div>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <footer class="footer">
            <div class="block-txt__footer">
                <div class="txt-forma__content7">
                    <div class="text-monal-med16 _w490">
                        Мы делаем уход за растениями простым и понятным.Делимся проверенными
                        советами, подбираем лучшие виды для дома и помогаем создать зелёное
                        пространство, в котором хочется жить.
                    </div>
                    <div class="forma__footer">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M19 4H5C4.20435 4 3.44129 4.31607 2.87868 4.87868C2.31607 5.44129 2 6.20435 2 7V17C2 17.7956 2.31607 18.5587 2.87868 19.1213C3.44129 19.6839 4.20435 20 5 20H19C19.7956 20 20.5587 19.6839 21.1213 19.1213C21.6839 18.5587 22 17.7956 22 17V7C22 6.20435 21.6839 5.44129 21.1213 4.87868C20.5587 4.31607 19.7956 4 19 4V4ZM19 6L12.5 10.47C12.348 10.5578 12.1755 10.604 12 10.604C11.8245 10.604 11.652 10.5578 11.5 10.47L5 6H19Z"
                                fill="#012816" />
                        </svg>
                        <div class="text-inter-med14">электронная почта</div>
                        <button class="btn__footer">
                            <div class="text-inter-bold14">Подпишитесь</div>
                        </button>
                    </div>
                </div>
                <div class="block-txt2__footer">
                    <div class="text-inter-bold20">Разделы</div>
                    <div class="list-txt__footer">
                        <div class="text-monal-reg16">Растения</div>
                        <div class="text-monal-reg16">Уход</div>
                        <div class="text-monal-reg16">Статьи</div>
                        <div class="text-monal-reg16">Сообщество</div>
                    </div>
                </div>
                <div class="block-txt2__footer">
                    <div class="text-inter-bold20">Полезное</div>
                    <div class="list-txt__footer">
                        <div class="text-monal-reg16">Популярные растения</div>
                        <div class="text-monal-reg16">Гиды по уходу</div>
                        <div class="text-monal-reg16">Ошибки новичков</div>
                        <div class="text-monal-reg16">Растения для дома</div>
                    </div>
                </div>
                <div class="block-txt2__footer">
                    <div class="text-inter-bold20">Контакты</div>
                    <div class="list-txt__footer">
                        <div class="text-monal-reg16">Стерлитамак, ул. Свердлова 216</div>
                        <div class="text-monal-reg16">+7 (999) 123-45-67</div>
                        <div class="text-monal-reg16">hello@greenhaven.com</div>
                    </div>
                    <div class="list-icon">
                        <svg width="10" height="20" viewBox="0 0 10 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M8.11163 3.29509H9.92331V0.139742C9.61075 0.0967442 8.53581 0 7.28393 0C4.67183 0 2.88248 1.643 2.88248 4.66274V7.44186H0V10.9693H2.88248V19.845H6.41654V10.9701H9.18243L9.6215 7.44269H6.41571V5.01251C6.41654 3.99297 6.69106 3.29509 8.11163 3.29509V3.29509Z"
                                fill="white" />
                        </svg>
                        <svg width="22" height="18" viewBox="0 0 22 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M22 2.11613C21.1819 2.475 20.3101 2.71288 19.4013 2.82838C20.3363 2.27013 21.0499 1.39287 21.3854 0.3355C20.5136 0.85525 19.5511 1.22238 18.5254 1.42725C17.6976 0.545875 16.5179 0 15.2309 0C12.7339 0 10.7236 2.02675 10.7236 4.51137C10.7236 4.86887 10.7539 5.21263 10.8281 5.53988C7.0785 5.357 3.76062 3.55987 1.53175 0.82225C1.14262 1.49738 0.914375 2.27012 0.914375 3.102C0.914375 4.664 1.71875 6.04862 2.91775 6.85025C2.19312 6.8365 1.48225 6.62613 0.88 6.29475C0.88 6.3085 0.88 6.32638 0.88 6.34425C0.88 8.536 2.44338 10.3565 4.4935 10.7759C4.12638 10.8763 3.72625 10.9244 3.311 10.9244C3.02225 10.9244 2.73075 10.9079 2.45712 10.8474C3.0415 12.6335 4.69975 13.9466 6.6715 13.9893C5.137 15.1896 3.18863 15.9129 1.07938 15.9129C0.7095 15.9129 0.35475 15.8964 0 15.851C1.99787 17.1394 4.36563 17.875 6.919 17.875C15.2185 17.875 19.756 11 19.756 5.04075C19.756 4.84138 19.7491 4.64887 19.7395 4.45775C20.6346 3.8225 21.3867 3.02913 22 2.11613Z"
                                fill="white" />
                        </svg>
                        <div class="img-inst"></div>
                    </div>
                </div>
            </div>
        </footer>
    </div>
    <script src="assets/js/main.js"></script>
</body>

</html>