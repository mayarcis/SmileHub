<?php
// Convenience entry point: http://localhost/SmileHub/ -> installer (first run) or the website.
if (!is_file(__DIR__ . '/config/installed.lock')) {
    header('Location: install.php');
} else {
    header('Location: public/index.php');
}
exit;
