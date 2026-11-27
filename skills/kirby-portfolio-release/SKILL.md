---
name: kirby-portfolio-release
description: Ship an approved Kirby portfolio to fortrabbit from GitHub, create a separate GitHub Pages design approval branch, and draft the client handoff.
---

# Kirby portfolio release

Identify the supplied repository, production environment and intended editor.
Reuse the existing hosting environment and record trial expiry in the owner's timezone.
Check the approved page anonymously and inspect every file destined for a public repository.
Select only used, distributable assets and licenses; keep local accounts, credentials, unused commercial font files and intake documents out of Git.

For a preview-only release, publish the static approval site and draft review instructions.
Defer hosting changes and editor onboarding until production launch is requested.

## Production

Connect the repository at app level, then bind the production environment to the approved release branch.
A current fortrabbit CLI supports `frbit apps update APP --repository OWNER/REPO --confirm APP`.
Keep the deploy file at repository root, install the locked dependencies in the project directory, and distribute only the intended web root.
Explicitly preserve content, accounts, uploads and sessions on replacement deployments.
Supply starter content through a protected release directory and a CLI-only post-deploy step that seeds once without overwriting existing files.
Use Kirby's native user API for a new production editor; store temporary credentials privately and remove bootstrap variables after verifying access.
Check production dependencies independently of build dependencies, especially Chromium for social screenshots.
Follow the deployment to completion and verify the public homepage, missing-page response, fonts, screenshot and authenticated editor permissions.

## Design approvals

Branch the approved source to a dedicated preview branch.
Run the exporter with the actual Pages base URL, including repository subpath, and deploy a clean static artifact through GitHub Actions.
When enabling Actions-based Pages on a fresh repo, add the preview branch to the github-pages environment’s allowed deployment branches.
A successful artifact build can still be rejected at this publishing step.
Allowlist rendered public routes and referenced assets.
Confirm that preview-only changes cannot deploy to production and that publishing a preview cannot overwrite live Panel content.
Verify the published preview and a deep asset link after the Actions run succeeds.
Merge approved design changes into production separately.

## Handoff

Draft a message addressed to the client with the live URL, Panel URL, sign-in identity, private password delivery route, password-change instructions and design approval URL.
Ask them to review real content and contact details on desktop and mobile.
Distinguish completed checks from anything still pending before presenting the message as ready to send.
