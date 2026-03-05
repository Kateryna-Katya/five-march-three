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
            <h1 data-aos="fade-right">Условия использования</h1>

            <p data-aos="fade-up">
                Добро пожаловать на платформу <strong><?= $domainTitle ?></strong>! Настоящие Условия использования
                (далее — «Условия» или «Соглашение») представляют собой юридически
                обязывающий договор между вами (далее — «Пользователь») и <strong><?= $domainTitle ?></strong>
                (далее — «Компания», «мы», «нас»). Используя нашу передовую цифровую инфраструктуру и связанные с ней
                Услуги, вы подтверждаете свое полное согласие с данными Условиями. 
            </p>

            <h2 data-aos="fade-up">1. Предмет Соглашения</h2>
            <p data-aos="fade-up">
                Компания предоставляет Пользователю доступ к функционалу сайта 
                <strong><?= $fullDomain ?></strong>, включая, но не ограничиваясь: доступ к практикам применения ИИ, 
                инновационным материалам, экспертным консультациям и инструментам для реальных задач. Платформа уже доступна в Европе и ориентирована на повышение эффективности повседневных процессов.
            </p>

            <h2 data-aos="fade-up">2. Обязанности и права Пользователя</h2>
            <p data-aos="fade-up">
                Вы обязуетесь использовать проект <strong><?= $domainTitle ?></strong> исключительно в законных целях. 
                При взаимодействии с сайтом <strong>запрещается</strong>:
            </p>
            <ul data-aos="fade-up">
                <li>
                    Распространять информацию, которая является незаконной, нарушает авторские права или мешает развитию сообщества.
                </li>
                <li>
                    Предпринимать любые действия, которые могут нарушить нормальную работу серверов или привести к перегрузке систем автоматизации <strong><?= $domainTitle ?></strong>.
                </li>
                <li>
                    Использовать ботов для парсинга контента без нашего предварительного разрешения.
                </li>
                <li>
                    Предоставлять недостоверные данные при запросе доступа к платформе или записи на консультацию.
                </li>
            </ul>

            <h2 data-aos="fade-up">3. Интеллектуальная собственность</h2>
            <p data-aos="fade-up">
                Весь Контент, размещенный на <strong><?= $fullDomain ?></strong> (тексты, графические схемы, программный код Anime.js и дизайн), является объектом интеллектуальной собственности Компании. Вам предоставляется ограниченная лицензия на использование материалов в личных целях для освоения стратегий роста на базе инноваций. 
                Любое копирование без письменного разрешения правообладателя запрещено.
            </p>

            <h2 data-aos="fade-up">4. Ограничение ответственности</h2>
            <p data-aos="fade-up">
                AI-технологии и практики предоставляются по принципу «как есть» (as is). Мы не даем гарантий, что предлагаемые решения будут абсолютно точными в контексте динамически меняющегося рынка во <strong>Франции</strong> и странах ЕС.
            </p>
            <p data-aos="fade-up">
                Компания не несет ответственности за любые убытки, возникшие в результате использования методологий проекта <strong><?= $domainTitle ?></strong>. Решения, принятые на основе нашего контента, являются зоной ответственности Пользователя.
            </p>

            <h2 data-aos="fade-up">5. Изменения и разрешение споров</h2>
            <p data-aos="fade-up">
                Мы оставляем за собой право изменять настоящие Условия для отражения перемен в технологиях или законодательстве. 
                Все споры стороны стремятся разрешить путем переговоров. В случае недостижения согласия, спор подлежит рассмотрению в соответствии с действующим законодательством по месту регистрации Компании в <strong>Париже, Франция</strong>.
            </p>

            <h2 data-aos="fade-up">6. Контактная информация</h2>
            <p data-aos="fade-up">
                По всем вопросам, связанным с настоящим Соглашением, пожалуйста, свяжитесь с нами:
                <br><br>
                <strong>Email:</strong> <a href="mailto:support@<?= $fullDomain ?>" class="text-accent">support@<?= $fullDomain ?></a><br>
                <strong>Телефон:</strong> <a href="tel:+33189480865" class="text-accent">+33 1 89 48 08 65</a><br>
                <strong>Адрес:</strong> 12 Rue de la Paix, 75002 Paris, France
            </p>

            <div class="pages-footer" style="margin-top: 50px; padding-top: 30px; border-top: 1px solid rgba(255, 214, 0, 0.2);" data-aos="fade-in">
                <p style="font-size: 0.9rem; opacity: 0.7;">Актуальная редакция: Март 2026</p>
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