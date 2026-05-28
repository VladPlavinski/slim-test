<div id="registerForm" class="form">
    <div class="form-title">
        <h1>Регистрация</h1>
    </div>
    <div class="form-item">
        <div class="form-item__title">
            <label for="login">
                Логин:
            </label>
        </div>
        <div class="form-item__input">
            <input type="text" id="login" name="login">
        </div>
    </div>
    <div class="form-item">
        <div class="form-item__title">
            <label for="password">
                Пароль:
            </label>
        </div>
        <div class="form-item__input">
            <input type="password" id="password" name="password">
        </div>
    </div>
    <div class="form-buttons">
        <button type="button" class="button" id="registerBtn">Регистрация</button>
    </div>
    <div class="linkContainer">
        Уже зарегистрированы? <a href="/login">Авторизоваться</a>
    </div>
    <div id="errorMessages" class="error-messages" style="display: none;"></div>
</div>