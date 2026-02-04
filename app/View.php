<?php

declare(strict_types=1);

namespace App;

use Smarty;

/**
 * Thin wrapper around Smarty rendering.
 */
final class View
{
    /**
     * @var Smarty
     */
    private Smarty $smarty;

    /**
     * @param string $templatesDir
     * @param string $cacheDir
     * @param string $compileDir
     */
    public function __construct(string $templatesDir, string $cacheDir, string $compileDir)
    {
        $this->smarty = new Smarty();
        $this->smarty->setTemplateDir($templatesDir);
        $this->smarty->setCacheDir($cacheDir);
        $this->smarty->setCompileDir($compileDir);
    }

    /**
     * @param string $key
     * @param mixed $value
     * @return void
     */
    public function assign(string $key, mixed $value): void
    {
        $this->smarty->assign($key, $value);
    }

    /**
     * @param string $template
     * @return void
     */
    public function display(string $template): void
    {
        $this->smarty->display($template);
    }
}
