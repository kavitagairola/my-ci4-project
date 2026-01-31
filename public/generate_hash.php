<?php
$password = 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "<h2>Password Hash Generator</h2>";
echo "<p><strong>Password:</strong> {$password}</p>";
echo "<p><strong>Hash:</strong></p>";
echo "<textarea style='width:100%; height:100px'>{$hash}</textarea>";
echo "<hr>";
echo "<h3>SQL Query:</h3>";
echo "<textarea style='width:100%; height:150px'>";
echo "UPDATE admins SET password = '{$hash}' WHERE email = 'admin@example.com';";
echo "</textarea>";
echo "<hr>";
echo "<h3>Test:</h3>";
$test = password_verify('admin123', $hash);
echo "Verification: " . ($test ? '✓ VALID' : '✗ INVALID');
?>