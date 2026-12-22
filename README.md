# Konstantin Jovikj — Cloudflare Pages resume

This is a static portfolio with a Cloudflare Pages Function for the contact form.

## Included

- `index.html` — static homepage (no PHP runtime required)
- `assets/css/site.css` — responsive styling
- `assets/js/site.js` — mobile navigation and contact form submission
- `functions/api/contact.js` — server-side contact endpoint using Resend
- `wrangler.toml` — Pages project configuration

## Deploy to Cloudflare Pages

1. Replace the contents of your existing GitHub repository with these project files.
2. Keep any personal image files you want to reuse under `assets/img/`. The current design does not depend on the old image files.
3. In Cloudflare, create/connect a **Pages** project to this repository.
4. Build settings:
   - Framework preset: `None`
   - Build command: leave empty
   - Build output directory: `.` (repository root)
   - Root directory: `/`
5. Deploy.

The `functions/` directory must be at the repository root for Pages Functions to be discovered.

## Enable the contact form

The form uses [Resend](https://resend.com/) via its HTTPS API. It does not expose an API key in the browser.

1. Create a Resend account.
2. Add and verify a domain you control in Resend. You need a verified sender domain to send to arbitrary visitors. Resend's onboarding/test sender is restricted and is not suitable for a public contact form.
3. Create a Resend API key.
4. In Cloudflare Dashboard → Workers & Pages → your Pages project → Settings → Variables and Secrets, add these as **encrypted secrets**:
   - `RESEND_API_KEY` = your Resend API key
   - `CONTACT_TO` = `jovichmk@gmail.com`
   - `CONTACT_FROM` = a verified sender, e.g. `Portfolio <contact@your-verified-domain.com>`
5. Add the variables to both Production and Preview if you want the form to work in preview deployments.
6. Redeploy after adding the secrets.

Do not put API keys in this repository, source code, or client-side JavaScript.

## Important security cleanup

The old public PHP backend included a hardcoded mail credential. Treat that credential as compromised:
- Revoke the old Gmail App Password in Google Account → Security → App passwords.
- Do not copy it into Cloudflare or reuse it.
- Remove the old `backend/` and `PHPMailer/` directories from the deployed repository after confirming you no longer need the PHP host.

## Notes

- The public site does not execute PHP. `index.html` is the entry point.
- Contact messages are sent to `CONTACT_TO`; replies go to the visitor's email via `reply_to`.
- The contact endpoint validates the email and message, escapes HTML, limits message length, and uses a honeypot field. For a high-traffic site, add Cloudflare Turnstile and/or rate limiting.
- The project links and descriptions are carried forward from the existing public portfolio. Check that old demo URLs are still live before relying on them.
