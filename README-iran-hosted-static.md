# Iran-hosted static PHP deployment

This separate branch is prepared for a domestic shared host with PHP and cPanel. The Cloudflare version in main is not changed.

## Architecture

- Files are served from the public directory.
- api/latest.php fetches NerkhAra's public market feed server-side and caches it for 45 seconds.
- api/history.php?asset=usd fetches historical data server-side and caches it for six hours.
- If NerkhAra is temporarily unavailable, the last cached response is used for a limited period and marked stale.
- The user's browser requests the same-origin API, not the external market source.

## cPanel deployment

1. Upload the contents of the public directory (not the directory itself) into public_html.
2. Confirm index.html is in the public_html root and api/, assets/, and stock-data.json are beside it.
3. Enable HTTPS/AutoSSL in cPanel.
4. Test /api/latest.php, /api/history.php?asset=usd, and /mobile.html.
5. The api/cache/ directory is created by PHP after the first request.

## Requirements and limitations

- PHP 7.4+; cURL is preferred, with a file_get_contents fallback included.
- PHP must be allowed to write to api/cache/.
- The free hosting offer described by the provider has no automatic backups, so keep the GitHub repository as the source of truth and make occasional manual cPanel backups.
- This plan runs PHP, not Node.js, so this version intentionally avoids Node.js.
- The existing Cloudflare deployment is not automatically modified or removed.
