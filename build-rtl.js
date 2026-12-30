/**
 * Generate the right-to-left stylesheets.
 *
 * WordPress looks for `<name>-rtl.css` next to each stylesheet that declares RTL
 * support, so Arabic, Hebrew, Farsi and Urdu sites get a mirrored layout with no
 * runtime cost. Run through `npm run build` (or `npm run rtl`) - the -rtl files are
 * generated, never hand-edited.
 */
const fs = require("fs");
const path = require("path");
const rtlcss = require("rtlcss");

const SHEETS = [
  "assets/css/bts-slider.css",
  "assets/css/bts-layout.css",
  "assets/css/bts-form.css",
  "assets/css/style.css",
  "src/assets/css/template.style.css",
  "admin/assets/css/admin.css",
];

let written = 0;

for (const sheet of SHEETS) {
  const source = path.join(__dirname, sheet);

  if (!fs.existsSync(source)) {
    console.warn("skipped (missing):", sheet);
    continue;
  }

  const css = fs.readFileSync(source, "utf8");
  const flipped = rtlcss.process(css, { autoRename: false, clean: true });

  const target = source.replace(/\.css$/, "-rtl.css");
  const header = "/* Generated from " + path.basename(sheet) + " by build-rtl.js. Do not edit. */\n";

  fs.writeFileSync(target, header + flipped);
  written++;
  console.log("wrote", path.relative(__dirname, target));
}

console.log(written + " RTL stylesheet(s) generated");
