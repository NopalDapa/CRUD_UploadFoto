<?php

#ubah disini
$host = "127.0.0.1";
$port = "...";
$username = "...";
$password = "...";
$db = "...";

$dsn = sprintf('mysql:host=%s;port=%s;dbname=%s', $host, $port, $db);
$pdo = new PDO($dsn, $username, $password);
