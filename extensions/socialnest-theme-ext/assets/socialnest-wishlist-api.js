/**
 * SocialNest Storefront Wishlist - API & Data Synchronization Module
 * Manages database synchronization, optimistic updates, and API requests
 */

import {
  getShopDomain,
  getApiBase,
  getDirectAppUrl,
  getGuestUuid,
  isInvalidPublicHost,
} from "./socialnest-wishlist-storage.js";

var win = typeof window !== "undefined" ? window : null;

var items = [];
var inFlight = {};
var isInitialLoading = true;
var hasLoadError = false;
var isInitialized = false;
var migrationPromise = null;
var hasWishlistAccess = false;

export function canAccessWishlist() {
  return hasWishlistAccess;
}

export function getItems() {
  return items;
}

export function getState() {
  return {
    items: items,
    inFlight: inFlight,
    isInitialLoading: isInitialLoading,
    hasLoadError: hasLoadError,
    isInitialized: isInitialized,
    hasWishlistAccess: hasWishlistAccess,
  };
}

function buildRequestUrl(base, endpoint, method, guestUuid, shop) {
  var clean = endpoint
    ? endpoint.charAt(0) === "/"
      ? endpoint
      : "/" + endpoint
    : "";

  var url = base + clean;
  var params = [];

  if (method === "GET" && guestUuid) {
    params.push("guest_uuid=" + encodeURIComponent(guestUuid));
  }

  // Shop must be available in the URL for POST and GET requests.
  if (shop) {
    params.push("shop=" + encodeURIComponent(shop));
  }

  if (params.length) {
    url += (url.indexOf("?") !== -1 ? "&" : "?") + params.join("&");
  }

  return url;
}

function parseResponse(res) {
  if (!res.ok) {
    return res
      .json()
      .catch(function () {
        return {
          success: false,
          error: "HTTP " + res.status,
        };
      })
      .then(function (err) {
        err.status = res.status;
        err.isHttpError = true;
        throw err;
      });
  }

  return res.json();
}

var isProxyDown = false;

// Secure fetch wrapper targeting Shopify App Proxy with direct fallback.
export function apiRequest(endpoint, options) {
  options = options || {};
  var guestUuid = getGuestUuid();
  var shop = getShopDomain();
  var method = (options.method || "GET").toUpperCase();

  // If App Proxy is already known to be down, route directly to backend API
  if (isProxyDown) {
    var directBaseKnown = getDirectAppUrl();
    if (directBaseKnown && !isInvalidPublicHost(directBaseKnown)) {
      var directEndpointKnown =
        "/api/storefront/wishlist" +
        (endpoint
          ? endpoint.charAt(0) === "/"
            ? endpoint
            : "/" + endpoint
          : "");
      var directUrlKnown = buildRequestUrl(
        directBaseKnown,
        directEndpointKnown,
        method,
        guestUuid,
        shop,
      );
      var directOptionsKnown = Object.assign({}, options, {
        _isFallback: true,
        credentials: "omit",
        mode: "cors",
      });
      return fetch(directUrlKnown, directOptionsKnown).then(parseResponse);
    }
  }

  var proxyBase = getApiBase();
  var url = buildRequestUrl(proxyBase, endpoint, method, guestUuid, shop);

  var headers = {
    Accept: "application/json",
    "X-Guest-UUID": guestUuid,
  };
  if (shop) {
    headers["X-Shopify-Shop-Domain"] = shop;
  }

  if (options.body && typeof options.body === "string") {
    headers["Content-Type"] = "application/json";
    try {
      var parsed = JSON.parse(options.body);
      if (shop && !parsed.shop) {
        parsed.shop = shop;
        options.body = JSON.stringify(parsed);
      }
    } catch (e) {}
  }

  if (options.headers) {
    for (var k in options.headers) {
      if (Object.prototype.hasOwnProperty.call(options.headers, k)) {
        headers[k] = options.headers[k];
      }
    }
  }

  // Ensure JSON request body has correct Content-Type.
  if (options.body && typeof options.body === "string") {
    headers["Content-Type"] = "application/json";
  }

  options.headers = headers;
  options.credentials = "same-origin";

  console.log("[SN Wishlist] API request dispatch:", method, url);

  return fetch(url, options)
    .then(parseResponse)
    .catch(function (err) {
      // HTTP errors are backend responses, not proxy failures.
      // Do not trigger direct fallback for 403 UPGRADE_REQUIRED.
      if (!options._isFallback && !(err && err.isHttpError)) {
        isProxyDown = true;

        var directBase = getDirectAppUrl();

        if (directBase && !isInvalidPublicHost(directBase)) {
          var directEndpoint =
            "/api/storefront/wishlist" +
            (endpoint
              ? endpoint.charAt(0) === "/"
                ? endpoint
                : "/" + endpoint
              : "");

          var directUrl = buildRequestUrl(
            directBase,
            directEndpoint,
            method,
            guestUuid,
            shop,
          );

          console.warn(
            "[SN Wishlist] Proxy failed, direct fallback:",
            directUrl,
          );

          var fallbackOptions = Object.assign({}, options, {
            _isFallback: true,
            credentials: "omit",
            mode: "cors",
          });

          return fetch(directUrl, fallbackOptions)
            .then(parseResponse)
            .catch(function (fbErr) {
              console.error("[SN Wishlist] Fallback failed:", fbErr);
              throw fbErr;
            });
        } else {
          console.warn(
            "[SN Wishlist] Direct fallback skipped: no valid public backend API URL configured.",
          );
        }
      }

      console.error("[SN Wishlist] API failed:", {
        url: url,
        status: err && err.status,
        code: err && err.code,
        error: err,
      });

      throw err;
    });
}

