<?php

$dbname = 'novgrandbank_db';
$dbuser = 'root';
$dbhost = 'localhost';
$dbpassword = '';

$link = new mysqli($dbhost, $dbuser, $dbpassword, $dbname);

if ($link->connect_error) {
    die ("Connection Failed!" . $link->connect_error);
}

?>