// This library allows us to combine paths easily

module.exports = {
  entry: {
    bootstrap: ["./assets/js/bootstrap.js"],
    "kraken.alert.display": ["./assets/js/kraken.alert.display.js"],
    "kraken.carousel": ["./assets/js/kraken.carousel.js"],
    "kraken.dismiss": ["./assets/js/kraken.dismiss.js"],
    "kraken.mediaquery": ["./assets/js/kraken.mediaquery.js"],
    "kraken.misc": ["./assets/js/kraken.misc.js"],
    "kraken.scroll": ["./assets/js/kraken.scroll.js"],
    "kraken.sticky": ["./assets/js/kraken.sticky.js"],
    "kraken.video": ["./assets/js/kraken.video.js"],
  },
  optimization: {
    splitChunks: {
      hidePathInfo: true,
      cacheGroups: {
        defaultVendors: {
          idHint: "vendors",
        },
        vendorbootstrap: {
          test: /[\\/]node_modules[\\/](bootstrap|@popperjs)[\\/]/,
          name: "vendors~bootstrap",
          chunks: "all",
        },
      },
    },
    chunkIds: "named",
  },
};
