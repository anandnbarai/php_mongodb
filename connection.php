<?php

error_reporting(1);
require_once __DIR__ . '/vendor/autoload.php';

$connectionString = 'mongodb://localhost:27017/myDatabase';

$mongoClient = new MongoDB\Client($connectionString);

$databaseName = 'myDatabase';

$colName = 'person';
$c1 = $mongoClient->selectCollection($databaseName, $colName);

define('CHAT_KEY', hash('sha256', 'my_super_secret_chat_key', true));

include_once "chat_class.php";
$mongo = new db_class;