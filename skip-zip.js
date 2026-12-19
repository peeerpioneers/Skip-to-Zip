/**
 * Skip-to-Zip – drop-in ZIP / postal code autofill
 * https://github.com/peeerpioneers/Skip-to-Zip
 *
 * Zero dependencies. Works with plain HTML forms.
 * Powered by the free zippopotam.us API (no key needed).
 */

(function (global) {
  'use strict';

  const DEFAULTS = {
    zip: null,           // selector or Element
    city: null,
    state: null,
    country: null,       // optional
    countryCode: 'us',   // ISO 3166-1 alpha-2
    debounceMs: 350,
    onSuccess: null,     // (data) => {}
    onError: null,       // (err) => {}
    onLoading: null      // (isLoading) => {}
  };

  function $(sel) {
    if (!sel) return null;
    if (typeof sel === 'string') return document.querySelector(sel);
    return sel;
  }

  function debounce(fn, wait) {
    let t;
    return function (...args) {
      clearTimeout(t);
      t = setTimeout(() => fn.apply(this, args), wait);
    };
  }

  async function lookup(countryCode, postal) {
    const url = `https://api.zippopotam.us/${encodeURIComponent(countryCode.toLowerCase())}/${encodeURIComponent(postal)}`;
    const res = await fetch(url);
    if (!res.ok) {
      if (res.status === 404) throw new Error('Postal code not found');
      throw new Error(`Lookup failed (${res.status})`);
    }
    return res.json();
  }

  function SkipZip(options) {
    const opts = Object.assign({}, DEFAULTS, options);

    const zipEl     = $(opts.zip);
    const cityEl    = $(opts.city);
    const stateEl   = $(opts.state);
    const countryEl = $(opts.country);

    if (!zipEl) {
      console.warn('[skip.zip] No zip input found');
      return;
    }

    let lastQuery = '';

    const doLookup = debounce(async () => {
      const postal = (zipEl.value || '').trim();
      if (!postal || postal === lastQuery) return;

      // Basic length guard – US ZIP is 5, many others are 4–10
      if (postal.length < 3) return;

      lastQuery = postal;
      if (typeof opts.onLoading === 'function') opts.onLoading(true);

      try {
        const data = await lookup(opts.countryCode, postal);
        const place = data.places && data.places[0];

        if (place) {
          if (cityEl)  cityEl.value  = place['place name'] || '';
          if (stateEl) stateEl.value = place['state abbreviation'] || place.state || '';
          if (countryEl) {
            countryEl.value = data.country || data['country abbreviation'] || '';
          }
          if (typeof opts.onSuccess === 'function') opts.onSuccess(data);
        }
      } catch (err) {
        if (typeof opts.onError === 'function') opts.onError(err);
        // silently ignore 404s so the user can keep typing
      } finally {
        if (typeof opts.onLoading === 'function') opts.onLoading(false);
      }
    }, opts.debounceMs);

    zipEl.addEventListener('input', doLookup);
    zipEl.addEventListener('change', doLookup);

    // public API
    return {
      lookup: (postal) => {
        zipEl.value = postal;
        lastQuery = '';
        doLookup();
      },
      destroy: () => {
        zipEl.removeEventListener('input', doLookup);
        zipEl.removeEventListener('change', doLookup);
      }
    };
  }

  // Convenience static helper
  SkipZip.init = function (options) {
    return new SkipZip(options);
  };

  // UMD-ish export
  if (typeof module !== 'undefined' && module.exports) {
    module.exports = SkipZip;
  } else {
    global.SkipZip = SkipZip;
  }
})(typeof window !== 'undefined' ? window : this);
