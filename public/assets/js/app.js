/**
 * Finanças+ — comportamento global da interface.
 */
(function () {
    'use strict';

    /* ---------------- Tema (claro/escuro) ---------------- */
    const THEME_KEY = 'financas_theme';
    const root = document.documentElement;

    function applyTheme(theme) {
        root.setAttribute('data-theme', theme);
        document.querySelectorAll('[data-theme-icon]').forEach((el) => {
            el.className = theme === 'dark' ? 'fa-solid fa-sun' : 'fa-solid fa-moon';
        });
    }

    function initTheme() {
        const saved = localStorage.getItem(THEME_KEY) || document.body.dataset.userTheme || 'light';
        applyTheme(saved);
    }

    window.toggleTheme = function () {
        const current = root.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
        const next = current === 'dark' ? 'light' : 'dark';
        localStorage.setItem(THEME_KEY, next);
        applyTheme(next);

        if (window.APP_URL) {
            fetch(window.APP_URL + '/settings/theme', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'theme=' + next + '&_csrf=' + encodeURIComponent(window.CSRF_TOKEN || ''),
            }).catch(() => {});
        }
    };

    /* ---------------- Sidebar mobile ---------------- */
    window.toggleSidebar = function () {
        document.querySelector('.sidebar')?.classList.toggle('show');
        document.querySelector('.sidebar-backdrop')?.classList.toggle('show');
    };

    /* ---------------- Confirmação de exclusão (SweetAlert2, com fallback nativo) ---------------- */
    window.confirmDelete = function (formOrUrl, message) {
        message = message || 'Esta ação não poderá ser desfeita.';

        if (typeof Swal === 'undefined') {
            const confirmed = window.confirm('Tem certeza? ' + message);
            if (confirmed) {
                if (typeof formOrUrl === 'string') {
                    window.location.href = formOrUrl;
                } else if (formOrUrl instanceof HTMLFormElement) {
                    formOrUrl.submit();
                }
            }
            return false;
        }

        Swal.fire({
            title: 'Tem certeza?',
            text: message,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sim, excluir',
            cancelButtonText: 'Cancelar',
            confirmButtonColor: '#EF4444',
            reverseButtons: true,
        }).then((result) => {
            if (!result.isConfirmed) return;

            if (typeof formOrUrl === 'string') {
                window.location.href = formOrUrl;
            } else if (formOrUrl instanceof HTMLFormElement) {
                formOrUrl.submit();
            }
        });

        return false;
    };

    /* ---------------- Máscara simples de moeda (BRL) ---------------- */
    function maskMoneyInput(el) {
        el.addEventListener('input', () => {
            let value = el.value.replace(/\D/g, '');
            value = (parseInt(value || '0', 10) / 100).toFixed(2) + '';
            const parts = value.split('.');
            parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            el.value = parts.join(',');
        });
    }

    /* ---------------- Init geral ---------------- */
    document.addEventListener('DOMContentLoaded', function () {
        initTheme();

        if (window.AOS) {
            AOS.init({ duration: 600, once: true, offset: 40 });
        }

        document.querySelectorAll('.money-mask').forEach(maskMoneyInput);

        // Usa posicionamento "fixed" nos dropdowns para que o menu não seja cortado
        // por containers com overflow:hidden (ex: os cards coloridos de cartão/conta).
        if (window.bootstrap) {
            document.querySelectorAll('[data-bs-toggle="dropdown"]').forEach((el) => {
                bootstrap.Dropdown.getOrCreateInstance(el, {
                    popperConfig: (defaultConfig) => ({ ...defaultConfig, strategy: 'fixed' }),
                });
            });
        }

        // Fecha sidebar mobile ao clicar fora
        document.querySelector('.sidebar-backdrop')?.addEventListener('click', window.toggleSidebar);

        // Ativa o item de menu correspondente à rota atual
        const path = window.location.pathname.replace(window.APP_BASE || '', '');
        document.querySelectorAll('.nav-link-item, .bottom-nav-item').forEach((link) => {
            const href = link.getAttribute('href') || '';
            if (href && path.indexOf(href.replace(window.APP_BASE || '', '')) === 0 && href !== '#') {
                link.classList.add('active');
            }
        });
    });
})();