// One-time safe migration from browser localStorage to server.
export function migrateLegacyLocalStorage() {
  if (migrationPromise) {
    return migrationPromise;
  }

  migrationPromise = new Promise(function (resolve) {
    try {
      var raw =
        win && win.localStorage
          ? win.localStorage.getItem("socialnest_wishlist_v1")
          : null;
      if (!raw) {
        return resolve();
      }
      var legacyItems = JSON.parse(raw);
      if (!Array.isArray(legacyItems) || legacyItems.length === 0) {
        if (win && win.localStorage) {
          win.localStorage.removeItem("socialnest_wishlist_v1");
        }
        return resolve();
      }

      apiRequest("/migrate-local", {
        method: "POST",
        body: JSON.stringify({
          items: legacyItems,
          guest_uuid: getGuestUuid(),
        }),
      })
        .then(function (res) {
          if (res && res.success && win && win.localStorage) {
            win.localStorage.removeItem("socialnest_wishlist_v1");
          }
          resolve();
        })
        .catch(function () {
          resolve();
        });
    } catch (err) {
      resolve();
    }
  });

  return migrationPromise;
}

// Check if a product ID or handle exists in the wishlist.
export function isInWishlist(idOrHandle) {
  if (!idOrHandle) return false;
  var target = String(idOrHandle).trim();
  for (var i = 0; i < items.length; i++) {
    var item = items[i];
    if (String(item.id || item.product_id) === target) return true;
    if (item.handle && String(item.handle) === target) return true;
  }
  return false;
}

