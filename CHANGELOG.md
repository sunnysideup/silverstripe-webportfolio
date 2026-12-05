# Changelog

## [Unreleased] — from c68f61a to ea0d8f4 (2026-12-05)

### Changed
- Updated the module's code for Silverstripe 5 conventions. Form fields and the "what we did" descriptor are now created with the framework's `::create()` factory instead of `new`, so they can be overridden through Silverstripe's dependency injection.
- The write hooks on portfolio items and "what we did" descriptors (`onBeforeWrite` and `onAfterWrite`) and the portfolio page controller's `init()` now use `protected` visibility, as Silverstripe 5 expects.
- Added strict type declarations to the admin, agent model and portfolio page classes.
- Reformatted `composer.json` to 2-space indentation (no functional change).

### Dependencies
- `sunnysideup/prettyphoto`: `dev-master` -> `5.x-dev`, which tracks the Silverstripe 5-compatible branch.

### ⚠️ Review carefully
- Changing `init()`, `onBeforeWrite()` and `onAfterWrite()` from public to protected is an API change. Any project code or subclass that calls them externally, or overrides them as public, will break.
- `composer.json` still allows `silverstripe/framework` `^4.0 || ^5.0`, even though the code now targets 5 (protected hooks are incompatible with 4). Consider restricting it to `^5`.
- The prettyphoto dependency now tracks a development branch (`5.x-dev`), so builds may not be reproducible.
- The page controller still references `THIRDPARTY_DIR` and a `jquery.js` path. These are legacy and may not exist in Silverstripe 5, so check that the front-end loads.

To save time and speed up development, we do not maintain a change log.

Please see commit log on github for changes or contact Sunny Side Up for more information.
