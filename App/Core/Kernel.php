<?php

declare(strict_types=1);

namespace App\Core;

use App\Core\Router\Router;
use App\Core\Http\Request;

class Kernel
{
    private Request $request;
    public function __construct(private string $environment)
    {
        $this->environment = $environment;
        \error_reporting(error_level: 0);
        if ($environment === 'dev') {
            \error_reporting(error_level: E_ALL);
            \ini_set(option: 'display_errors', value: '1');
        }
        $this->boot();
        $this->request = new Request();
    }

    private function boot(): void
    {
        date_default_timezone_set(timezoneId: getenv(name: 'APP_TIMEZONE') ?: 'UTC');
    }

    public function run()
    {
        $router = new Router($this->request);
        require_once dirname(__DIR__, 2)."/config/routes.php";
        $router->resolve();
    }

    public static function projectDir(): string
    {
        return dirname(__DIR__, 2);
    }

}