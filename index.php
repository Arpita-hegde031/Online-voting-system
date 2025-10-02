<?php
// index.php - Landing Page Router

// Start Output Buffering as the absolute first line
ob_start();

session_start();

// Check for a simplified session 
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header('Location: dashboard.php');
    exit;
} else {
    header('Location: login.php');
    exit;
}

// Flush the buffer and send it (though exit() prevents this)
ob_end_flush();
?>