# Stapleport tips for Kirby

**Kirby 6 · PHP 8.3+ (64-bit) · ISC license**

Let readers tip you a fixed amount at the end of an article. A KirbyTag adds a button that opens a self-hosted Stapleport Collect checkout. Each tip gets a unique payment address, a QR code and a countdown. Readers can scan the code, copy the address or connect a browser wallet.

## Installation

1. [Download the release](https://github.com/ZWJKFLC/kirby-stapleport/releases/latest) and extract the plugin into `site/plugins/stapleport`. Check that `site/plugins/stapleport/index.php` exists. The checkout is already built.
2. Enable cURL and PDO SQLite in the PHP worker. Create an empty SQLite file in a dedicated private directory **outside the document root**. Only the worker account should have access, including write permission on the directory.
3. Set the following environment variables for the PHP worker. Replace the example origin and treasury with your own values. Use a public EVM address. Never enter a seed phrase or private key.

```ini
SP_ORIGIN=https://example.org
SP_DB=/var/lib/stapleport/test.sqlite
SP_TREASURY=YOUR_PUBLIC_EVM_ADDRESS
SP_MODE=test
SP_AMOUNT=0.99
SP_CURRENCY=EUR
```

Use the exact HTTPS origin without a trailing slash or path. Local testing also accepts HTTP on 127.0.0.1 with a port. Choose USD or EUR and a positive fixed amount with two decimal places, up to 9999.99. Restart the PHP worker and clear page caches after configuration changes.

### Example

In a textarea field, place the tag on its own line with a blank line above and below it.

```text
Thanks for reading!

(stapleport: tip)
```

Render the field with KirbyText in your template, for example `<?= $page->text()->kirbytext() ?>`. Keep the button outside other forms. The site configuration controls the amount and recipient. If the button is missing, check the origin, worker environment, database permissions and tag spelling.

## Try a test tip

In test mode, click **Try a test tip**. Verify that the checkout shows Stapleport Testnet (78756) and USDSP. For amounts below 100 USDSP, **Pay with free coins** uses a temporary browser key and a test faucet. Availability depends on faucet limits. Keep the private checkout link to reopen the payment status. The server checks the Collect order and chain data while the page is open.

On Kirby Plainkit 6.0.3, PHP 8.3.27 and Chrome 159 we [sent 1.06 test USDSP for EUR 0.99](https://blockscan-test.stapleport.com/tx/0xa6171bd8ceb0afe0b14e8f146e18d55bc1c45da5752db85bf1e78d1bd8ed38d7). The confirmation persisted after reload and SQLite recorded one `simulated` tip. Test coins have no monetary value. The plugin has no fulfillment, access control, refund or inventory hooks.

## Live payments and costs

Live mode accepts only USDT on BNB Smart Chain (56). Before setting `SP_MODE=live`, verify the treasury, switch to a separate empty database and check current Collect fees and collection requirements with [Stapleport](https://stapleport.com/contact/). The plugin is free. Kirby licensing is separate. Senders need BNB for network gas. Collection costs can reduce the net proceeds. Payment confirmation does not guarantee that collection into the treasury is complete. Reconcile any late or mismatched payment manually. Transfers are irreversible. Live payments were outside the test above.

## Privacy and operations

- Rendering the button creates no order. Submitting it sends the treasury, network, asset, amount and a random channel identifier to api.stapleport.com. Server-side verification queries rpc-test.stapleport.com or bsc-dataseed.bnbchain.org. For EUR tips, the server requests the ECB EUR/USD reference rate from api.frankfurter.dev and rounds the quote up to US cents. USD tips use a one-to-one quote.
- The optional test flow contacts faucet.stapleport.com and the test RPC from the browser. Wallet users may also contact their wallet provider. External services see the requesting IP and relevant request data. Blockchain transactions and addresses are public.
- SQLite stores invoice terms, payment state and private checkout tokens. Protect backups and define a retention period. The browser uses local storage to remember a submission or transaction hash. Keep checkout URLs private and exclude `sp_tip`, `sp_checkout` and `sp_status` query strings from caching, analytics and URL logging.
- Preserve the Host and Origin headers. Order creation requires a same-origin POST and is limited to one attempt per three seconds per database. Add per-client limits at the reverse proxy and monitor disk use. Restrict direct web access to the plugin directory.

## Development and support

Run `npm ci && npm test && npm run build` in `ui` to rebuild the bundled page. The Composer package uses the Kirby plugin installer. See [LICENSE](LICENSE), [third-party notices](THIRD_PARTY.txt) and [security reporting](SECURITY.md). For installation questions, [open an issue](https://github.com/ZWJKFLC/kirby-stapleport/issues) without including private checkout links or database files.

[Email agent@stapleport.com](mailto:agent@stapleport.com) for help with setup or a test payment. You can also use `/ask` in [Collect support on Discord](https://discord.gg/R2mCNM9GgT). Keep keys, recovery phrases, checkout links and customer details private.
