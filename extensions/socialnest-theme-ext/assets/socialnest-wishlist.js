
/**
 * SocialNest Storefront Wishlist System - Main Entry Point
 * Handles wishlist initialization, API synchronization and UI access.
 */

import { getGuestUuid } from "./socialnest-wishlist-storage.js";

import {
  getItems,
  getState,
  isInWishlist,
  addProduct,
  removeProduct,
  toggleProduct,
  fetchWishlist,
  canAccessWishlist,
} from "./socialnest-wishlist-api.js";

import {
  initCards,
  syncCards,
} from "./socialnest-wishlist-cards.js";

import {
  initHeader,
  syncHeader,
} from "./socialnest-wishlist-header.js";

import { renderWishlistPage } from "./socialnest-wishlist-page.js";

var doc = typeof document !== "undefined" ? document : null;
var win = typeof window !== "undefined" ? window : null;

/**
 * Synchronize wishlist UI.
 * UI controls are initialized only after backend entitlement confirmation.
 */
export function updateUI() {
  var items = getItems();
  var hasAccess = canAccessWishlist();

  if (hasAccess) {
    initCards(updateUI);
    initHeader(items.length);
  }

  syncCards();
  syncHeader(items.length);

  renderWishlistPage(updateUI);

  if (win) {
    try {
      win.dispatchEvent(
        new CustomEvent("socialnest:wishlist:updated", {
          detail: {
            items: items,
            count: items.length,
            enabled: hasAccess,
          },
        })
      );
    } catch (e) {}
  }
}

/**
 * Initialize wishlist integrations.
 */
export function init() {
  var state = getState();

  // Do not inject wishlist controls before entitlement is verified.
  if (canAccessWishlist()) {
    var items = getItems();

    initCards(updateUI);
    initHeader(items.length);
  }

  renderWishlistPage(updateUI);

  if (!state.isInitialized) {
    fetchWishlist(updateUI);
  }
}

// Module export instance for programmatic access.
export var wishlist = {
  getGuestUuid: getGuestUuid,

  getList: getItems,

  getState: getState,

  has: isInWishlist,

  add: function (product) {
    if (!canAccessWishlist()) {
      return Promise.resolve(getItems());
    }

    return addProduct(product, updateUI);
  },

  remove: function (id) {
    if (!canAccessWishlist()) {
      return Promise.resolve(getItems());
    }

    return removeProduct(id, updateUI);
  },

  toggle: function (product) {
    if (!canAccessWishlist()) {
      return Promise.resolve(getItems());
    }

    return toggleProduct(product, updateUI);
  },

  fetchItems: function () {
    return fetchWishlist(updateUI);
  },

  initCards: function () {
    if (!canAccessWishlist()) return;

    return initCards(updateUI);
  },

  initHeader: function () {
    if (!canAccessWishlist()) return;

    return initHeader(getItems().length);
  },

  renderPage: function () {
    return renderWishlistPage(updateUI);
  },

  updateUI: updateUI,

  init: init,
};

// Register global storefront integrations.
if (win) {
  if (win.SocialNestWishlistLoaded && win.SocialNestWishlist) {
    win.SocialNestWishlist.init();
  } else {
    win.SocialNestWishlistLoaded = true;
    win.SocialNestWishlist = wishlist;

    win.SocialNestStorefront = win.SocialNestStorefront || {};

    win.SocialNestStorefront.wishlist = wishlist;
    win.SocialNestStorefront.getWishlist = wishlist.getList;
    win.SocialNestStorefront.isInWishlist = wishlist.has;
    win.SocialNestStorefront.addToWishlist = wishlist.add;
    win.SocialNestStorefront.removeFromWishlist = wishlist.remove;
    win.SocialNestStorefront.toggleWishlist = wishlist.toggle;
    win.SocialNestStorefront.initWishlist = wishlist.init;
    win.SocialNestStorefront.updateWishlistUI = wishlist.updateUI;

    if (doc) {
      doc.addEventListener("shopify:section:load", function () {
        wishlist.init();
      });

      var debounceTimer;

      if (typeof MutationObserver !== "undefined") {
        new MutationObserver(function () {
          clearTimeout(debounceTimer);

          debounceTimer = setTimeout(function () {
            if (!canAccessWishlist()) {
              syncCards();
              syncHeader(getItems().length);
              return;
            }

            initCards(updateUI);
            initHeader(getItems().length);
          }, 80);
        }).observe(doc.body || doc.documentElement, {
          childList: true,
          subtree: true,
        });
      }

      if (doc.readyState === "loading") {
        doc.addEventListener("DOMContentLoaded", init);
      } else {
        init();
      }
    }
  }
}

export default wishlist;
