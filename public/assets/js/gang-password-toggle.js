(() => {
    const eye = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>';
    const eyeOff = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3l18 18M10.6 10.6a2 2 0 0 0 2.8 2.8M6 6c-2.6 2-4 6-4 6s3.6 7 10 7a10 10 0 0 0 4-.8M9 5.4a10 10 0 0 1 3-.4c6.4 0 10 7 10 7a15 15 0 0 1-2.6 3.5"/></svg>';
    const ar = document.documentElement.lang.startsWith('ar');
    function install(input) {
        if (input.closest('.gang-password-field') || input.disabled) return;
        const wrap = document.createElement('span');
        wrap.className = 'gang-password-field';
        input.before(wrap); wrap.append(input);
        const button = document.createElement('button');
        button.type = 'button'; button.className = 'gang-password-eye';
        function render(visible) {
            input.type = visible ? 'text' : 'password';
            const label = visible ? (ar ? 'إخفاء كلمة المرور' : 'Hide password') : (ar ? 'إظهار كلمة المرور' : 'Show password');
            button.setAttribute('aria-label', label); button.title = label;
            button.setAttribute('aria-pressed', String(visible));
            button.innerHTML = visible ? eyeOff : eye;
        }
        button.addEventListener('click', event => { event.preventDefault(); render(input.type === 'password'); });
        render(false); wrap.append(button);
    }
    document.querySelectorAll('input[type="password"]').forEach(install);
})();
