<div>
    <div><h1 class="personal-name"><?=$userLogin ?? "Гость"?></h1></div>
    <form method="POST" action="/logout">
        <input type="hidden" name="user_id" value="<?= $userId ?>">
        <button type="submit">Выйти</button>
    </form>
</div>