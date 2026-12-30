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
      minimizer: [new TerserPlugin()],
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
            { loader: "postcss-loader", options: { postcssOptions: { plugins: [dropGoogleFontImports] } } },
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
              presets: [
                ["@babel/preset-env", { targets: "defaults" }],
                [
                  "@babel/preset-react",
                  {
                    pragma: "wp.element.createElement",
                    pragmaFrag: "wp.element.Fragment",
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
