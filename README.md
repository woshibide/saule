# Saulė's portfolio

Run `./start` from the project root.
It installs locked Composer dependencies when needed and starts Kirby at <http://127.0.0.1:8087>.
Use PHP 8.2 through 8.5 and Composer.
On Homebrew the launcher selects PHP 8.5 when available.

Open <http://127.0.0.1:8087/panel> and use the local editor credentials from the project brief.
Select Home to edit the introduction, email address, and footer links.
The email address appears as plain text above the links.
Under Links, add a row with link text and a website URL, or drag existing rows into the desired order.
Save and publish changes to update the homepage.
The local editor account is stored outside version control.

## Social previews

Kirby Paparazzi renders the published homepage template as a 1200 × 630 PNG at `/home.png`.
Sharing the homepage gives social crawlers that image through its Open Graph metadata.
Kirby caches the screenshot and clears it when the homepage is updated.
Social networks can keep their own cached copies until they fetch the page again.

The renderer requires Node.js 22.12 or newer, Puppeteer and Chromium or Chrome on the PHP host.
The local launcher installs Node dependencies and detects the standard macOS Chromium application.
For deployment, run `npm ci` at the project root and `npx puppeteer browsers install chrome` with a browser cache accessible to the PHP service.
Alternatively, set `PUPPETEER_EXECUTABLE_PATH` to an installed Chromium executable.
Clear the Paparazzi cache on deployment when changing the homepage template.

## Releases and design approvals

The public release is a static design approval preview.
The existing fortrabbit app is linked to [woshibide/saule](https://github.com/woshibide/saule), with production deployment deferred.
The following production settings are prepared for a later approved launch.
The deploy file installs Composer dependencies in `www/` and distributes that directory.
The post-deploy step seeds content once and preserves subsequent Panel edits and accounts.
Supply `PORTFOLIO_EDITOR_EMAIL` and `PORTFOLIO_EDITOR_PASSWORD` through hosting variables for first provisioning only.
Remove them after successful login.
After handoff, use the live Panel for editorial changes and fortrabbit backups for recovery.

Push proposed designs to `design-preview` for the [static approval site](https://woshibide.github.io/saule/).
GitHub Pages uses the Actions publishing source with the `design-preview` branch allowed on the `github-pages` environment.
Check Actions for a successful run at the preview commit before sharing.
If a push does not schedule a run, use **Actions → Design approval preview → Run workflow**, select `design-preview`, or run `gh workflow run pages.yml --ref design-preview`.
Only the preview branch deploys that site; merge approved designs into `main` when ready for a production release.
Preview content comes from the repository.
The exporter supports this portfolio's homepage, 404, screenshot, font files and license notices.
Add explicit export handling if introducing new routes or uploaded media.

To build locally, install the locked Composer and Node dependencies, set `SITE_URL`, run `php scripts/export.php`, then run `node scripts/snapshot.mjs www/dist/index.html www/dist/home.png`.
On fortrabbit the release contains a pre-rendered social image because the PHP runtime lacks Chromium.
Before a production design release, regenerate `release-assets/home.png` from the approved homepage.
Local Kirby and the Pages build retain their own screenshot generation.

The reusable [release skill](skills/kirby-portfolio-release/SKILL.md) includes the client handoff checklist.
