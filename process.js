/**
 * Pre-build clean-up.
 *
 * `languages/` is deliberately NOT deleted here. The i18n step that used to refill it
 * needs WP-CLI, and on a machine without WP-CLI the build carried on regardless - so a
 * clean build shipped a plugin with no translations at all. `wp i18n make-pot`
 * overwrites what it finds, so there is nothing to gain by emptying the folder first.
 */
const rimraf = require("rimraf");

function deleteFolders() {
  rimraf("bundled", () => {});
  rimraf("dist", () => {});
}

module.exports.deleteFiles = deleteFolders;
