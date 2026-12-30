<?php
// Optional endpoint overrides (used for local testing against a fake gateway). Leave empty in production.
return [
    'jazzcash_url' => env('PAYMENTS_JAZZCASH_URL'),
    'easypaisa_url' => env('PAYMENTS_EASYPAISA_URL'),
];
