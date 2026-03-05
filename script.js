document.addEventListener('DOMContentLoaded', () => {
    // 1. Инициализация AOS
    AOS.init({
        duration: 800,
        easing: 'ease-out-back',
        once: true
    });

    // 2. Анимация логотипа (Anime.js)
    anime({
        targets: '.logo__dot',
        rotate: '225deg',
        duration: 2000,
        loop: true,
        direction: 'alternate',
        easing: 'easeInOutSine'
    });

    // 3. Мобильное меню
    const burger = document.querySelector('.burger');
    const mobileMenu = document.querySelector('#mobileMenu');
    const menuLinks = document.querySelectorAll('.mobile-menu__list a');

    function toggleMenu() {
        burger.classList.toggle('active');
        mobileMenu.classList.toggle('active');
        document.body.style.overflow = mobileMenu.classList.contains('active') ? 'hidden' : '';
    }

    burger.addEventListener('click', toggleMenu);
    menuLinks.forEach(link => link.addEventListener('click', toggleMenu));

    // 4. FAQ Аккордеон
    const faqItems = document.querySelectorAll('.faq__item');
    faqItems.forEach(item => {
        const question = item.querySelector('.faq__question');
        question.addEventListener('click', () => {
            const answer = item.querySelector('.faq__answer');
            const isActive = question.classList.contains('active');
            
            document.querySelectorAll('.faq__question').forEach(q => {
                q.classList.remove('active');
                q.nextElementSibling.style.maxHeight = null;
            });

            if (!isActive) {
                question.classList.add('active');
                answer.style.maxHeight = answer.scrollHeight + "px";
            }
        });
    });

    // 5. Капча и Валидация телефона
    const phoneInput = document.querySelector('#phoneInput');
    const captchaQ = document.querySelector('#captchaQuestion');
    const captchaAns = document.querySelector('#captchaInput');
    
    // Генерация капчи
    const num1 = Math.floor(Math.random() * 10);
    const num2 = Math.floor(Math.random() * 10);
    const sum = num1 + num2;
    captchaQ.textContent = `${num1} + ${num2} = `;

    // Маска телефона (только цифры)
    phoneInput.addEventListener('input', (e) => {
        e.target.value = e.target.value.replace(/\D/g, '');
    });

    // 6. Отправка формы (AJAX имитация)
    const mainForm = document.querySelector('#mainForm');
    const successMsg = document.querySelector('#formSuccess');

    mainForm.addEventListener('submit', (e) => {
        e.preventDefault();

        if (parseInt(captchaAns.value) !== sum) {
            alert('Ошибка в капче! Попробуйте снова.');
            return;
        }

        const btn = mainForm.querySelector('button');
        btn.disabled = true;
        btn.textContent = 'Отправка...';

        // Имитация задержки сети
        setTimeout(() => {
            mainForm.style.opacity = '0.5';
            mainForm.style.pointerEvents = 'none';
            successMsg.style.display = 'block';
            
            anime({
                targets: successMsg,
                translateY: [-20, 0],
                opacity: [0, 1],
                duration: 500,
                easing: 'easeOutQuad'
            });

            btn.textContent = 'Готово!';
        }, 1500);
    });

    // 7. Cookie Popup
    const cookiePopup = document.querySelector('#cookiePopup');
    const acceptBtn = document.querySelector('#acceptCookies');

    if (!localStorage.getItem('cookiesAccepted')) {
        setTimeout(() => {
            cookiePopup.classList.add('active');
        }, 2000);
    }

    acceptBtn.addEventListener('click', () => {
        localStorage.setItem('cookiesAccepted', 'true');
        cookiePopup.classList.remove('active');
    });

    // Плавный скролл
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                window.scrollTo({
                    top: target.offsetTop - 80,
                    behavior: 'smooth'
                });
            }
        });
    });
    // Анимация сферы и орбиты в Hero (Anime.js)
anime({
    targets: '.ai-sphere__inner',
    scale: [1, 1.1],
    opacity: [0.8, 1],
    duration: 3000,
    direction: 'alternate',
    loop: true,
    easing: 'easeInOutQuad'
});

anime({
    targets: '.ai-sphere__orbit',
    rotate: '360deg',
    duration: 10000,
    loop: true,
    easing: 'linear'
});

// Анимация появления букв в заголовке (если текст разбит на span)
const textAccent = document.querySelector('.text-accent');
if (textAccent && !textAccent.querySelector('span')) {
    const letters = textAccent.textContent.split("");
    textAccent.textContent = "";
    letters.forEach((l, i) => {
        const span = document.createElement('span');
        span.textContent = l;
        span.style.display = 'inline-block';
        span.classList.add('letter');
        textAccent.append(span);
    });

    anime({
        targets: '.text-accent .letter',
        translateY: [20, 0],
        opacity: [0, 1],
        delay: anime.stagger(50, {start: 1000}),
        easing: 'easeOutExpo'
    });
}
});