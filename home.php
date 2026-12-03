<?php
/**
 * Smart Home Router:
 * - /home.php?tenant=<slug> -> Dedicated Tenant Storefront (site.php)
 * - /home.php               -> GeoParc SaaS Platform Home Page (saas_home.php)
 */
if (!empty($_GET['tenant'])) {
    require __DIR__ . '/site.php';
    exit;
}
require __DIR__ . '/saas_home.php';
