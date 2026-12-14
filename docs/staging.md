# The staging site

The [staging site](../GLOSSARY.md) is a private copy of the live site, where the full new look is previewed and the Board reviews it ([ADR-0002](adr/0002-custom-block-theme-with-bridge-until-cutover.md)). It must never act on the live site's behalf: no email to members, no form or payment actions, no Mailchimp syncs, no search indexing.

## Where it is

- **Cloudways app:** Staging-MHBA, on Toronto Server 1, flagged as staging and linked to the MHBA app.
- **Address:** <https://wordpress-349906-6837197.cloudwaysapps.com>, its default Cloudways address. It has no domain of its own.
- **Viewing password:** Cloudways' app password (HTTP basic auth) is in front of the whole site. The Board shares one viewing password, changed after each Board review cycle. Change it in Cloudways under the staging app's Staging Management.
- **WordPress logins:** Q and whoever builds pages log in to WordPress admin on staging. A refresh copies the live site's users, so every live login works on staging too. That is accepted: nobody reaches staging without the viewing password.
- **Member data:** a full copy of the live site, member data included. Treat it as you would the live site.

## When to refresh

Do a [staging refresh](../GLOSSARY.md) whenever the full new look needs previewing, such as before a Board review, so staging shows the latest drafts from the live site. Replacement pages are built as drafts on the live site (ADR-0002), so a refresh loses nothing that matters: anything changed on staging is thrown away at the next one.

## How to refresh

1. In Cloudways, open the **Staging-MHBA** app and go to **Staging Management**.
2. Choose **Pull**: it copies the live app over staging. Never choose **Push**: it copies staging over the live site.
3. Tick both **Web application files** and **Database**, and let Cloudways take a backup of staging first.
4. Wait for the operation to finish, then do every step in [After each refresh](#after-each-refresh) before anyone else opens staging.

## After each refresh

A refresh brings back the live site's settings, so everything that keeps staging from acting on the live site's behalf has to be put back. Do these in order, before anyone logs in to staging. The commands run over SSH as the staging app's SSH user, from `public_html`; see [SSH access](#ssh-access).

1. **Check the viewing password is on.** Opening the staging address in a private window must ask for it.
2. **Turn mail catching back on, and stop scheduled jobs.** Do this first: a refresh removes the [mail catcher](../wp-content/mu-plugins/README.md) and resets the environment type, so until both are back, staging sends email as the live site does. The live site's scheduled jobs include s2member's end-of-term reminder emails to members, so staging runs none. From the repo root, copy the mail catcher back:

   ```bash
   tar -cz wp-content/mu-plugins/mhba-staging-mail.php | ssh <ssh user>@<server IP> 'cd public_html && tar -xz'
   ```

   Then, on staging:

   ```bash
   wp config set WP_ENVIRONMENT_TYPE staging --skip-plugins --skip-themes
   wp config set DISABLE_WP_CRON true --raw --skip-plugins --skip-themes
   ```

3. **Copy the theme and the bridge plugin onto staging,** as in [Getting the theme and plugin onto staging](#getting-the-theme-and-plugin-onto-staging).
4. **Tell search engines not to index it.**

   ```bash
   wp option update blog_public 0 --skip-plugins --skip-themes
   ```

5. **Take away s2member's PayPal API credentials, and put PayPal in sandbox mode,** so nothing on staging can reach PayPal as the association. s2member Pro stays on, so member pages look as they do on the live site.

   ```bash
   wp eval '
     $options = get_option( "ws_plugin__s2member_options" );
     $options["paypal_api_username"]   = "";
     $options["paypal_api_password"]   = "";
     $options["paypal_api_signature"]  = "";
     $options["paypal_identity_token"] = "";
     $options["paypal_sandbox"]        = "1";
     update_option( "ws_plugin__s2member_options", $options );
   ' --skip-themes
   ```

6. **Switch off the plugins that reach live services, and switch on the bridge plugin.** ManageWP's worker would report staging to ManageWP as the live site; Google Site Kit would count staging visits in the live site's analytics.

   ```bash
   wp plugin deactivate worker google-site-kit --skip-themes
   wp plugin activate mhba-bridge --skip-themes
   ```

7. **Check the forms still send nowhere outside the site.** In December 2026, Ninja Forms' actions were only `email`, `save` and `successmessage` (plus two empty rows with type `NULL`, which do nothing), and Forminator had no add-on switched on (it keeps them in the `forminator_activated_addons` option, and turns none on by itself), so no form sent to Mailchimp, a webhook or any other outside service. The first command must still print only those types. The second must print `[]` or say the option doesn't exist. If either shows something new, switch that action or add-on off on staging.

   ```bash
   wp db query "SELECT type, COUNT(*) FROM $(wp db prefix --skip-plugins --skip-themes)nf3_actions GROUP BY type" --skip-plugins --skip-themes
   wp option get forminator_activated_addons --format=json --skip-plugins --skip-themes
   ```

8. **Check the theme and the mail catcher.** The mhba theme is installed but not switched on, and an email is caught, not sent:

   ```bash
   wp theme list --fields=name,status
   wp eval 'var_dump( wp_mail( "staging-check@example.com", "Staging mail check", "test" ) );'
   ```

   The second command must print a `mhba-staging-mail: caught, not sent` line and `bool(true)`.

## Reading caught email

Every email staging would have sent leaves one `mhba-staging-mail: caught, not sent` line, with its recipient and subject, in the staging app's web server error log, `logs/backend_wordpress-349906-6837197.cloudwaysapps.com.error.log` (from `public_html`, `../logs/`). Emails caught while running WP-CLI print to the terminal instead.

## Getting the theme and plugin onto staging

Until the deploy route is decided (see [Deploy](agents/workflow.md#deploy)), copy them by hand from a checkout of `main`. From the repo root, this replaces each folder whole, so files deleted in the repo don't linger:

```bash
tar -cz wp-content/themes/mhba wp-content/plugins/mhba-bridge wp-content/mu-plugins/mhba-staging-mail.php \
  | ssh <ssh user>@<server IP> 'cd public_html && rm -rf wp-content/themes/mhba wp-content/plugins/mhba-bridge && tar -xz'
```

A refresh replaces staging's files with the live site's, so copy them again after every refresh, until they are on the live site too.

## SSH access

The server IP is on the Cloudways server's page. In Cloudways, the staging app needs both:

- **Application Settings → SSH Access** set to enabled. A refresh may turn it off again.
- **Access Details → Application Credentials:** an SSH user with your public key.

Make the SSH user and switch SSH Access on in the Cloudways dashboard. Through the Cloudways API both report success, but the user doesn't show in the dashboard and the shell stays refused.
