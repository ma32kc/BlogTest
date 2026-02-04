{* Post page: full article + similar posts *}
{include file='partials/header.tpl' title=$post.title}

<article class="post-full">
    <div class="post-cover">
        <img src="{$baseUrl}/{$post.image|escape}" alt="{$post.title|escape}">
    </div>
    <div class="post-content">
        <h1>{$post.title|escape}</h1>
        <p class="post-description">{$post.description|escape}</p>
        <div class="post-meta">
            <span>Просмотры: {$post.views}</span>
            <span>{$post.published_at|date_format:"%d.%m.%Y"}</span>
        </div>
        <div class="post-categories">
            {foreach $categories as $cat}
                <a href="{$baseUrl}/category/{$cat.slug|escape}" class="tag">{$cat.name|escape}</a>
            {/foreach}
        </div>
        <div class="post-text">
            {$post.body|escape|nl2br}
        </div>
    </div>
</article>

<section class="similar">
    <h2>Похожие статьи</h2>
    {if $similar|@count > 0}
        <div class="posts-grid">
            {foreach $similar as $item}
                <article class="post-card">
                    <a href="{$baseUrl}/post/{$item.id}">
                        <img src="{$baseUrl}/{$item.image|escape}" alt="{$item.title|escape}">
                    </a>
                    <div class="post-body">
                        <h3><a href="{$baseUrl}/post/{$item.id}">{$item.title|escape}</a></h3>
                        <p>{$item.description|escape}</p>
                    </div>
                </article>
            {/foreach}
        </div>
    {else}
        <p class="empty-state">Похожих статей пока нет.</p>
    {/if}
</section>

{include file='partials/footer.tpl'}