// Fetch wishlist items via App Proxy or direct storefront API.
export function fetchWishlist(onUpdate) {
  if (isInitialized) return Promise.resolve(items);

  isInitialized = true;
  isInitialLoading = true;
  hasLoadError = false;
  hasWishlistAccess = false;

  if (typeof onUpdate === "function") onUpdate();

  return migrateLegacyLocalStorage()
    .then(function () {
      return apiRequest("");
    })
    .then(function (res) {
      console.log("[SN Wishlist] fetchWishlist loaded response:", res);

      isInitialLoading = false;
      hasLoadError = false;

      // Only an explicit backend entitlement confirmation grants access.
      hasWishlistAccess = !!(
        res &&
        res.success === true &&
        res.enabled === true
      );

      if (hasWishlistAccess && Array.isArray(res.items)) {
        items = res.items;
      } else {
        items = [];
      }

      if (typeof onUpdate === "function") onUpdate();

      return items;
    })
    .catch(function (err) {
      console.error("[SN Wishlist] fetchWishlist request failed:", {
        status: err && err.status,
        code: err && err.code,
        error: err,
      });

      hasWishlistAccess = false;
      items = [];

      isInitialized = false;
      isInitialLoading = false;
      hasLoadError = true;

      if (typeof onUpdate === "function") onUpdate();

      return items;
    });
}
// Add a product to the database wishlist.
export function addProduct(product, onUpdate) {
  if (
    !hasWishlistAccess ||
    !product ||
    (!product.id && !product.product_id && !product.handle)
  ) {
    return Promise.resolve(items);
  }

  var pid = String(product.product_id || product.id || product.handle);
  if (isInWishlist(pid) || inFlight[pid]) {
    return Promise.resolve(items);
  }

  inFlight[pid] = true;

  var optimisticItem = {
    id: pid,
    product_id: pid,
    variant_id: product.variant_id ? String(product.variant_id) : null,
    handle: product.handle ? String(product.handle) : "",
    title: product.title ? String(product.title) : "",
    url: product.url ? String(product.url) : "",
    img: product.img || product.image || "",
    price: product.price ? String(product.price) : "",
    currency: product.currency || "$",
  };
  items.unshift(optimisticItem);
  if (typeof onUpdate === "function") onUpdate();

  var payload = {
    product_id: pid,
    variant_id: optimisticItem.variant_id,
    title: optimisticItem.title,
    handle: optimisticItem.handle,
    image: optimisticItem.img,
    price: optimisticItem.price,
    url: optimisticItem.url,
    currency: optimisticItem.currency,
    guest_uuid: getGuestUuid(),
    shop: getShopDomain(),
  };

  return apiRequest("/add", {
    method: "POST",
    body: JSON.stringify(payload),
  })
    .then(function (res) {
      delete inFlight[pid];
      if (res && res.success && res.item) {
        for (var i = 0; i < items.length; i++) {
          if (String(items[i].id || items[i].product_id) === pid) {
            items[i] = res.item;
            break;
          }
        }
      }
      if (typeof onUpdate === "function") onUpdate();
      return items;
    })
    .catch(function (err) {
      delete inFlight[pid];
      items = items.filter(function (item) {
        return String(item.id || item.product_id) !== pid;
      });
      if (typeof onUpdate === "function") onUpdate();
      throw err;
    });
}

// Remove a product from the database wishlist.
export function removeProduct(idOrHandle, onUpdate) {
  if (!hasWishlistAccess || !idOrHandle) {
    return Promise.resolve(items);
  }
  var pid = String(idOrHandle).trim();
  if (inFlight[pid]) return Promise.resolve(items);

  inFlight[pid] = true;

  var removedBackup = items.filter(function (item) {
    return (
      String(item.id || item.product_id) === pid ||
      (item.handle && String(item.handle) === pid)
    );
  });

  items = items.filter(function (item) {
    return (
      String(item.id || item.product_id) !== pid &&
      (!item.handle || String(item.handle) !== pid)
    );
  });
  if (typeof onUpdate === "function") onUpdate();

  var shop = getShopDomain();

  console.log("[SN Wishlist] Remove request identity:", {
    product_id: pid,
    shop: shop,
    guest_uuid: getGuestUuid(),
  });

  return apiRequest("/remove", {
    method: "POST",
    body: JSON.stringify({
      product_id: pid,
      guest_uuid: getGuestUuid(),
      shop: shop,
    }),
  })
    .then(function (res) {
      if (!res || res.success !== true) {
        throw new Error((res && res.error) || "Failed to remove wishlist item");
      }

      delete inFlight[pid];

      if (typeof onUpdate === "function") onUpdate();

      return items;
    })
    .catch(function (err) {
      delete inFlight[pid];

      if (removedBackup.length > 0) {
        items = removedBackup.concat(items);
      }

      if (typeof onUpdate === "function") onUpdate();

      console.error("[SN Wishlist] Remove failed:", err);

      throw err;
    });
}

// Toggle product wishlist status.
export function toggleProduct(product, onUpdate) {
  if (!hasWishlistAccess || !product) {
  return Promise.resolve(items);
}
  var pid = String(product.product_id || product.id || product.handle || "");
  if (!pid) return Promise.resolve(items);

  if (isInWishlist(pid)) {
    return removeProduct(pid, onUpdate);
  } else {
    return addProduct(product, onUpdate);
  }
}
