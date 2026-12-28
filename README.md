# realyhd theme

WordPress block child theme for [realyhd.me](https://realyhd.me), built on
[Twenty Twenty-Five](https://wordpress.org/themes/twentytwentyfive/). Slate/stone
neutrals with a single teal accent, Source Serif 4 body, Libre Franklin headings,
JetBrains Mono code and meta lines. Self-hosted variable fonts (no Google Fonts
requests), a `[gh_cards]` shortcode that renders live GitHub repo cards, and
template overrides that tighten Twenty Twenty-Five's page-title spacing.

## Install

Copy this directory into `wp-content/themes/` (or clone it there) and activate
"RealYHD" in the WordPress admin. It requires WordPress 6.7+ and PHP 7.2+.

Each GitHub release also ships `realyhd-<version>.zip`, installable via
Appearance → Themes → Add New → Upload Theme (the zip root folder is the theme
slug, which is what WP's installer expects).

Fonts live in `fonts/` (self-hosted variable woff2, SIL Open Font License from
Google Fonts) and are enqueued by `functions.php`; no external font CDN is
contacted at runtime.

## Structure

- `style.css` — theme header and hand-written CSS (cards, nav, lists, spacing fixes)
- `theme.json` — palette, font families, spacing, block defaults
- `functions.php` — font enqueueing and the `[gh_cards]` shortcode
- `templates/` — overrides of Twenty Twenty-Five templates (tighter title spacing)
- `parts/footer.html` — footer with copyright and navigation
- `fonts/`, `fonts.css` — self-hosted variable fonts

## Development

Gitflow: `master` is the release branch, `develop` is the working branch.
PHP syntax is linted in CI on every push and pull request.

## Releases

Semantic-release, pinned in `package.json`, cuts versions from conventional
commits on `master`. The release step syncs the `Version:` header in
`style.css` via `scripts/sync-version.sh` and commits it back. Tag format is
`v${version}`. The initial release was seeded manually at `v0.1.0`.

## License

MIT. See [LICENSE](LICENSE). Bundled fonts are SIL OFL.
