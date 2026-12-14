# Must-use plugins

## Staging mail catcher

`mhba-staging-mail.php` keeps the [staging site](../../GLOSSARY.md) from emailing anyone. When WordPress's environment type is `staging`, it stops every email sent through `wp_mail` and writes one `mhba-staging-mail: caught, not sent` line, with the recipient and subject, to the PHP error log. Anywhere else it does nothing, so it is safe on the live site.

It catches only email sent through `wp_mail`, which is how WordPress and the site's forms send it. A plugin that sends through its own API or PHP's `mail()` is not caught, so such plugins are switched off on staging instead.

How it gets onto staging, how the environment type is set, and where to read the log are in [`docs/staging.md`](../../docs/staging.md). `bin/check-theme` checks both cases.
