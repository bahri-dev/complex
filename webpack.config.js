const path = require('path');
const MiniCssExtractPlugin = require('mini-css-extract-plugin');
const ExtractCssChunks = require('extract-css-chunks-webpack-plugin');
const devMode = process.env.NODE_ENV !== 'production';

module.exports = [
  /* {
    entry: {
      'style.min.css': [
        path.resolve(__dirname, 'frontend/resources/scss/style.scss'),
      ],
    },
    output: {
      filename: '[name]',
      path: path.resolve(__dirname, 'frontend/public/css'),
    },
    mode: 'development',
    plugins: [
      // new MiniCssExtractPlugin(),
      new ExtractCssChunks({
        // Options similar to the same options in webpackOptions.output
        // both options are optional
        filename: devMode ? '[name].css' : '[name].min.css',
        chunkFilename: devMode ? '[id].css' : '[id].min.css',
      }),
    ],
    module: {
      rules: [
        {
          test: /\.(sa|sc|c)ss$/,
          use: [
            'css-loader',
            'style-loader',
            {
              loader: 'postcss-loader',
              options: {
                plugins: () => [require('autoprefixer')],
                loader: "postcss-loader",
              }
            },
            'sass-loader',
            {
              loader: ExtractCssChunks.loader,
              options: {
                hmr: process.env.NODE_ENV === 'development',
              },
            },
          ],
        }
      ],
    },
  }, */
  {
    entry: './frontend/resources/js/app.js',
    output: {
      filename: devMode ? 'app.js' : 'app.min.js',
      path: path.resolve(__dirname, 'frontend/public/js'),
    },
    mode: devMode ? 'development' : 'production',
  },
  {
    entry: './frontend/resources/js/service-worker.js',
    output: {
      filename: devMode ? 'service-worker.js' : 'service-worker.min.js',
      path: path.resolve(__dirname, 'frontend/public/js'),
    },
    mode: devMode ? 'development' : 'production', // "production" | "development" | "none"
    devtool: 'source-map', //  'inline-source-map' | 'source-map'
  },
];