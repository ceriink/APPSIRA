document.documentElement.classList.add('simdes-reveal-enabled');

document.addEventListener('DOMContentLoaded', () => {
    if (window.lucide) {
        window.lucide.createIcons();
    }

    const menuToggle = document.querySelector('.menu-toggle');
    const navigation = document.querySelector('.primary-nav');

    if (menuToggle && navigation) {
        menuToggle.addEventListener('click', () => {
            const isOpen = menuToggle.getAttribute('aria-expanded') === 'true';
            menuToggle.setAttribute('aria-expanded', String(!isOpen));
            menuToggle.setAttribute('aria-label', isOpen ? 'Buka menu' : 'Tutup menu');
            navigation.classList.toggle('is-open', !isOpen);
        });

        navigation.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                navigation.classList.remove('is-open');
                menuToggle.setAttribute('aria-expanded', 'false');
                menuToggle.setAttribute('aria-label', 'Buka menu');
            });
        });
    }

    document.querySelectorAll('[data-password-toggle]').forEach(button => {
        const passwordInput = document.getElementById(button.dataset.passwordToggle);

        if (!passwordInput) {
            return;
        }

        button.addEventListener('click', () => {
            const shouldShow = passwordInput.type === 'password';
            passwordInput.type = shouldShow ? 'text' : 'password';
            button.setAttribute('aria-pressed', String(shouldShow));
            button.setAttribute('aria-label', `${shouldShow ? 'Sembunyikan' : 'Tampilkan'} ${button.dataset.passwordLabel}`);
        });
    });

    const billingButtons = document.querySelectorAll('.billing-option');

    billingButtons.forEach(button => {
        button.addEventListener('click', () => {
            const period = button.dataset.period;

            billingButtons.forEach(option => {
                const isActive = option === button;
                option.classList.toggle('active', isActive);
                option.setAttribute('aria-pressed', String(isActive));
            });

            document.querySelectorAll('.price-amount').forEach(price => {
                price.textContent = price.dataset[period];
            });

            document.querySelectorAll('.price-period').forEach(label => {
                label.textContent = label.dataset[`${period}Unit`];
            });

            document.querySelectorAll('.price-test-label').forEach(label => {
                label.textContent = label.dataset[period];
            });

            document.querySelectorAll('[data-package-select]').forEach(link => {
                const url = new URL(link.href, window.location.origin);
                url.searchParams.set('periode', period);
                link.href = url.toString();
            });
        });
    });

    const revealItems = document.querySelectorAll('.reveal');

    if (!('IntersectionObserver' in window)) {
        revealItems.forEach(item => item.classList.add('is-visible'));
        return;
    }

    const revealObserver = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                revealObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });

    revealItems.forEach(item => revealObserver.observe(item));
});
