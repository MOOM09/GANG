(() => {
    const ar = document.documentElement.lang.startsWith('ar');
    document.querySelectorAll('[data-role-password]').forEach(button => {
        const input = document.getElementById(button.getAttribute('aria-controls'));
        if (!input) return;
        button.addEventListener('click', () => {
            const visible = input.type === 'password';
            input.type = visible ? 'text' : 'password';
            button.setAttribute('aria-pressed', String(visible));
            const label = visible ? (ar ? 'إخفاء كلمة المرور' : 'Hide password') : (ar ? 'إظهار كلمة المرور' : 'Show password');
            button.setAttribute('aria-label', label);
            button.title = label;
        });
    });
})();
