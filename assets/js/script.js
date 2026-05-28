document.addEventListener('DOMContentLoaded', function() {
    const registerForm = document.getElementById('registerForm');
    if( registerForm ) {
        const registerBtn = document.getElementById('registerBtn');
        registerBtn.addEventListener('click', async function(e) {
            e.preventDefault();

            const login = document.getElementById('login').value.trim();
            const password = document.getElementById('password').value;

            registerBtn.disabled = true;
            registerBtn.textContent = 'Регистрация...';
            try {
                const response = await fetch('/api/register', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ login, password })
                });

                const data = await response.json();

                if (data.success) {
                    window.location.href = data.redirect || '/login';
                } else {
                    let errorMessage = data.errors ? data.errors.join('\n') : (data.error || 'Ошибка регистрации');
                    showError(errorMessage);
                }
            } catch (error) {
                showError("Ошибка регистрации: " + error);
            } finally {
                registerBtn.disabled = false;
                registerBtn.textContent = 'Регистрация';
            }
        });
    }
});

function showError(error) {
    const errorContainer = document.getElementById('errorMessages');
    if (error.length > 0) {
        errorContainer.style.display = 'block';
    } else {
        errorContainer.style.display = 'none';
    }
    errorContainer.innerText = error;
}