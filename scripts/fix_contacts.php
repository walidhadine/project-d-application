<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=example', 'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

    $existing = [];
    $stmt = $pdo->query("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA='example' AND TABLE_NAME='contacts'");
    $cols = $stmt->fetchAll(PDO::FETCH_COLUMN);
    foreach ($cols as $c) $existing[$c] = true;

    $queries = [];
    if (!isset($existing['first_name'])) {
        $queries[] = "ALTER TABLE contacts ADD COLUMN first_name VARCHAR(255) NOT NULL AFTER id";
    }
    if (!isset($existing['last_name'])) {
        $queries[] = "ALTER TABLE contacts ADD COLUMN last_name VARCHAR(255) NOT NULL AFTER first_name";
    }
    if (!isset($existing['email'])) {
        $queries[] = "ALTER TABLE contacts ADD COLUMN email VARCHAR(255) NOT NULL AFTER last_name";
    }
    if (!isset($existing['country'])) {
        $queries[] = "ALTER TABLE contacts ADD COLUMN country VARCHAR(255) NULL AFTER email";
    }
    if (!isset($existing['city'])) {
        $queries[] = "ALTER TABLE contacts ADD COLUMN city VARCHAR(255) NULL AFTER country";
    }

    foreach ($queries as $q) {
        echo "Running: $q\n";
        $pdo->exec($q);
    }

    // Ensure unique index on email
    $stmt = $pdo->query("SHOW INDEX FROM contacts WHERE Column_name='email'");
    $hasEmailIndex = false;
    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
        if ($row['Column_name'] === 'email') { $hasEmailIndex = true; break; }
    }
    if (!$hasEmailIndex) {
        echo "Creating unique index on email\n";
        $pdo->exec("ALTER TABLE contacts ADD UNIQUE INDEX contacts_email_unique (email)");
    }

    echo "Done\n";
} catch (PDOException $e) {
    echo 'ERROR: ' . $e->getMessage() . "\n";
}
