(() => {
    const serviceCards = [...document.querySelectorAll('.service-grid .service-card')];
    const serviceProducts = serviceCards.map((card, index) => ({
        id: `service-${index + 1}`,
        name: card.querySelector('h3')?.textContent.trim() || `Направление ${index + 1}`,
        category: 'Направления работы',
        list: 'Направления работы',
        position: index + 1,
    }));

    if (serviceProducts.length) {
        window.dataLayer = window.dataLayer || [];
        window.dataLayer.push({
            ecommerce: {
                currencyCode: 'RUB',
                impressions: serviceProducts,
            },
        });

        serviceCards.forEach((card, index) => {
            card.querySelector('[data-consult]')?.addEventListener('click', () => {
                window.dataLayer.push({
                    ecommerce: {
                        currencyCode: 'RUB',
                        click: {
                            products: [serviceProducts[index]],
                        },
                    },
                });
            });
        });
    }

    const dialog = document.querySelector('#consult-dialog');
    if (dialog) {
        const dialogBody = dialog.querySelector('.dialog-body');
        const serviceInput = document.querySelector('#service-input');
        const discountCheck = document.querySelector('#discount-check');
        const videoConsent = document.querySelector('#video-consent');
        const videoConsentRow = document.querySelector('.video-consent');

        document.querySelectorAll('[data-consult]').forEach((button) => {
            button.addEventListener('click', (event) => {
                if (button.tagName === 'A') return;
                event.preventDefault();
                serviceInput.value = button.dataset.consult || 'Бесплатная консультация';
                const wantsDiscount = button.dataset.discount === '1';
                discountCheck.checked = wantsDiscount;
                videoConsent.checked = false;
                videoConsentRow.hidden = !wantsDiscount;
                if (dialogBody) dialogBody.scrollTop = 0;
                dialog.showModal();
            });
        });

        discountCheck.addEventListener('change', () => {
            videoConsentRow.hidden = !discountCheck.checked;
            if (!discountCheck.checked) videoConsent.checked = false;
        });

        // Форма закрывается только крестиком: клик внутри диалога и по фону вокруг него её не скрывает.
        dialog.querySelectorAll('[data-close]').forEach((button) => button.addEventListener('click', () => dialog.close()));

        const phone = dialog.querySelector('[name="phone"]');
        if (phone) {
            phone.addEventListener('input', () => {
                phone.setCustomValidity('');
                const digits = phone.value.replace(/\D/g, '');
                if (digits.length < 10 || digits.length > 15) phone.setCustomValidity('Введите номер телефона из 10–15 цифр.');
            });
        }
    }

    const consultationForm = document.querySelector('.consultation-form');
    const consultationDetails = consultationForm?.querySelector('[data-consult-details]');
    if (consultationForm && consultationDetails) {
        const serviceFields = [...consultationForm.querySelectorAll('[name="service"]')];
        const getServiceValue = () => {
            const select = serviceFields.find((field) => field.tagName === 'SELECT');
            if (select) return select.value;
            const checked = serviceFields.find((field) => field.checked);
            return checked ? checked.value : '';
        };
        const toggleDetails = () => {
            const value = getServiceValue();
            consultationDetails.hidden = !value || value === 'none';
        };
        serviceFields.forEach((field) => field.addEventListener('change', toggleDetails));
        toggleDetails();
    }

    // Поддерживает сессию и CSRF-токен, пока пользователь заполняет длинную форму.
    const keepaliveForm = document.querySelector('[data-form-keepalive]');
    if (keepaliveForm) {
        const keepaliveUrl = keepaliveForm.dataset.formKeepalive;
        const tokenInputs = () => keepaliveForm.querySelectorAll('input[name="_token"]');
        let lastRefresh = Date.now();

        const refreshFormToken = async () => {
            lastRefresh = Date.now();
            try {
                const response = await fetch(keepaliveUrl, {
                    method: 'GET',
                    credentials: 'same-origin',
                    cache: 'no-store',
                    headers: {'X-Requested-With': 'XMLHttpRequest'},
                });
                if (!response.ok) return;
                const data = await response.json();
                if (!data || !data.token) return;
                tokenInputs().forEach((input) => {
                    input.value = data.token;
                });
                const meta = document.querySelector('meta[name="csrf-token"]');
                if (meta) meta.setAttribute('content', data.token);
            } catch (error) {
                // Следующая попытка произойдёт по таймеру.
            }
        };

        window.setInterval(refreshFormToken, 5 * 60 * 1000);
        document.addEventListener('visibilitychange', () => {
            if (!document.hidden && Date.now() - lastRefresh > 60 * 1000) {
                refreshFormToken();
            }
        });

        const consultationPhone = keepaliveForm.querySelector('[name="phone"]');
        if (consultationPhone) {
            consultationPhone.addEventListener('input', () => {
                consultationPhone.setCustomValidity('');
                const digits = consultationPhone.value.replace(/\D/g, '');
                if (digits.length < 10 || digits.length > 15) {
                    consultationPhone.setCustomValidity('Введите номер телефона из 10–15 цифр.');
                }
            });
        }
    }

    const carousel = document.querySelector('[data-promo-carousel]');
    if (carousel) {
        const slides = [...carousel.querySelectorAll('[data-promo-slide]')];
        const dots = [...carousel.querySelectorAll('[data-promo-to]')];
        const pauseButton = carousel.querySelector('[data-promo-toggle]');
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
        let activeIndex = 0;
        let timer = null;
        let userPaused = reducedMotion.matches;
        let pointerInside = false;
        let focusInside = false;

        if (userPaused && pauseButton) {
            pauseButton.setAttribute('aria-pressed', 'true');
            pauseButton.setAttribute('aria-label', 'Продолжить смену направлений');
            pauseButton.textContent = '▷';
        }

        const stopRotation = () => {
            if (timer !== null) window.clearInterval(timer);
            timer = null;
        };

        const showSlide = (index) => {
            activeIndex = (index + slides.length) % slides.length;
            slides.forEach((slide, slideIndex) => {
                const active = slideIndex === activeIndex;
                slide.classList.toggle('is-active', active);
                slide.setAttribute('aria-hidden', String(!active));
                slide.inert = !active;
            });
            dots.forEach((dot, dotIndex) => {
                const active = dotIndex === activeIndex;
                dot.classList.toggle('is-active', active);
                if (active) dot.setAttribute('aria-current', 'true');
                else dot.removeAttribute('aria-current');
            });
        };

        const startRotation = () => {
            stopRotation();
            if (!userPaused && !pointerInside && !focusInside && !document.hidden && slides.length > 1) {
                timer = window.setInterval(() => showSlide(activeIndex + 1), 7000);
            }
        };

        carousel.querySelector('[data-promo-prev]')?.addEventListener('click', () => {
            showSlide(activeIndex - 1);
            startRotation();
        });
        carousel.querySelector('[data-promo-next]')?.addEventListener('click', () => {
            showSlide(activeIndex + 1);
            startRotation();
        });
        dots.forEach((dot) => dot.addEventListener('click', () => {
            showSlide(Number(dot.dataset.promoTo));
            startRotation();
        }));
        pauseButton?.addEventListener('click', () => {
            userPaused = !userPaused;
            pauseButton.setAttribute('aria-pressed', String(userPaused));
            pauseButton.setAttribute('aria-label', userPaused ? 'Продолжить смену направлений' : 'Остановить смену направлений');
            pauseButton.textContent = userPaused ? '▷' : 'Ⅱ';
            startRotation();
        });
        carousel.addEventListener('mouseenter', () => {
            pointerInside = true;
            stopRotation();
        });
        carousel.addEventListener('mouseleave', () => {
            pointerInside = false;
            startRotation();
        });
        carousel.addEventListener('focusin', () => {
            focusInside = true;
            stopRotation();
        });
        carousel.addEventListener('focusout', (event) => {
            if (!carousel.contains(event.relatedTarget)) {
                focusInside = false;
                startRotation();
            }
        });
        document.addEventListener('visibilitychange', startRotation);
        reducedMotion.addEventListener?.('change', (event) => {
            if (event.matches) {
                userPaused = true;
                pauseButton?.setAttribute('aria-pressed', 'true');
                pauseButton?.setAttribute('aria-label', 'Продолжить смену направлений');
                if (pauseButton) pauseButton.textContent = '▷';
            }
            startRotation();
        });
        showSlide(0);
        startRotation();
    }
})();
