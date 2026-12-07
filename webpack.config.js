const path = require('path');

module.exports = (env, argv) => {
  const devMode = argv.mode !== 'production';
  const mode = devMode ? 'development' : 'production';

  return [
    {
      entry: './frontend/resources/js/app.js',
      output: {
        filename: devMode ? 'app.js' : 'app.min.js',
        path: path.resolve(__dirname, 'frontend/public/js'),
      },
      mode,
    },
    {
      entry: './frontend/resources/js/service-worker.js',
      output: {
        filename: devMode ? 'service-worker.js' : 'service-worker.min.js',
        path: path.resolve(__dirname, 'frontend/public/js'),
      },
      mode,
      devtool: 'source-map', //  'inline-source-map' | 'source-map'
    },
  ];
};
