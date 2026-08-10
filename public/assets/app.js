(() => {
    'use strict';

    /* Confirm-before-navigate / delete links */
    document.addEventListener('click', (event) => {
        const link = event.target.closest('[data-confirm]');
        if (link && !window.confirm(link.dataset.confirm)) {
            event.preventDefault();
        }
    });

    /* Sticky header shadow on scroll */
    const header = document.querySelector('.site-header');
    if (header) {
        const onScroll = () => header.classList.toggle('is-scrolled', window.scrollY > 4);
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
    }

    /* Mobile nav toggle */
    const navToggle = document.querySelector('.nav-toggle');
    const mainNav = document.querySelector('.main-nav');
    if (navToggle && mainNav) {
        navToggle.addEventListener('click', () => {
            const isOpen = mainNav.classList.toggle('is-open');
            navToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
        document.addEventListener('click', (event) => {
            if (!mainNav.classList.contains('is-open')) return;
            if (event.target.closest('.main-nav') || event.target.closest('.nav-toggle')) return;
            mainNav.classList.remove('is-open');
            navToggle.setAttribute('aria-expanded', 'false');
        });
        mainNav.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                mainNav.classList.remove('is-open');
                navToggle.setAttribute('aria-expanded', 'false');
            });
        });
    }

    /* Auto-dismiss flash alerts */
    document.querySelectorAll('.alert').forEach((alert) => {
        const closeBtn = document.createElement('button');
        closeBtn.type = 'button';
        closeBtn.className = 'alert-dismiss';
        closeBtn.setAttribute('aria-label', 'Dismiss message');
        closeBtn.innerHTML = '&times;';
        closeBtn.addEventListener('click', () => alert.remove());
        alert.appendChild(closeBtn);

        setTimeout(() => {
            if (!alert.isConnected) return;
            alert.style.transition = 'opacity .3s ease, transform .3s ease';
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-6px)';
            setTimeout(() => alert.remove(), 320);
        }, 6000);
    });

    /* Loading state for AI-generation and other slow form submits */
    document.querySelectorAll('form[data-loading-text]').forEach((form) => {
        form.addEventListener('submit', () => {
            const button = form.querySelector('button[type="submit"]');
            if (!button || button.disabled) return;

            const label = button.querySelector('.button-label');
            const originalText = label ? label.textContent : button.textContent;
            button.dataset.originalText = originalText;

            if (!button.querySelector('.spinner')) {
                const spinner = document.createElement('span');
                spinner.className = 'spinner';
                button.prepend(spinner);
            }
            if (label) {
                label.textContent = form.dataset.loadingText;
            } else {
                button.textContent = form.dataset.loadingText;
            }

            button.classList.add('is-loading');
            button.disabled = true;
        });
    });

    /* Register page: live password match + strength hint */
    const passwordField = document.getElementById('password');
    const confirmField = document.getElementById('confirm_password');
    if (passwordField && confirmField) {
        const hint = document.createElement('small');
        hint.className = 'field-hint';
        confirmField.insertAdjacentElement('afterend', hint);

        const check = () => {
            if (!confirmField.value) {
                hint.textContent = '';
                hint.className = 'field-hint';
                return;
            }
            const matches = passwordField.value === confirmField.value;
            hint.textContent = matches ? 'Passwords match.' : 'Passwords do not match yet.';
            hint.className = 'field-hint ' + (matches ? 'is-good' : 'is-bad');
        };

        passwordField.addEventListener('input', check);
        confirmField.addEventListener('input', check);
    }

    /* Upload page: show chosen file name */
    const fileInput = document.getElementById('pdf_file');
    if (fileInput) {
        const wrapper = document.createElement('div');
        wrapper.className = 'file-drop';
        fileInput.insertAdjacentElement('beforebegin', wrapper);
        wrapper.appendChild(fileInput);

        const nameTag = document.createElement('span');
        nameTag.className = 'file-drop-name';
        nameTag.textContent = 'No file selected yet.';
        wrapper.appendChild(nameTag);

        fileInput.addEventListener('change', () => {
            const file = fileInput.files && fileInput.files[0];
            if (file) {
                const sizeKb = (file.size / 1024).toFixed(0);
                nameTag.textContent = file.name + ' · ' + sizeKb + ' KB';
                wrapper.classList.add('has-file');
            } else {
                nameTag.textContent = 'No file selected yet.';
                wrapper.classList.remove('has-file');
            }
        });
    }

    /* Quiz page: live progress bar + jump to first unanswered on submit */
    const quizForm = document.querySelector('.quiz-form');
    if (quizForm) {
        const questionCards = Array.from(quizForm.querySelectorAll('.question-card'));
        const total = questionCards.length;

        if (total > 0) {
            const progress = document.createElement('div');
            progress.className = 'quiz-progress';
            progress.innerHTML =
                '<span class="quiz-progress-label" data-role="count">0 / ' + total + ' answered</span>' +
                '<span class="quiz-progress-track"><span class="quiz-progress-fill"></span></span>';
            quizForm.prepend(progress);

            const fill = progress.querySelector('.quiz-progress-fill');
            const countLabel = progress.querySelector('[data-role="count"]');

            const updateProgress = () => {
                const answered = questionCards.filter(
                    (card) => card.querySelector('input[type="radio"]:checked')
                ).length;
                fill.style.width = ((answered / total) * 100) + '%';
                countLabel.textContent = answered + ' / ' + total + ' answered';
            };

            quizForm.addEventListener('change', updateProgress);
            updateProgress();

            quizForm.addEventListener('submit', (event) => {
                const unanswered = questionCards.find(
                    (card) => !card.querySelector('input[type="radio"]:checked')
                );
                questionCards.forEach((card) => card.classList.remove('is-flagged'));

                if (unanswered) {
                    event.preventDefault();
                    unanswered.classList.add('is-flagged');
                    unanswered.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            });
        }
    }
})();
