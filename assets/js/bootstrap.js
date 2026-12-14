/*
 * File: bootstrap.js
 *
 * Desc: js imported from bootstrap
 *
 */
/* Import all plugins from bootstrap */
import * as bootstrap from "bootstrap";

// Add bootstrap to the global Drupal object.
(function (Drupal) {
  Drupal.bootstrap = Drupal.bootstrap || bootstrap;
})(window.Drupal);

/* Export all plugins from bootstrap */
export default bootstrap;
