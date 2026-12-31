<?php

use CodeIgniter\CLI\CLI;

$vars = get_defined_vars();
$code = (string) ($vars['code'] ?? '');
$message = (string) ($vars['message'] ?? '');
unset($vars);

CLI::error('ERROR: ' . $code);
CLI::write($message);
CLI::newLine();
