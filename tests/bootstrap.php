<?php
// ========= Bootstrap for C:\xampp\htdocs\opencartMaster =========

define('DIR_ROOT',   realpath(__DIR__ . '/..') . DIRECTORY_SEPARATOR);
define('DIR_SYSTEM', DIR_ROOT . 'system' . DIRECTORY_SEPARATOR);

// ---- Core constants some libs require at include-time
if (!defined('DB_PREFIX'))   define('DB_PREFIX', 'oc_');   // '' is also fine
if (!defined('STORE_ID'))    define('STORE_ID', 0);
if (!defined('LANGUAGE_ID')) define('LANGUAGE_ID', 0);

// Composer (optional)
$composer = DIR_ROOT . 'vendor/autoload.php';
if (file_exists($composer)) { require_once $composer; }

// ---- Core engine bits
require_once DIR_SYSTEM . 'engine/registry.php';

// Load Config from either location, then ALIAS to Library\Config so tests can use one name
if (file_exists(DIR_SYSTEM . 'library/config.php')) {
    require_once DIR_SYSTEM . 'library/config.php';
}
if (file_exists(DIR_SYSTEM . 'engine/config.php')) {
    require_once DIR_SYSTEM . 'engine/config.php';
}
if (class_exists('\Opencart\System\Engine\Config') && !class_exists('\Opencart\System\Library\Config')) {
    class_alias('\Opencart\System\Engine\Config', '\Opencart\System\Library\Config');
}
if (!class_exists('\Opencart\System\Library\Config')) {
    // Fallback stub so tests still run even if no Config class is present
    class _OcTest_Config {
        private array $data = [];
        public function get(string $k) { return $this->data[$k] ?? ''; } // some builds return '' for missing
        public function set(string $k, $v): void { $this->data[$k] = $v; }
        public function has(string $k): bool { return array_key_exists($k, $this->data); }
    }
    class_alias('_OcTest_Config', '\Opencart\System\Library\Config');
}

// ---- Optional libs (include if present; tests will SKIP if classes missing)
@include_once DIR_SYSTEM . 'library/document.php';
@include_once DIR_SYSTEM . 'library/url.php';
@include_once DIR_SYSTEM . 'library/response.php';
@include_once DIR_SYSTEM . 'library/request.php';
@include_once DIR_SYSTEM . 'library/language.php';
@include_once DIR_SYSTEM . 'library/cart/currency.php';
@include_once DIR_SYSTEM . 'library/cart/cart.php';
@include_once DIR_SYSTEM . 'library/image.php';

// Event is often under engine
@include_once DIR_SYSTEM . 'engine/event.php';

// Safe temp dirs for file-using tests
if (!defined('DIR_IMAGE')) {
    define('DIR_IMAGE', sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'oc_test_image' . DIRECTORY_SEPARATOR);
    if (!is_dir(DIR_IMAGE)) @mkdir(DIR_IMAGE, 0777, true);
}
if (!defined('DIR_LOGS')) {
    define('DIR_LOGS', sys_get_temp_dir() . DIRECTORY_SEPARATOR);
}
