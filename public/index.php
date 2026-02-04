<?php

declare(strict_types=1);

/**
 * Front controller and minimal router.
 */

use App\BlogRepository;
use App\Database;
use App\View;

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/helpers.php';

header('Content-Type: text/html; charset=UTF-8');

$config = require __DIR__ . '/../config/config.php';

$db = new Database($config['db']);
$repo = new BlogRepository($db->pdo());
$view = new View(
    __DIR__ . '/../templates',
    __DIR__ . '/../cache',
    __DIR__ . '/../templates_c'
);

$baseUrl = $config['app']['base_url'];
$view->assign('baseUrl', $baseUrl);

$path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '', '/');

if ($path === '' || $path === 'index.php') {
    $categories = $repo->getCategoriesWithPosts();
    $categoryBlocks = [];
    foreach ($categories as $category) {
        $posts = $repo->getLatestPostsForCategory((int) $category['id'], 3);
        $categoryBlocks[] = [
            'category' => $category,
            'posts' => $posts,
        ];
    }

    $view->assign('categoryBlocks', $categoryBlocks);
    $view->display('home.tpl');
    exit;
}

if (str_starts_with($path, 'category/')) {
    $slug = trim(substr($path, strlen('category/')));
    $category = $repo->getCategoryBySlug($slug);
    if ($category === null) {
        http_response_code(404);
        $view->assign('message', 'Категория не найдена');
        $view->display('404.tpl');
        exit;
    }

    $sort = $_GET['sort'] ?? 'date';
    if (!in_array($sort, ['date', 'views'], true)) {
        $sort = 'date';
    }

    $page = max(1, (int) ($_GET['page'] ?? 1));
    $perPage = (int) $config['app']['per_page'];
    $total = $repo->countPostsByCategory((int) $category['id']);
    $pages = max(1, (int) ceil($total / $perPage));
    $page = min($page, $pages);
    $offset = ($page - 1) * $perPage;

    $posts = $repo->getPostsByCategory((int) $category['id'], $sort, $perPage, $offset);

    $view->assign('category', $category);
    $view->assign('posts', $posts);
    $view->assign('sort', $sort);
    $view->assign('page', $page);
    $view->assign('pages', $pages);
    $view->display('category.tpl');
    exit;
}

if (str_starts_with($path, 'post/')) {
    $id = (int) trim(substr($path, strlen('post/')));
    if ($id <= 0) {
        http_response_code(404);
        $view->assign('message', 'Статья не найдена');
        $view->display('404.tpl');
        exit;
    }

    $post = $repo->getPostById($id);
    if ($post === null) {
        http_response_code(404);
        $view->assign('message', 'Статья не найдена');
        $view->display('404.tpl');
        exit;
    }

    $repo->incrementViews($id);
    $post['views'] = (int) $post['views'] + 1;

    $categories = $repo->getPostCategories($id);
    $categoryIds = array_map(static fn (array $cat) => (int) $cat['id'], $categories);
    $similar = $repo->getSimilarPosts($id, $categoryIds, 3);

    $view->assign('post', $post);
    $view->assign('categories', $categories);
    $view->assign('similar', $similar);
    $view->display('post.tpl');
    exit;
}

http_response_code(404);
$view->assign('message', 'Страница не найдена');
$view->display('404.tpl');
