<?php
/**
 * Session Manager for UrbanEye
 * Safely starts sessions and prevents duplicate session_start() calls
 */

function start_session_safely() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

// Auto-start session when this file is included
start_session_safely();
?> 