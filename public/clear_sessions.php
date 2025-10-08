<?php
$files = glob(__DIR__ . '/writable/session/*'); // Get all session files
foreach ($files as $file) {
    if (is_file($file)) {
        unlink($file); // Delete each file
    }
}
echo "Session files deleted successfully.";
?>
