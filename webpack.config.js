const path = require('path');

module.exports = {
  entry: './frontend/resources/js/app.js',
  output: {
    filename: 'app.min.js',
    path: path.resolve(__dirname, 'frontend/public/js'),
  },
};