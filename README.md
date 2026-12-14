# WA Framing

Vue 3, Tailwind CSS and Vite. Run `npm ci` with Node 24, then `npm run dev`. Run `npm run build` to generate a standalone `dist/index.html`. Edit services and contact details in App.vue. Replace the placeholder phone and email before publishing. The images are illustrative.

## SiteGround

Pushes to main build the page. Publishing is disabled by default.

1. Back up the site and verify the target directory. Deploy only to a dedicated static site. This replaces index.html and leaves other files intact. Check for existing WordPress or index.php routing first.
2. In Site Tools → Devs → SSH Keys Manager, create a dedicated key and find the SSH credentials. Verify the server host key with your hosting provider. SiteGround SSH keys have site-wide access.
3. In GitHub → Settings → Secrets and variables → Actions, add repository secrets SG_HOST (hostname), SG_USER (SSH username), SG_KEY (multiline private key), SG_KNOWN_HOSTS (verified OpenSSH known_hosts line starting with [hostname]:18765), SG_DIR (absolute remote web root). For encrypted keys also set SG_PASSPHRASE. Never commit credentials.
4. Set the repository variable SG_DEPLOY to true only when ready. Run the workflow on main manually or push to main. Check the Actions log and the live page. Set SG_DEPLOY to false to pause future uploads.

[SiteGround SFTP guide](https://www.siteground.com/kb/sftp-command-line) · [GitHub Actions secrets](https://docs.github.com/en/actions/how-tos/write-workflows/choose-what-workflows-do/use-secrets)
