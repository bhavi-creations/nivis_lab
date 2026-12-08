<?php
define('EVERSHOP_BASE_URL', getenv('EVERSHOP_BASE_URL') ?: 'https://admin.nivislabs.in/');
// define('EVERSHOP_BASE_URL', getenv('EVERSHOP_BASE_URL') ?: 'http://localhost:3000');
define('EVERSHOP_GRAPHQL_URL', rtrim(EVERSHOP_BASE_URL, '/') . '/api/graphql');
define('EVERSHOP_ASSET_BASE_URL', rtrim(EVERSHOP_BASE_URL, '/'));
define('EVERSHOP_API_BASE_URL', rtrim(EVERSHOP_BASE_URL, '/') . '/api');
const NIVIS_CATALOG_CACHE_TTL = 120;
const NIVIS_CATEGORY_CACHE_VERSION = 'v15';

// A configured standard rate can be shown when EverShop only returns a free rate.
$standardShippingAmount = filter_var(getenv('EVERSHOP_FALLBACK_SHIPPING_METHOD_AMOUNT'), FILTER_VALIDATE_FLOAT);
define('NIVIS_STANDARD_SHIPPING_AMOUNT', $standardShippingAmount > 0 ? $standardShippingAmount : null);

?>
