<?php

// require_once('vendor/autoload.php');
require_once __DIR__ . '/../vendor/autoload.php';

ORM::configure('mysql:host=localhost;dbname=tugas_individu');
ORM::configure('username', 'root');
ORM::configure('password', '');
//nantinya dapat digunakan untuk melihat hasil query
ORM::configure('logging', true);

?>