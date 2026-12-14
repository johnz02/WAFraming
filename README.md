# WA Framing

Use Node 24, npm ci, npm run dev and npm run build. The production page is dist/index.html. Contact details are in App.vue. Replace the phone placeholder before going live.

## GitHub Actions

Pushes to main build the standalone page, check the contact email and save the WAFraming artifact with its SHA-256 checksum for 14 days. No hosting credentials are used. The default build has read-only access.

## Optional SiteGround release

Keep SG_EXPORT unset while staging. Only when ready to publish, set the GitHub Actions repository variable SG_EXPORT to true and run the workflow on main. Confirm the site branch contains index.html and index.sha256. Never enable GitHub Pages for this branch.

In Site Tools for waframing.com.au, check Site > File Manager. Back up any existing public_html/index.html. Under Devs > Cron Jobs use a five-minute interval (*/5 * * * *) and the single command in siteground-cron.txt. Verify the absolute path, curl and sha256sum availability first. The command checks the checksum before replacing index.html and never executes downloaded code. Confirm the homepage and contact link after the first run. DNS and email are managed separately.

To pause new exports, disable SG_EXPORT. To stop the server pulling the last export, disable the SiteGround cron job as well. To roll back, revert the relevant source change on main and run the workflow again.
