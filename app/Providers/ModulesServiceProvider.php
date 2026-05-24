<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class ModulesServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $modulesPath = base_path('modules');
        if (!is_dir($modulesPath)) {
            return;
        }

        $moduleDirs = glob($modulesPath . '/*', GLOB_ONLYDIR);
        if ($moduleDirs === false) {
            return;
        }

        foreach ($moduleDirs as $modulePath) {
            $routesPath = $modulePath . '/Routes/web.php';
            if (is_file($routesPath)) {
                $this->loadRoutesFrom($routesPath);
            }

            $viewsPath = $modulePath . '/Views';
            if (is_dir($viewsPath)) {
                $moduleName = basename($modulePath);
                $this->loadViewsFrom($viewsPath, $moduleName);
            }
        }
    }
}
