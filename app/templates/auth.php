<form method="POST" action="/login"  class="form">
    <div class="form-title">
        <h1>Авторизация</h1>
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
            <label for="login">
                Пароль:
            </label>
        </div>
        <div class="form-item__input">
            <input type="password" id="password" name="password">
        </div>
    </div>
    <div class="form-buttons">
        <button type="submit" class="button">Авторизация</button>
    </div>
    <div class="linkContainer">
        <a href="/">Зарегистрироваться</a>
    </div>
    <? if (isset($error)) { ?>
        <div class="error-messages"><?=$error;?></div>
    <?}?>
</form>