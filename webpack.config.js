const path = require('path');

module.exports = {
  mode: 'development',
  devtool: false,
  // исходники лежат в resources
  entry: './resources/js/index.js',
  output: {
    filename: 'bundle.js',
    // результат сборки: public/dist/bundle.js
    path: path.resolve(__dirname, 'public/dist'),
    clean: true,
  },
  watchOptions: { ignored: /node_modules/, aggregateTimeout: 200 },
  module: {
    rules: [
      {
        test: /\.s[ac]ss$/i,
        use: [
          'style-loader',
          'css-loader',
          { loader: 'postcss-loader', options: { postcssOptions: { plugins: ['autoprefixer'] } } },
          'sass-loader',
        ],
      },
      { test: /\.css$/i, use: ['style-loader', 'css-loader'] },
      {
        test: /\.(woff2?|ttf|eot)$/i,
        type: 'asset/resource',
        generator: { filename: 'fonts/[name][ext]' },
      },
    ],
  },
};
