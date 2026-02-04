{include file='partials/header.tpl' title='Ошибка'}

<section class="not-found">
    <h1>404</h1>
    <p>{$message|default:'Страница не найдена'}</p>
    <a class="btn" href="{$baseUrl}/">На главную</a>
</section>

{include file='partials/footer.tpl'}
