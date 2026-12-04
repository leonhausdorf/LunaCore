# LunaCore

[![License: MIT](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE)
![PHP 8.0+](https://img.shields.io/badge/php-8.0%2B-777bb4.svg)
![Status: no longer maintained](https://img.shields.io/badge/status-no%20longer%20maintained-lightgrey.svg)

A small URL routing engine for PHP. Every request goes through one entry point, LunaCore matches the URL against a JSON route table and loads the view behind it. Routes are managed in a built-in setup panel, so adding a page takes no code.

![The setup panel: route count, changelog and recent activity](app/modules/assets/img/screenshot1.png)

> [!NOTE]
> LunaCore was built from 2020 to 2022 and is no longer maintained. The code stays here as a reference. The former website, documentation site and support channel are offline.

## Features

- **JSON route table.** Routes live in `app/storage/routes.json` and map a URL to a PHP file in `views/`.
- **URL parameters.** A segment written as `:name:` is passed to the view as `$_GET['name']`.
- **Setup panel.** Add, edit and delete routes in the browser at `/setup/`, protected by an admin login.
- **Activity log.** Logins and route changes are recorded and shown on the dashboard.
- **Modules.** Plain PHP classes in `app/modules/`, registered in one place and available in every view.
- **Templates.** Views render [Smarty](https://www.smarty.net/) templates, so PHP and HTML stay apart.

## Requirements

- PHP 8.0 or newer
- Apache with `mod_rewrite` and `.htaccess` enabled
- Write access for the web server to `app/storage/routes.json`, `app/storage/settings.json`, `app/storage/activity.json` and the Smarty compile directories `tmp/` and `app/tmp/`

## Getting started

1. Clone the repository into the document root of a virtual host. LunaCore expects to run at the root of a domain, not in a subfolder.

   ```sh
   git clone https://github.com/leonhausdorf/LunaCore.git
   ```

2. Read the [security notice](#security-notice) and turn the updater off.
3. Open `/setup/` in the browser and choose the admin credentials.
4. Sign in at `/setup/login/` and manage the routes from the dashboard.

## Routing

`app/storage/routes.json` maps each URL to a file relative to `views/`:

```json
{
  "/": "index.php",
  "/404/": "404.php",
  "/blog/:slug:/": "blog/post.php"
}
```

A request to `/blog/hello-world/` loads `views/blog/post.php` with `$_GET['slug']` set to `hello-world`. A URL without a matching route shows `views/404.php`.

A view is a plain PHP file. The bundled ones hand over to a Smarty template:

```php
<?php

$tpl = new Smarty();
$tpl->setTemplateDir('templates');
$tpl->setCompileDir('tmp');

$tpl->assign('SLUG', $_GET['slug'] ?? '');

$tpl->display('blog/post.tpl');
```

## Modules

A module is a PHP class in `app/modules/`. Register it in `loadModules()` in `app/modules/LunaCore.php`:

```php
public function loadModules() {
    require_once('examples/Database.php');
}
```

After that the class can be used in every view. `examples/Database.php` is a small PDO wrapper for MariaDB and MySQL and a starting point for your own modules.

## Project structure

| Path | Purpose |
| --- | --- |
| `index.php`, `Engine.php` | Entry point and the route matching |
| `app/modules/core/` | Routes, setup login, activity log, updater |
| `app/modules/examples/` | Example module |
| `app/modules/lib/` | Bundled libraries: Smarty and Spyc |
| `app/functions/` | Form handlers of the setup panel |
| `app/storage/` | Routes, settings and activity log as JSON |
| `views/` | PHP entry points of the pages |
| `templates/` | Smarty templates |

## Security notice

On every request LunaCore asks `api.lunacore.eu` for updates and can install files it receives from there. The project no longer runs that host. Before you run LunaCore anywhere, remove the `checkForUpdates()` call in `Engine.php`:

```php
$this->core->loadEssentials();
$this->core->checkForUpdates(); // remove this line
```

LunaCore has had no security review and receives no fixes. Treat it as a study project, not as a base for production sites.

## License

LunaCore's own code is released under the [MIT license](LICENSE). The bundled libraries, fonts and the admin theme keep their own licenses, see [THIRD-PARTY-NOTICES.md](THIRD-PARTY-NOTICES.md).
