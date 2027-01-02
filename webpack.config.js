const webpack = require("webpack");
const MiniCssExtractPlugin = require("mini-css-extract-plugin");
const { CleanWebpackPlugin } = require("clean-webpack-plugin");
const TerserPlugin = require("terser-webpack-plugin");

// bpl-tools' admin stylesheet @imports Roboto and Lato from Google Fonts. Both fonts
// ship in assets/fonts (assets/css/admin-fonts.css), so the remote import is dropped
// and the dashboard makes no request to Google.
const dropGoogleFontImports = {
  postcssPlugin: "drop-google-font-imports",
  AtRule: {
    import: (atRule) => {
      if (atRule.params.includes("fonts.googleapis.com")) {
        atRule.remove();
      }
    },
  },
};

// Shared styles for things this plugin does not have: an upgrade button, a plan badge, extra links,
// a video and the other kinds of button.
const dropUnusedStyles = {
  postcssPlugin: "drop-unused-styles",
  Rule: (rule) => {
    if (rule.selectors.every((selector) => /\.(upgrade|isFree|ghostBtn|linkButton|planBadge|videoBtn|bPlDashboardButtons|outline|white)/.test(selector))) {
      rule.remove();
    }
  },
  AtRule: {
    keyframes: (atRule) => {
      if (atRule.params.startsWith("bPlVideoBtn")) {
        atRule.remove();
      }
    },
  },
};

// The texts of bpl-tools have no text domain. They get the one of this plugin, so they
// land in its .pot file and can be translated.
const DOMAIN_POSITION = { __: 1, _x: 2, _n: 3, _nx: 4 };
const addTextDomain = ({ types: t }) => ({
  visitor: {
    CallExpression(path) {
      const { callee, arguments: args } = path.node;

      if (t.isIdentifier(callee) && args.length === DOMAIN_POSITION[callee.name]) {
        args.push(t.stringLiteral("b-testimonial"));
      }
    },
  },
});

module.exports = (env, argv) => {
  function isDev() {
    return argv.mode === "development";
  }
  return {
    entry: {
      blocks: "./src/blocks.js",
      admin: "./src/admin/dashboard.js",
      // woocommerce: "./src/woocommerce/index.js",
    },
    output: {
      filename: "[name].js",
    },
    optimization: {
      minimizer: [new TerserPlugin({ extractComments: false })],
    },
    plugins: [
      new CleanWebpackPlugin(),
      new MiniCssExtractPlugin({
        filename: "[name].css",
        chunkFilename: "[id].css",
      }),
    ],
    // devtool: isDev() ? "cheap-module-source-map" : "source-map",
    module: {
      rules: [
        {
          test: /\.(sa|sc|c)ss$/,
          use: [
            MiniCssExtractPlugin.loader,
            "css-loader",
            { loader: "postcss-loader", options: { postcssOptions: { plugins: [dropGoogleFontImports, dropUnusedStyles] } } },
            "sass-loader",
          ],
        },
        {
          // Shared bpl-tools components import a handful of small images. Inlining them
          // keeps the build output to plain js/css files with no extra request.
          test: /\.(png|jpe?g|gif|webp|svg)$/i,
          type: "asset/inline",
        },
        {
          test: /\.m?js$/,
          exclude: /node_modules/,
          use: {
            loader: "babel-loader",
            options: {
              plugins: [addTextDomain],
              presets: [
                ["@babel/preset-env", { targets: "defaults" }],
                [
                  "@babel/preset-react",
                  {
                    pragma: "wp.element.createElement",
                    pragmaFrag: "wp.element.Fragment",
                    // Lets the build leave out drawings that no screen uses.
                    pure: true,
                    development: isDev(),
                  },
                ],
              ],
            },
          },
        },
        // {
        //   test: /\.(png|jpe?g|gif)$/i,
        //   use: [
        //     {
        //       loader: "file-loader",
        //       options: {
        //         name: "[path][name].[ext]",
        //       },
        //     },
        //   ],
        // },
        // {
        //   test: /\.json$/,
        //   loader: "json-loader",
        // },
      ],
    },
    externals: {
      // WordPress already ships React and these packages — never bundle a second copy.
      react: "React",
      "react-dom": "ReactDOM",
      "@wordpress/api-fetch": ["wp", "apiFetch"],
      "@wordpress/blocks": ["wp", "blocks"],
      "@wordpress/element": ["wp", "element"],
      "@wordpress/data": ["wp", "data"],
      "@wordpress/i18n": ["wp", "i18n"],
      "@wordpress/block-editor": ["wp", "blockEditor"],
      "@wordpress/components": ["wp", "components"],
      "@wordpress/blob": ["wp", "blob"],
      "@wordpress/html-entities": ["wp", "htmlEntities"],
      "@wordpress/compose": ["wp", "compose"],
      "@wordpress/rich-text": ["wp", "richText"],
      "@wordpress/core-data": ["wp", "coreData"],
    }, // Externals
  };
};
