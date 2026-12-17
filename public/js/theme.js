/**
 * Smart Grocery — Dark / Light mode toggle
 */
(function () {
    'use strict';

    var KEY = 'sg-theme';

    function getStoredTheme() {
        return localStorage.getItem(KEY);
    }

    function getSystemTheme() {
        return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    }

    function getActiveTheme() {
        return document.documentElement.getAttribute('data-bs-theme')
            || getStoredTheme()
            || getSystemTheme();
    }

    function updateIcons(theme) {
        document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
            var icon = btn.querySelector('i');
            if (!icon) return;
            if (icon.classList.contains('fas') || btn.classList.contains('admin-theme-btn')) {
                icon.className = theme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
            } else {
                icon.className = theme === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-stars-fill';
            }
        });
    }

    function applyTheme(theme) {
        document.documentElement.setAttribute('data-bs-theme', theme);
        document.documentElement.setAttribute('data-theme', theme);
        localStorage.setItem(KEY, theme);

        if (document.body && document.body.classList.contains('admin-body')) {
            document.body.classList.toggle('admin-dark', theme === 'dark');
        }

        updateIcons(theme);
    }

    function toggleTheme() {
        var next = getActiveTheme() === 'dark' ? 'light' : 'dark';
        applyTheme(next);
    }

    function bindToggleButtons() {
        document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
            if (btn.dataset.themeBound === '1') return;
            btn.dataset.themeBound = '1';
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                toggleTheme();
            });
        });
    }

    // Prevent flash — safe in <head> (no body access)
    var initial = getStoredTheme() || getSystemTheme();
    document.documentElement.setAttribute('data-bs-theme', initial);
    document.documentElement.setAttribute('data-theme', initial);

    function init() {
        applyTheme(getStoredTheme() || getSystemTheme());
        bindToggleButtons();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
