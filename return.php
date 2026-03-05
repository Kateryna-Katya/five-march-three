<?php

$fullDomain = strtolower($_SERVER['HTTP_HOST'] ?? '');
$fullDomain = explode(':', $fullDomain)[0];

$parts = explode('.', $fullDomain);
$domainSlug = count($parts) >= 2
        ? $parts[count($parts) - 2]
        : $fullDomain;

$domainTitle = ucwords(str_replace('-', ' ', $domainSlug));

?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?= $domainTitle ?> — AI для жизни и работы
    </title>

<link rel="icon" type="image/svg+xml"
    href="data:image/svg+xml,%3Csvg width='32' height='32' viewBox='0 0 32 32' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Crect x='10' y='10' width='12' height='12' rx='2' transform='rotate(45 16 16)' fill='%23FFD600'/%3E%3Ccircle cx='16' cy='16' r='14' stroke='%236200EE' stroke-width='2' stroke-dasharray='4 2'/%3E%3Ccircle cx='16' cy='16' r='4' fill='%230B0A0F'/%3E%3C/svg%3E">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Syne:wght@700;800&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header class="header">
        <div class="container header__container">
            <a href="./#hero" class="logo">
                <span class="logo__dot"></span>
                <?= $domainTitle ?>
            </a>

            <nav class="nav">
                <ul class="nav__list">
                    <li><a href="./#hero" class="nav__link">Главная</a></li>
                    <li><a href="./#features" class="nav__link">Применение</a></li>
                    <li><a href="./#tools" class="nav__link">Инструменты</a></li>
                    <li><a href="./#cases" class="nav__link">Кейсы</a></li>
                    <li><a href="./#faq" class="nav__link">Вопросы</a></li>
                </ul>
            </nav>

            <a href="./#contact" class="btn btn--outline">Связаться</a>

            <button class="burger" aria-label="Menu">
                <span></span>
            </button>
        </div>
    </header>
<main>
    <section class="pages">
        <div class="container">
            <h1 data-aos="fade-right">Политика возврата средств</h1>
            
            <h2 data-aos="fade-up">Условия для оформления возврата</h2>
            <p data-aos="fade-up">
                В рамках платформы <strong><?= $domainTitle ?></strong> мы стремимся к максимальной прозрачности. 
                Вы можете претендовать на полный или частичный возврат средств в следующих ситуациях:
            </p>
            <ul data-aos="fade-up">
                <li>
                    <strong>Несоответствие программы описанию:</strong> Если содержание предоставленной консультации по внедрению ИИ или практических материалов существенно отличается от программы, заявленной на сайте на момент покупки.
                </li>
                <li>
                    <strong>Технические неисправности:</strong> При возникновении критических проблем на стороне нашей цифровой инфраструктуры <strong><?= $fullDomain ?></strong>, которые делают доступ к AI-инструментам невозможным и не были устранены в течение 48 часов.
                </li>
                <li>
                    <strong>Право на отказ (Период охлаждения):</strong> В соответствии с нормами ЕС, вы имеете право отказаться от услуги в течение 14 календарных дней с момента оплаты, если вы еще не начали фактическое использование платформы или не получили доступ к закрытым экспертным материалам.
                </li>
            </ul>

            <h2 data-aos="fade-up">Процедура запроса на возврат</h2>
            <p data-aos="fade-up">
                Чтобы инициировать процедуру возврата в проекте <strong><?= $domainTitle ?></strong>, пожалуйста, выполните следующие шаги:
            </p>
            <ol class="custom-list" data-aos="fade-up">
                <li>
                    Отправьте официальный запрос на наш email экспертной поддержки:
                    <a href="mailto:support@<?= $fullDomain ?>" class="text-accent">support@<?= $fullDomain ?></a>.
                </li>
                <li>
                    Укажите тему письма: «Запрос на возврат средств — <?= $domainTitle ?>».
                </li>
                <li>
                    В письме укажите ваши данные: имя, email регистрации и название приобретенной программы или сессии.
                </li>
                <li>
                    Кратко опишите причину запроса — это поможет нам улучшить наши AI-практики для других пользователей.
                </li>
                <li>
                    Наша команда во Франции рассмотрит ваше обращение и предоставит ответ в течение 3 рабочих дней.
                </li>
            </ol>

            <h2 data-aos="fade-up">Сроки и способ возврата</h2>
            <p data-aos="fade-up">
                После одобрения запроса возврат денежных средств производится в течение 7–14 рабочих дней. 
                Средства возвращаются тем же способом, которым была совершена транзакция. Обратите внимание, что фактический срок зачисления зависит от регламента работы вашего банка во <strong>Франции</strong> или другой стране ЕС.
            </p>

            <h2 data-aos="fade-up">Исключения</h2>
            <p data-aos="fade-up">Возврат средств не может быть осуществлен, если:</p>
            <ul data-aos="fade-up">
                <li>
                    Запрос подан по истечении 14 дней с момента оплаты (для цифрового контента немедленного доступа).
                </li>
                <li>
                    Вы уже изучили или скачали более 50% предоставленных стратегий роста и методологий.
                </li>
                <li>
                    Причиной являются технические проблемы на стороне пользователя (отсутствие интернета, несовместимое ПО).
                </li>
                <li>
                    Нарушены условия Пользовательского соглашения <strong><?= $domainTitle ?></strong>.
                </li>
            </ul>

            <h2 data-aos="fade-up">Свяжитесь с нами</h2>
            <p data-aos="fade-up">
                По всем вопросам, связанным с возвратом или качеством консультаций, пожалуйста, обращайтесь:
                <br><br>
                <strong>Email:</strong> <a href="mailto:support@<?= $fullDomain ?>" class="text-accent">support@<?= $fullDomain ?></a><br>
                <strong>Телефон:</strong> <a href="tel:+33189480865" class="text-accent">+33 1 89 48 08 65</a><br>
                <strong>Адрес:</strong> 12 Rue de la Paix, 75002 Paris, France
            </p>
            
            <div class="pages-footer" style="margin-top: 50px; padding-top: 30px; border-top: 1px solid rgba(255, 214, 0, 0.2);" data-aos="fade-in">
                <p style="font-size: 0.9rem; opacity: 0.7;">Актуально на 2026 год. Платформа года в Европе.</p>
            </div>
        </div>
    </section>
