<?php
/**
 * GeoParc Production Core Bootstrap
 * Loaded once after DB connection initialization.
 */
if (!defined('GP_CORE_BOOTSTRAPPED')) {
    define('GP_CORE_BOOTSTRAPPED', true);

    require_once __DIR__ . '/observability.php';
    require_once __DIR__ . '/rate_limiter.php';
    require_once __DIR__ . '/cache.php';
    require_once __DIR__ . '/locking_idempotency.php';
    require_once __DIR__ . '/http_resilience.php';
    require_once __DIR__ . '/queue_events.php';
    require_once __DIR__ . '/crypto_auth.php';
    require_once __DIR__ . '/feature_flags.php';

    gp_trace_init();
    gp_apply_security_headers();
    gp_waf_inspect();
    gp_register_metrics_shutdown();
}
