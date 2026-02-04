{* Category page: list posts with sort and pagination *}
{include file='partials/header.tpl' title=$category.name}

<section class="category-hero">
    <h1>{$category.name|escape}</h1>
    <p>{$category.description|escape}</p>
</section>

<div class="controls">
    <div class="sort">
        <span>Сортировать:</span>
        <a class="{if $sort == 'date'}active{/if}" href="{$baseUrl}/category/{$category.slug|escape}?sort=date">по дате</a>
        <a class="{if $sort == 'views'}active{/if}" href="{$baseUrl}/category/{$category.slug|escape}?sort=views">по просмотрам</a>
    </div>
</div>

{if $posts|@count > 0}
    <div class="posts-grid">
        {foreach $posts as $post}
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
    <p class="empty-state">В этой категории пока нет статей.</p>
{/if}

{if $pages > 1}
    <div class="pagination">
        {section name=p loop=$pages}
            {assign var=pageNum value=$smarty.section.p.index+1}
            <a class="{if $pageNum == $page}active{/if}" href="{$baseUrl}/category/{$category.slug|escape}?sort={$sort}&page={$pageNum}">{$pageNum}</a>
        {/section}
    </div>
{/if}

{include file='partials/footer.tpl'}
