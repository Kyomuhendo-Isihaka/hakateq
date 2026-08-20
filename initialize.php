<?php
$dev_data = array(
    'id' => '-1',
    'firstname' => 'Developer',
    'lastname' => '',
    'username' => getenv('HAKATEQ_DEV_USERNAME') ?: 'developer',
    'password' => getenv('HAKATEQ_DEV_PASSWORD_HASH') ?: '',
    'last_login' => '',
    'date_updated' => '',
    'date_added' => ''
);

if(!defined('base_url')) define('base_url', getenv('HAKATEQ_BASE_URL') ?: 'http://localhost/hakateq/');
if(!defined('base_app')) define('base_app', str_replace('\\', '/', __DIR__) . '/');
if(!defined('dev_data')) define('dev_data', $dev_data);

if(!defined('DB_SERVER')) define('DB_SERVER', getenv('HAKATEQ_DB_HOST') ?: 'localhost');
if(!defined('DB_USERNAME')) define('DB_USERNAME', getenv('HAKATEQ_DB_USERNAME') ?: 'root');
if(!defined('DB_PASSWORD')) define('DB_PASSWORD', getenv('HAKATEQ_DB_PASSWORD') ?: '');
if(!defined('DB_NAME')) define('DB_NAME', getenv('HAKATEQ_DB_NAME') ?: 'hakateq_db');
?>