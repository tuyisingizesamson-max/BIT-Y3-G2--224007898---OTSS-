<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/../app/Core/Database.php';
require_once __DIR__ . '/../app/Core/validator.php';

$username = $argv[1] ?? '';
$email = $argv[2] ?? '';
if (!preg_match('/^[A-Za-z0-9_.-]{3,50}$/', $username) ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) {
    fwrite(STDERR, "Usage: php tools/create_admin.php <username> <email>\n");
    exit(1);
}

fwrite(STDOUT, "Choose an administrator password (12+ characters, uppercase/lowercase, number, symbol): ");
$password = trim((string) fgets(STDIN));
$validator = new Validator();
$validator->administratorPassword($password);
if (!$validator->passed()) {
    foreach ($validator->getErrors() as $error) {
        fwrite(STDERR, $error . "\n");
    }
    exit(1);
}

$connection = (new Database())->connect();
$stmt = $connection->prepare(
    "INSERT INTO users (username, email, password_hash, role)
     VALUES (?, ?, ?, 'admin')"
);
try {
    $stmt->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT)]);
    fwrite(STDOUT, "Administrator account created.\n");
} catch (PDOException $error) {
    if ($error->getCode() === '23000') {
        fwrite(STDERR, "That username or email is already in use.\n");
        exit(1);
    }
    throw $error;
} finally {
    $password = '';
}
