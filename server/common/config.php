<?php
// Docker Compose から渡されたアプリ用の接続情報を使用する
define('DSN', 'mysql:host=db;dbname=' . getenv('MYSQL_DATABASE') . ';charset=utf8mb4');
define('USER', getenv('MYSQL_USER'));
define('PASSWORD', getenv('MYSQL_PASSWORD'));
