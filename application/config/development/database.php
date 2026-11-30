<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$active_group = 'default';
$query_builder = TRUE;
$db['default'] = array(
    'dsn'      => '',
    'hostname' => getenv('MACK_DB_HOST') ?: 'localhost',
    'username' => getenv('MACK_DB_USER') ?: '',
    'password' => getenv('MACK_DB_PASSWORD') ?: '',
    'database' => getenv('MACK_DB_NAME') ?: 'ricagrovet_webpos',
    'dbdriver' => 'mysqli',
    'dbprefix' => '',
    'pconnect' => FALSE,
    'db_debug' => TRUE,
    'cache_on' => FALSE,
    'cachedir' => '',
    'char_set' => 'utf8',
    'dbcollat' => 'utf8_general_ci',
    'swap_pre' => '',
    'encrypt' => FALSE,
    'compress' => FALSE,
    'stricton' => FALSE,
    'failover' => array(),
    'save_queries' => TRUE
);

$private_config = APPPATH.'config/development/database.local.php';
if (is_file($private_config)) {
    $private_db = include $private_config;
    if (is_array($private_db)) {
        $db['default'] = array_merge($db['default'], $private_db);
    }
}
