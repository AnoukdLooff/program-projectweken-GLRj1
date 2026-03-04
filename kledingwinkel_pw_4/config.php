<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

$db = 'items.sqlite';
try {
    $pdo = new PDO("sqlite:$db");

}
catch (PDOException $e) {
    echo $e->getMessage();
}