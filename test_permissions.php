<?php

$dir = 'C:/wamp64/www/competframework/bootstrap/cache';

echo "Testing directory: $dir\n\n";

// Check if directory exists
if (is_dir($dir)) {
    echo "✓ Directory exists\n";
} else {
    echo "✗ Directory does NOT exist\n";
    echo "Attempting to create it...\n";
    if (mkdir($dir, 0777, true)) {
        echo "✓ Directory created successfully\n";
    } else {
        echo "✗ Failed to create directory\n";
    }
}

// Check if directory is readable
if (is_readable($dir)) {
    echo "✓ Directory is readable\n";
} else {
    echo "✗ Directory is NOT readable\n";
}

// Check if directory is writable
if (is_writable($dir)) {
    echo "✓ Directory is writable\n";
} else {
    echo "✗ Directory is NOT writable\n";
}

// Try to create a test file
$testFile = $dir . '/test_' . time() . '.txt';
echo "\nTrying to create test file: $testFile\n";

$result = @file_put_contents($testFile, 'test content');
if ($result !== false) {
    echo "✓ Successfully created test file\n";
    unlink($testFile);
    echo "✓ Successfully deleted test file\n";
} else {
    echo "✗ Failed to create test file\n";
}

echo "\nDirectory permissions:\n";
$perms = fileperms($dir);
echo "Permissions: " . substr(sprintf('%o', $perms), -4) . "\n";

echo "\nCurrent PHP user: " . get_current_user() . "\n";