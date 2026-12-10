<?php
// Run only from a local terminal, outside the web root.
if (PHP_SAPI !== 'cli' || $argc !== 2) {
    exit("Usage: php reset-admin.php C:/xampp/htdocs/wordpress\n");
}
$path = realpath($argv[1]);
if (!$path || !is_file($path . '/wp-config.php') || !is_file($path . '/wp-load.php')) {
    fwrite(STDERR, "WordPress configuration not found.\n");
    exit(1);
}
$_SERVER['HTTP_HOST'] = 'localhost';
$_SERVER['SERVER_NAME'] = 'localhost';
$_SERVER['REQUEST_URI'] = '/wordpress/';
$_SERVER['SERVER_PORT'] = '80';
require $path . '/wp-load.php';
if (get_option('blogname') !== 'Qostanay News') {
    fwrite(STDERR, "Unexpected site. No password changed.\n");
    exit(1);
}
$user = get_user_by('login', 'techadmin');
if (!$user || !user_can($user, 'manage_options')) {
    fwrite(STDERR, "Expected administrator not found.\n");
    exit(1);
}
$password = bin2hex(random_bytes(16));
wp_set_password($password, $user->ID);
WP_Session_Tokens::get_instance($user->ID)->destroy_all();
echo "Login: techadmin\nNew password: " . $password . "\n";
