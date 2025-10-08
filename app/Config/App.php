<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class App extends BaseConfig
{
    public string $baseURL = 'http://localhost:8080/';
    public $allowedHostnames = [];
    public string $indexPage = '';
    public string $uriProtocol = 'REQUEST_URI';
    public string $defaultLocale = 'en';
    public bool $negotiateLocale = false;
    public array $supportedLocales = ['en'];
    public string $appTimezone = 'UTC';
    public string $charset = 'UTF-8';
    public bool $forceGlobalSecureRequests = false;
    public array $proxyIPs = [];
    public bool $CSPEnabled = false;

    // ✅ Session configuration
    public string $sessionDriver = 'CodeIgniter\Session\Handlers\FileHandler';
    public string $sessionSavePath = 'C:/xampp/htdocs/new-pro/writable/session';
    public bool $sessionAutoStart = true;
    public int $sessionExpiration = 7200;
    public string $sessionCookieName = 'ci_session';
    public bool $sessionMatchIP = false;
    public int $sessionTimeToUpdate = 300;
    public bool $sessionRegenerateDestroy = false;
}

