<?php
/**
 * Plugin Name: Print Builder Suite
 * Description: Foundation for a commercial WooCommerce print builder suite.
 * Version: 1.0.0
 * Author: Print Builder Suite
 * Text Domain: print-builder-suite
 * Domain Path: /languages
 * Requires PHP: 8.2
 * Requires at least: 6.4
 * Requires Plugins: woocommerce
 *
 * @package PrintBuilderSuite
 */

declare(strict_types=1);

use PrintBuilderSuite\Autoloader;
use PrintBuilderSuite\Core\Activator;
use PrintBuilderSuite\Core\Deactivator;
use PrintBuilderSuite\Plugin;
use PrintBuilderSuite\Service_Container;

if (! defined('ABSPATH')) {
	exit;
}

define('PBS_VERSION', '1.0.0');
define('PBS_SCHEMA_VERSION', '1.2.0');
define('PBS_FILE', __FILE__);
define('PBS_PATH', plugin_dir_path(__FILE__));
define('PBS_URL', plugin_dir_url(__FILE__));
define('PBS_BASENAME', plugin_basename(__FILE__));
define('PBS_REST_NAMESPACE', 'pbs/v1');

require_once PBS_PATH . 'includes/Autoloader.php';

$pbs_autoloader = new Autoloader(PBS_PATH . 'includes');
$pbs_autoloader->register();

register_activation_hook(
	__FILE__,
	static function (): void {
		$container = new Service_Container();
		$activator = new Activator($container);
		$activator->activate();
	}
);

register_deactivation_hook(
	__FILE__,
	static function (): void {
		$container = new Service_Container();
		$deactivator = new Deactivator($container);
		$deactivator->deactivate();
	}
);

add_action(
	'plugins_loaded',
	static function (): void {
		$plugin = new Plugin(new Service_Container());
		$plugin->boot();
	}
);
