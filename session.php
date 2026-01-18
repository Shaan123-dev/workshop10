<?php
// Secure session cookie configuration
$cookieParams = [
    'lifetime' => 0,
    'path'     => '/',
    'domain'   => '',              // keep empty for localhost
    'secure'   => false,           // set true if using HTTPS
    'httponly' => true,
    'samesite' => 'Lax'
];

session_set_cookie_params($cookieParams);
session_start();
