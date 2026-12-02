<?php

return [

    /*
    | Required. Your free dedicated API endpoint (api-yourshop-1a2b3c4d5e6f7a8b9c0d1e2f.paygate.to) or your
    | own API domain. The shared api.paygate.to no longer accepts requests.
    */
    'api_domain' => env('PAYGATE_API_DOMAIN'),

    /*
    | Your own white-label checkout domain, required for hosted payment pages (checkout.yourdomain.com).
    | PayGate addresses such as checkout.paygate.to are not accepted.
    */
    'checkout_domain' => env('PAYGATE_CHECKOUT_DOMAIN'),

    /*
    | Payout wallets. Card payments are paid out in USDC on Polygon (an 0x address).
    | For crypto, one wallet per network you accept (keys as in PayGate\Crypto\CryptoApi::HOSTED_NETWORKS).
    */
    'wallets' => [
        'usdc_polygon' => env('PAYGATE_USDC_WALLET'),
        'evm' => env('PAYGATE_EVM_WALLET'),
        'btc' => env('PAYGATE_BTC_WALLET'),
        'ltc' => env('PAYGATE_LTC_WALLET'),
        'solana' => env('PAYGATE_SOLANA_WALLET'),
        'trc20' => env('PAYGATE_TRC20_WALLET'),
        'bitcoincash' => env('PAYGATE_BCH_WALLET'),
        'doge' => env('PAYGATE_DOGE_WALLET'),
        'xmr' => env('PAYGATE_XMR_WALLET'),
        'zec' => env('PAYGATE_ZEC_WALLET'),
        'ton' => env('PAYGATE_TON_WALLET'),
        'xrp' => env('PAYGATE_XRP_WALLET'), // XRP Ledger: r..., r...?dt=TAG or an X-address
    ],

    /*
    | Secret for the order token in callback URLs (see PayGate\Callback\CallbackToken).
    | Empty = derived from APP_KEY, so it works out of the box.
    */
    'callback_secret' => env('PAYGATE_CALLBACK_SECRET'),

    /*
    | Extra PayGate.to public keys for callback signatures, as key id => PEM text or path to a .pem
    | file. The current key (v1) is bundled; add a new key here when PayGate.to publishes one,
    | before updating the package.
    */
    'public_keys' => [],

    'timeout' => env('PAYGATE_TIMEOUT', 30),

    'retries' => env('PAYGATE_RETRIES', 1),
];
