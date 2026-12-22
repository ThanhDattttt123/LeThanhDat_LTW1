<?php
$dbPath  = __DIR__ . "/student_db.sqlite";
$sqlPath = __DIR__ . "/init_students.sql";

$pdo = new PDO("sqlite:" . $dbPath);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec(file_get_contents($sqlPath));
echo "OK\n";
