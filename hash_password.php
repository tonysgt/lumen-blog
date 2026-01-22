<?php
// php hash_plain.php "secret123"
$password = $argv[1] ?? 'secret123';
$hashed = password_hash($password, PASSWORD_DEFAULT);  // Bcrypt/Argon2
echo $hashed . "\n";