</main>

    <footer class="footer">
        <div class="container">
            <div class="footer__grid">
                <div class="footer__col">
                    <a href="./#hero" class="logo footer__logo">
                        <span class="logo__dot"></span>
                        <?= $domainTitle ?>
                    </a>
                    <p class="footer__text">Технологии нового поколения, которые работают на вас. Практики применения
                        ИИ, понятные каждому.</p>
                </div>

                <div class="footer__col">
                    <h4 class="footer__title">Меню</h4>
                    <ul class="footer__links">
                        <li><a href="./#hero">Главная</a></li>
                        <li><a href="./#features">Применение</a></li>
                        <li><a href="./#tools">Инструменты</a></li>
                        <li><a href="./#cases">Кейсы</a></li>
                    </ul>
                </div>

                <div class="footer__col">
                    <h4 class="footer__title">Документация</h4>
                    <ul class="footer__links">
                    <li><a href="./privacy.php">Privacy Policy</a></li>
                    <li><a href="./cookies.php">Cookie Policy</a></li>
                    <li><a href="./terms.php">Terms of Service</a></li>
                    <li><a href="./return.php">Return Policy</a></li>
                    <li><a href="./disclaimer.php">Disclaimer</a></li>
                    <li><a href="./contact.php">Contact Us</a></li>
                    <li><a href="./personal-data-policy.php">Data Policy</a></li>
                    </ul>
                </div>

                <div class="footer__col">
                    <h4 class="footer__title">Контакты</h4>
                    <ul class="footer__contact-info">
                        <li><i class="fa-solid fa-phone"></i> +33 1 89 48 08 65</li>
                        <li><i class="fa-solid fa-envelope"></i> hello@
                            <?= $fullDomain ?>
                        </li>
                        <li><i class="fa-solid fa-location-dot"></i> 12 Rue de la Paix, 75002 Paris, France</li>
                    </ul>
                </div>
            </div>

            <div class="footer__bottom">
                <p>&copy;
                   2026
                    <?= $domainTitle ?>. Все права защищены. Предложение активно только в странах ЕС.
                </p>
            </div>
        </div>
    </footer>
        <div class="mobile-menu" id="mobileMenu">
            <div class="mobile-menu__content">
                <ul class="mobile-menu__list">
                    <li><a href="./#hero">Главная</a></li>
                    <li><a href="./#features">Применение</a></li>
                    <li><a href="./#tools">Инструменты</a></li>
                    <li><a href="./#cases">Кейсы</a></li>
                    <li><a href="./#contact">Контакты</a></li>
                </ul>
            </div>
        </div>
        
        <div id="cookiePopup" class="cookie-popup">
            <div class="cookie-popup__inner">
                <p>Этот сайт использует cookies для улучшения работы. Подробнее — в нашей <a href="./cookies.php">Cookie
                        политике</a>.</p>
                <button id="acceptCookies" class="btn btn--primary btn--sm">Принять</button>
            </div>
        </div>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/animejs/3.2.1/anime.min.js"></script>
    <script src="script.js"></script>
</body>

</html>