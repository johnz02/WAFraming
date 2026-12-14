# WA Framing

Use Node 24, npm ci, npm run dev and npm run build. Edit contact details in App.vue. Replace the phone placeholder before launch.

## Build and deployment

Pushes to main and manual workflow runs build and check dist/index.html. GitHub keeps the WAFraming artifact and its SHA-256 checksum for 14 days. Manual runs only build. No cron job, polling, GitHub Pages or separate site branch is required.

Deployment is OFF unless the repository variable WA_SITEGROUND_LIVE is exactly true. Leave it unset during development. The old SG_EXPORT and SG_DEPLOY flags have no effect.

## When authorised to launch

1. Confirm waframing.com.au in SiteGround Site Tools. Back up the existing homepage, check the site root and confirm it serves index.html.
2. Under Devs > SSH Keys Manager create a dedicated deployment key. SiteGround keys allow access to the whole site. Protect main and restrict repository write access.
3. In GitHub Settings > Secrets and variables > Actions, add repository secrets SG_HOST (SSH hostname), SG_USER (SSH username), SG_KEY (full private key), SG_PASSPHRASE (if encrypted), SG_DIR (verified absolute path ending in /waframing.com.au/public_html without trailing slash) and SG_KNOWN_HOSTS (verified OpenSSH server host key line for [hostname]:18765). Verify the host key independently with SiteGround. Keep secrets out of the repository.
4. Set the repository variable WA_SITEGROUND_LIVE to true only at launch. Push a new commit to main. The deploy job checks the artifact and main revision, uploads the MP4 and PHP endpoint via SFTP, then replaces index.html last. Check Actions and verify the live page.
5. To pause future deployments, set WA_SITEGROUND_LIVE to false. To roll back after launch, revert the change on main and push with deployment enabled.

[SiteGround SFTP](https://www.siteground.com/kb/sftp-command-line)
