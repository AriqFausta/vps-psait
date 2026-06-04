/**
 * Environment Configuration
 * Load API and Storage URLs from window object (injected by Blade template)
 */

export const API_URL = window.APP_CONFIG?.API_URL || 'http://localhost:8001/api';
export const STORAGE_URL = window.APP_CONFIG?.STORAGE_URL || 'http://localhost:8001/storage';

export default {
  API_URL,
  STORAGE_URL,
};
