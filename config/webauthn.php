<?php

return [
    /*
    |--------------------------------------------------------------------------
    | WebAuthn Relying Party Configuration
    |--------------------------------------------------------------------------
    */
    'rp_id' => env('WEBAUTHN_RP_ID'),

    'rp_name' => env('WEBAUTHN_RP_NAME', 'IMPACT'),

    'origin' => env('WEBAUTHN_ORIGIN'),

    'challenge_ttl_seconds' => (int) env('WEBAUTHN_CHALLENGE_TTL', 300),

    'timeout_seconds' => (int) env('WEBAUTHN_TIMEOUT', 60),
];
