/**
 * Copy the plugin into bundled/ and zip it.
 *
 * Replaces the gulp bundle/zip tasks. gulp brought in a large dependency tree to do a
 * recursive copy and a zip, and when it was missing the build failed at the last step
 * with a shell error rather than anything explaining itself.
 *
 * Excludes are matched against the path relative to the plugin root, using forward
 * slashes, so the same list works on Windows and on CI.
 */
const fs = require("fs");
const path = require("path");
const AdmZip = require("adm-zip");

const ROOT = __dirname;
const SLUG = "b-testimonial";
const BUNDLE = path.join(ROOT, "bundled", SLUG);
const ZIP_DIR = path.join(ROOT, "zip");

/** Anything matching one of these is not part of the shipped plugin. */
const EXCLUDE = [
  /^node_modules(\/|$)/,
  /^bundled(\/|$)/,
  /^zip(\/|$)/,
  // Dot files and folders.
  /^\./,
  // package.json, package-lock.json, webpack.config.js and the build scripts do ship, next to src/,
  // so the minified dist/ files can be rebuilt from source.
  /^gulpfile\.js$/,
  /^empty\.js$/,
  /^src\/optin(\/|$)/,
  /^dist\/optin\./,
  // Nothing loads these.
  /^src\/common\.scss$/,
  /^src\/block\/(editor|style)\.scss$/,
  /^src\/block\/components\/(index|settings|toolbarButton)\.js$/,
  /^src\/block\/testimonial\/attributes\.js$/,
  /^src\/block\/testimonial\/template\/(check|withComponent|testimonialContentTemplate)\.js$/,
  /^languages\/b-testimonial-en_US/,
  /^admin\/assets\/css\/style\.css$/,
  /^assets\/images\/shield_success\.png$/,
  /^todo\.md$/,
  /^readme\.md$/,
  /\.log$/,
  /^dist\/.*\.LICENSE\.txt$/,
];

function excluded(rel) {
  return EXCLUDE.some((re) => re.test(rel));
}

function copyTree(from, to, base = ROOT) {
  for (const entry of fs.readdirSync(from, { withFileTypes: true })) {
    const source = path.join(from, entry.name);
    const rel = path.relative(base, source).split(path.sep).join("/");

    if (excluded(rel)) continue;

    // readdirSync does not follow symlinks, and node_modules here is one.
    if (entry.isSymbolicLink()) continue;

    const target = path.join(to, entry.name);

    if (entry.isDirectory()) {
      fs.mkdirSync(target, { recursive: true });
      copyTree(source, target, base);
    } else if (entry.isFile()) {
      fs.mkdirSync(path.dirname(target), { recursive: true });
      fs.copyFileSync(source, target);
    }
  }
}

function count(dir) {
  let n = 0;
  for (const entry of fs.readdirSync(dir, { withFileTypes: true })) {
    n += entry.isDirectory() ? count(path.join(dir, entry.name)) : 1;
  }
  return n;
}

fs.rmSync(path.join(ROOT, "bundled"), { recursive: true, force: true });
fs.mkdirSync(BUNDLE, { recursive: true });

copyTree(ROOT, BUNDLE);

const files = count(BUNDLE);
console.log("bundled " + files + " files into bundled/" + SLUG);

// Sanity: the two things that must never be missing from a release.
for (const required of ["init.php", "dist/blocks.js", "readme.txt"]) {
  if (!fs.existsSync(path.join(BUNDLE, required))) {
    console.error("MISSING FROM BUNDLE: " + required);
    process.exit(1);
  }
}

fs.mkdirSync(ZIP_DIR, { recursive: true });

const zip = new AdmZip();
zip.addLocalFolder(BUNDLE, SLUG);

const out = path.join(ZIP_DIR, SLUG + ".zip");
zip.writeZip(out);

console.log("wrote zip/" + SLUG + ".zip (" + (fs.statSync(out).size / 1024).toFixed(0) + "KB)");
