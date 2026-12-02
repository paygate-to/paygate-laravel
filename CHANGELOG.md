# Changelog

## 2.0.0 - 2026-12-02

- Breaking: `PAYGATE_API_DOMAIN` is required (your free dedicated API endpoint or your own API domain) and `PAYGATE_CHECKOUT_DOMAIN` must be your own domain. The shared api.paygate.to and checkout.paygate.to no longer accept requests. Requires paygate-php 2.0, which enforces this; the config comments no longer mention them as defaults.
- Hosted payment links (`PayGate::card()->paymentUrl()`, `PayGate::crypto()->hostedPaymentUrl()`) pass your checkout domain to the hosted page (paygate-php 2.0), so they also work when your checkout domain is a reverse proxy on your own server.

## 1.1.0 - 2026-11-14

- Native XRP on the XRP Ledger: set `PAYGATE_XRP_WALLET` (`r…`, `r…?dt=TAG` with a destination tag, or an X-address) and the hosted multi-coin page offers XRP. Requires paygate-php 1.2 or later. If you published `config/paygate.php`, add `'xrp' => env('PAYGATE_XRP_WALLET'),` to its `wallets`.
- `$data->getPayoutFor()` matches an XRP payout when your wallet is an X-address (paygate-php 1.2).

## 1.0.2 - 2026-11-10

- Laravel 13 support: `composer require paygate-to/paygate-laravel` failed on Laravel 13.
- The `paygate.callback` middleware accepts callbacks registered with a trailing slash (`.../callback/?order=1`) or on the bare host (`https://shop.example8585859.com?order=1`): they failed with `signature_mismatch`.
- README: the callback controller example imports the `PayGate` facade.

## 1.0.1 - 2026-11-06

- Requires paygate-php 1.1 or later, so `PayGate::card()->providers()` works: with paygate-php 1.0.0 it failed with "HTTP 301". Each provider now also has `getFees()`.
- README: the provider example uses `stripe`.

## 1.0.0 - 2026-10-14

- First release: `PayGate` facade and injectable `PayGate\Client`, configured from `.env`.
- `paygate.callback` middleware: checks PayGate.to's RSA signature against `APP_URL` and, optionally, the order token.
- `paygate_callback_url()` helper for callback URLs with an order token.
- `public_keys` setting to add a new PayGate.to signing key before updating.
