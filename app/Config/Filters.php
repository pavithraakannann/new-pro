<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Filters\CSRF;
use CodeIgniter\Filters\DebugToolbar;
use CodeIgniter\Filters\Honeypot;
use CodeIgniter\Filters\InvalidChars;
use CodeIgniter\Filters\SecureHeaders;
use App\Filters\Auth;
use App\Filters\AuthApi;
use App\Filters\Is_admin;
use App\Filters\NoAuth;
use App\Filters\Is_agent;
use App\Filters\RolePermission;

class Filters extends BaseConfig
{
    /**
     * Configures aliases for Filter classes to
     * make reading things nicer and simpler.
     */
    public array $aliases = [
        'csrf'          => CSRF::class,
        'toolbar'       => DebugToolbar::class,
        'honeypot'      => Honeypot::class,
        'invalidchars'  => InvalidChars::class,
        'secureheaders' => SecureHeaders::class,
        'isLoggedIn' => Auth::class,
        'isApiAuthed' => AuthApi::class,
        'Is_admin' => Is_admin::class,
        'redirect_dashboard' => NoAuth::class,
        'Is_agent' => Is_agent::class,
        'RolePermission' => RolePermission::class,
    ];

    /**
     * List of filter aliases that are always
     * applied before and after every request.
     *
     * @var array<string, array<string, array<string, string>>>|array<string, array<string>>
     * @phpstan-var array<string, list<string>>|array<string, array<string, array<string, string>>>
     */
    public array $globals = [
        'before' => [
            // 'honeypot',
            // 'csrf',
            // 'invalidchars',
        ],
        'after' => [
            'toolbar'=>['except'=>'feed'],
            // 'honeypot',
            // 'secureheaders',
        ],
    ];

    /**
     * List of filter aliases that works on a
     * particular HTTP method (GET, POST, etc.).
     *
     * Example:
     * 'post' => ['foo', 'bar']
     *
     * If you use this, you should disable auto-routing because auto-routing
     * permits any HTTP method to access a controller. Accessing the controller
     * with a method you don't expect could bypass the filter.
     */
    public array $methods = [];

    /**
     * List of filter aliases that should run on any
     * before or after URI patterns.
     *
     * Example:
     * 'isLoggedIn' => ['before' => ['account/*', 'profiles/*']]
     */
    public array $filters = [
        'isLoggedIn' => ['before' => ['global*', 'admin*', 'all-master-save']],
        'isApiAuthed' => ['before' => ['api/authed*']],
        'Is_admin' => ['before' => ['admin*', 'api/admin*']],
        'RolePermission' => ['before' => ['admin*']],
        'Is_agent' => ['before' => ['agent*']],
        'csrf' => ['before' => ['forms/public/*']]
    ];
}
