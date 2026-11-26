<?php
require __DIR__ . '/vendor/autoload.php';

use Electiva\config\settings\sysConfig;
use Electiva\frontController;

$globalConfig = new sysConfig();
$globalConfig->existController();

$frontController = new frontController();
