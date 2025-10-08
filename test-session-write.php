<?php
$path = 'writable/session';

if (is_writable($path)) {
    echo "✅ '$path' is writable!";
} else {
    echo "❌ '$path' is NOT writable!";
}
?>
