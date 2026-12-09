(() => {
    const passwordInput = document.getElementById('password');
    const toggle = document.getElementById('toggle-password');
    const eye = document.getElementById('eye');
    const eyeOff = document.getElementById('eye-off');
    const form = document.getElementById('login-form');
    const submit = document.getElementById('submit-login');
    const spinner = submit.querySelector('.spinner');

    function setPasswordVisible(visible) {
        passwordInput.type = visible ? 'text' : 'password';
        toggle.setAttribute('aria-label', visible ? 'Ẩn mật khẩu' : 'Hiện mật khẩu');
        eye.hidden = visible;
        eyeOff.hidden = !visible;
    }

    toggle.addEventListener('click', () => {
        setPasswordVisible(passwordInput.type === 'password');
    });
    toggle.hidden = false;

    form.addEventListener('submit', () => {
        submit.disabled = true;
        spinner.removeAttribute('hidden');
    });

    window.addEventListener('pageshow', () => {
        setPasswordVisible(false);
        submit.disabled = false;
        spinner.setAttribute('hidden', '');
    });
})();
