<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=example', 'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $sql = "SELECT COLUMN_NAME, COLUMN_TYPE FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA='example' AND TABLE_NAME='contacts' ORDER BY ORDINAL_POSITION";
    $stmt = $pdo->query($sql);
    $cols = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if (empty($cols)) {
        echo "NO_TABLE\n";
        exit(0);
    }
    foreach ($cols as $c) {
        echo $c['COLUMN_NAME'] . "\t" . $c['COLUMN_TYPE'] . "\n";
    }
} catch (PDOException $e) {
    echo 'ERROR: ' . $e->getMessage() . "\n";
}
