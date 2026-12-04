# Upgrading WebPortfolio to Silverstripe CMS 6

## 1. Requirements (composer.json)

⚠️ **BREAKING CHANGE:** The module now requires Silverstripe 6 only. Support for 4.x and 5.x is dropped.

| Package | Before | After |
|---|---|---|
| `silverstripe/framework` | `^4.0 \|\| ^5.0` | `^6.0` |
| `silverstripe/cms` | not required | `^6.0` |
| `silverstripe/admin` | not required | `^3.0` |
| `silverstripe/assets` | not required | `^3.0` |
| `sunnysideup/prettyphoto` | `5.x-dev` (required) | removed from `require`, now only listed in `suggest` |

- `"extra": []` is now `"extra": {}` (valid JSON object).

⚠️ **BREAKING CHANGE:** `sunnysideup/prettyphoto` is no longer installed automatically. It is not SS6 compatible yet. The controller still calls `PrettyPhoto::include_code()` when the class exists. Otherwise it raises an `E_USER_NOTICE`. Install a compatible version yourself with `composer require sunnysideup/prettyphoto:dev-main` once it is fixed.

**🚨 CRITICAL REVIEW REQUIRED: Without PrettyPhoto, lightbox behaviour on the portfolio page is lost and a notice is raised on every request. Fix PrettyPhoto or remove the dependency from `WebPortfolioPageController::init()`.**

**🚨 CRITICAL REVIEW REQUIRED: The `silverstripe/admin ^3.0` and `silverstripe/assets ^3.0` constraints have not been verified against the installed SS6 packages. Run `composer update` and confirm they resolve.**

## 2. Renamed classes

⚠️ **BREAKING CHANGE:** `TestMe` (the ModelAdmin in `src/Admin/WebPortfolioAdmin.php`) is renamed to `WebPortfolioAdmin` so the class name matches the file name (PSR-4).

- Update any references to `TestMe`, such as config, extensions and permission codes.
- The admin URL segment may change if it was derived from the class name. Check that `/admin/webportfolio` still works. The page CMS field links to this URL.

## 3. Database and config

⚠️ **BREAKING CHANGE:** `SilverStripe\ORM\DatabaseAdmin` has been replaced by `SilverStripe\Dev\DbBuild`. In `_config/legacy.yml`, the `classname_value_remapping` config now targets `SilverStripe\Dev\DbBuild`.

- Apply the same change to any project config that sets `DatabaseAdmin.classname_value_remapping`.
- Run `dev/build?flush=1` after upgrading.

## 4. Removed APIs

⚠️ **BREAKING CHANGE:** Remove all calls to `Convert::raw2sql()`. It was removed in SS6 and ORM `filter()` calls are parameterised.

- `WebPortfolioPageController::show()` now uses `$this->request->param('ID')` directly.
- `WebPortfolioItem::onBeforeWrite()` now uses `$_REQUEST['AddWhatWeDid']` directly.

⚠️ **BREAKING CHANGE:** Remove uses of the `THIRDPARTY_DIR` constant. The controller no longer loads `jquery/jquery.js` from it.

**🚨 CRITICAL REVIEW REQUIRED: jQuery is no longer included by this module, but `javascript/webportfolio.js` may still depend on it. Load jQuery from your theme or project, or rewrite the script, and test the front end.**

## 5. Requirements (JS and CSS) paths

⚠️ **BREAKING CHANGE:** Use module-resource syntax instead of legacy folder-relative paths.

```php
// Before
Requirements::javascript('webportfolio/javascript/webportfolio.js');
// After
Requirements::javascript('sunnysideup/webportfolio: javascript/webportfolio.js');
```

**🚨 CRITICAL REVIEW REQUIRED: The new path has a space after the colon. The standard format is `vendor/module:path`. Confirm the file loads, and remove the space if it does not.**

**🚨 CRITICAL REVIEW REQUIRED: `Requirements::themedCSS(WebPortfolioPage::class, 'webportfolio')` is unchanged and unverified in SS6. Check that the CSS is still served.**

## 6. WebPortfolioPage (CMS)

⚠️ **BREAKING CHANGE:** `private static $icon` is renamed to `private static $cms_icon`. Apply the same rename in your own page types.

**🚨 CRITICAL REVIEW REQUIRED: `$cms_icon` still points to `webportfolio/images/treeicons/WebPortfolioPage`. This is a legacy path and no `images` folder exists in the module. The icon will not show until you add an image and use a module-resource path.**

- Added `scaffold_cms_fields_settings` with `ignoreRelations => ['WebPortfolioItems']`. The `has_many` relation is no longer auto-scaffolded into the CMS.
- The `HighlightsOnly` checkbox is no longer created manually. The scaffolded field is moved into the `Root.Portfolio` tab and retitled "Highlights Only". If you override `getCMSFields()` in a subclass, expect the field to already exist.

**🚨 CRITICAL REVIEW REQUIRED: `WebPortfolioPage::getCMSFields()` links to `$this->Link('json/?flush=json')`, and templates reference `$PageComments` and `$JSONLink`. These features do not exist in this module. Remove the link and template variables or implement them.**

## 7. Bug fix

- `WebPortfolioPageController::show()` no longer dereferences a null `$obj` when no matching `WebPortfolioWhatWeDidDescriptor` is found. The title is only extended when the object exists.

## 8. Other

- `.editorconfig`: 2-space indent for `yml`, `js`, `json`, `css` and `scss` files. Added `.agents/` to `.gitignore`.
- `docs/en/FINAL_REVIEW.md` lists the follow-up items. They are repeated above.
