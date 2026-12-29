<?php 

require_once __DIR__ . '/../common/functions.php';

try {
    $dbh = connect_db();
    $sql_file = __DIR__ . '/sql/db_setup.sql';
    $sql = file_get_contents($sql_file);
    $dbh->exec($sql);

    echo 'セットアップが完了しました';

} catch (PDOException $e) {
    http_response_code(500);
    echo "テーブルを作成できませんでした。";
    exit;
}
