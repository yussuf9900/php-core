<?php

declare(strict_types=1);

namespace Yussuf\Core;

abstract class Controller
{
    protected static ?string $viewsBasePath = null;

    public static function setViewsBasePath(string $path): void
    {
        self::$viewsBasePath = rtrim($path, '/\\');
    }

    public static function getViewsBasePath(): string
    {
        if (self::$viewsBasePath !== null) {
            return self::$viewsBasePath;
        }

        if (defined('BASEPATH')) {
            $path = constant('BASEPATH') . '/src/views';
            if (is_dir($path)) {
                return $path;
            }
            $altPath = constant('BASEPATH') . '/src/Views';
            if (is_dir($altPath)) {
                return $altPath;
            }
            return $path;
        }

        return getcwd() . '/src/views';
    }

    protected function renderView(string $view, object|array $data = []): void
    {
        $basePath = self::getViewsBasePath();
        $viewPath = $basePath . '/' . ltrim($view, '/') . '.php';

        if (!file_exists($viewPath)) {
            $altViewPath = dirname($basePath) . '/Views/' . ltrim($view, '/') . '.php';
            if (file_exists($altViewPath)) {
                $viewPath = $altViewPath;
            } else {
                throw new \RuntimeException("Erreur : La vue '{$view}' est introuvable au chemin : {$viewPath}");
            }
        }

        require $viewPath;
    }
}
