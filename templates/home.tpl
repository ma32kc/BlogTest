{* Home page: categories with latest posts *}
{include file='partials/header.tpl' title='Главная'}

<section class="hero">
    <h1>Категории блога</h1>
    <p>Смотрите последние статьи по каждой теме.</p>
</section>

{foreach $categoryBlocks as $block}
    <section class="category-block">
        <div class="category-header">
            <div>
                <h2>{$block.category.name|escape}</h2>
                <p>{$block.category.description|escape}</p>
            </div>
            <a class="btn" href="{$baseUrl}/category/{$block.category.slug|escape}">Все статьи</a>
        </div>

        {if $block.posts|@count > 0}
            <div class="posts-grid">
                {foreach $block.posts as $post}
                    <article class="post-card">
                        <a href="{$baseUrl}/post/{$post.id}">
                            <img src="{$baseUrl}/{$post.image|escape}" alt="{$post.title|escape}">
                        </a>
                        <div class="post-body">
                            <h3><a href="{$baseUrl}/post/{$post.id}">{$post.title|escape}</a></h3>
                            <p>{$post.description|escape}</p>
                            <div class="post-meta">
                                <span>Просмотры: {$post.views}</span>
                                <span>{$post.published_at|date_format:"%d.%m.%Y"}</span>
                            </div>
                        </div>
                    </article>
                {/foreach}
            </div>
        {else}
            <p class="empty-state">Пока нет статей в этой категории.</p>
        {/if}
    </section>
{/foreach}

{if $categoryBlocks|@count == 0}
    <p class="empty-state">Пока нет опубликованных категорий.</p>
{/if}

{include file='partials/footer.tpl'}
