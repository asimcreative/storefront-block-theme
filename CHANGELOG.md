# Changelog

All notable changes to this theme are documented in this file. The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and the theme uses [Semantic Versioning](https://semver.org/).

## 1.0.2 - 2026-12-21

### Fixed

- Keyboard focus was invisible on product image links in the shop and mostly cut off in the My Account menu, because rounded containers clipped the focus ring. The ring now shows fully in both places.
- My Account menu: the marker of the current page was always on the left; it now follows the text direction, so it sits on the right in Urdu and Arabic stores.
- The "Sale" links in the header, hero and footer opened the full shop. They point to `/shop/?on_sale=1`, but WooCommerce has no such URL parameter. The theme now handles it and lists only discounted products; sorting, result counts and pagination keep working.
- Buttons lost their keyboard focus indicator in forced colors mode (Windows High Contrast): the focus style removed the outline and drew the ring with `box-shadow`, which forced colors mode does not paint. The outline is now transparent instead of removed, so it shows in the system colour there and the ring looks the same everywhere else. A test makes sure no focus style sets `outline: none` again.

## 1.0.1 - 2026-12-16

### Changed

- README opens with a note that the theme is called **Dukaan** and is not WooCommerce's Storefront theme (the repository is named `storefront-block-theme`); readme.txt says the same at the top of the description.
- Replaced the static "tests" badge with a plain line on how to run the tests.

## 1.0.0 - 2026-12-16

### Added

- `theme.json` v3 design tokens: warm light palette, fluid type scale, spacing scale, shadows and element styles.
- Bundled Inter and Plus Jakarta Sans variable fonts.
- WooCommerce templates: shop and category archive, single product, product search results, cart, checkout, my account and order confirmation.
- Site templates: front page, blog, single post, page, full width page, archive, search and 404.
- Template parts: header with product search, account and mini cart; footer; distraction-free checkout header.
- Store patterns: hero, trust bar, shop by category, featured products, new arrivals, cash on delivery info, customer reviews, newsletter and a full store home page.
- Block styles: Card, Panel, Dashed notice, Linked tile, Eyebrow, Badge, Icon circle, Star rating and Checklist.
- Light and Dark style variations.
- Dependency-free `npm test` checks for theme.json, templates, block markup, patterns, colour contrast and PHP syntax.
