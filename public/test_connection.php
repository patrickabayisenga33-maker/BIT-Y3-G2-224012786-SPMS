<?php
require_once __DIR__ . '/../config/database.php';

try {
    $pdo = db();

    echo "SUCCESS! SPMS database connected successfully.";

} catch (Throwable $e) {
    echo "ERROR: " . htmlspecialchars($e->getMessage());
}
?>