# Changelog

All notable changes to this plugin are documented here. The format follows
[Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and the project uses
[semantic versioning](https://semver.org/).

## [Unreleased]

### Added

- Policy text: a site can replace the wording of any of the cookie policy's
  sections 1 to 7 under Settings → Cookie Consent, starting from the default
  text. Sections left empty keep the default and follow plugin updates.
  `{privacy_url}` and `{legal_name}` fill in the policy fields. The text is
  stored as `policy_text` in the plugin option.

### Changed

- The default policy text for sections 1 to 7 moved from `templates/policy.php`
  to `S3CC_Settings::POLICY_SECTIONS`. The policy renders as before.

## [0.3.2]

### Added

- Load on for each script: all pages, only listed pages, or all pages except
  listed ones. Paths accept full URLs and `*` wildcards.

### Changed

- README: WP Engine sites update through Smart Plugin Manager's weekly run,
  with no auto-updates link to click.
- The plugin's inline scripts carry `nitro-exclude`, so NitroPack leaves them
  alone without Excluded Resources rules.
- Banner title, text, links and buttons use more specific selectors, so theme
  styles no longer override them. Links in the banner text are black and
  underlined.

## [0.3.1]

### Changed

- README: turn on auto-updates during install, and how updates behave with
  auto-updates on or off. No code changes; this release also checks that
  updates reach installed sites.

## [0.3.0]

### Added

- Self-updating from GitHub Releases. New versions appear on the Plugins
  screen like any other plugin update.

### Changed

- Moved into its own public repository, `tresio/wp-cookie-consent`.

## [0.2.0]

### Changed

- Google gets an Essential checkbox like WhatConverts, with Consent Mode as its
  own checkbox. Built-in tags are listed IDs first.

## [0.1.0]

- Initial release: banner, preferences panel, Google modes, WhatConverts, Meta
  Pixel, gated and essential scripts, and the auto-created cookie policy page.
