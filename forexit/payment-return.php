<?php
/**
 * Forexit – Payment Success / Cancel pages (redirect targets)
 * These are just clean redirect wrappers.
 * Actual processing happens in /api/stripe_success.php
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
session_boot();
// Redirect to billing with status
$status = filter_input(INPUT_GET, 'status', FILTER_SANITIZE_SPECIAL_CHARS) ?? 'success';
redirect('/billing.php?payment=' . $status);
