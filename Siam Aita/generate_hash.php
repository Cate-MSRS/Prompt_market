<?php
/**
 * Password Hash Generator
 * This script generates a bcrypt hash for the password: Siam12345
 */

$password = 'Siam12345';
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "Password: $password\n";
echo "Hash: $hash\n";
echo "\nCopy this hash to databasetable.sql\n";
?>
