# Dukaan: free WooCommerce block theme for online stores with cash on delivery

**Dukaan** ("shop" in Urdu) is a free, open-source **WooCommerce block theme** for online stores that lets you build and edit the whole shop, from home page to checkout, in the Site Editor without a page builder. It is built by [Muhammad Asim Saleem](https://www.asimsaleem.dev) for **Full Site Editing** with `theme.json` v3.

```bash
wp theme install https://github.com/asimcreative/storefront-block-theme/archive/refs/heads/main.zip
mv wp-content/themes/storefront-block-theme-main wp-content/themes/dukaan
wp theme activate dukaan
```

[![CI](https://github.com/asimcreative/storefront-block-theme/actions/workflows/ci.yml/badge.svg)](https://github.com/asimcreative/storefront-block-theme/actions/workflows/ci.yml) [![License: GPL v2+](https://img.shields.io/badge/license-GPL--2.0--or--later-blue.svg)](LICENSE) [![WordPress 6.6+](https://img.shields.io/badge/WordPress-6.6%2B-21759b.svg?logo=wordpress)](https://wordpress.org/) [![WooCommerce 9.4+](https://img.shields.io/badge/WooCommerce-9.4%2B-7f54b3.svg?logo=woocommerce&logoColor=white)](https://woocommerce.com/) [![theme.json v3](https://img.shields.io/badge/theme.json-v3-0b6b47.svg)](theme.json) [![PHP 7.4+](https://img.shields.io/badge/PHP-7.4%2B-777bb4.svg?logo=php&logoColor=white)](https://www.php.net/)

> **The theme is called Dukaan.** This repository is named `storefront-block-theme` because it is a block theme for your store front, but it is **not** WooCommerce's Storefront theme and is not affiliated with WooCommerce or Automattic. In WordPress it shows up as "Dukaan", with the folder and text domain `dukaan`.

It includes templates for the shop, product categories, single product, cart, checkout, my account, order confirmation and blog, plus ready-made store sections: hero, featured products, shop by category, trust bar, **cash on delivery (COD)** info, customer reviews and a newsletter.

It is designed for small brands and stores in **Pakistan** and anywhere else people buy online and pay on delivery. The copy uses Rs prices, explains how COD works, mentions JazzCash and Easypaisa, and offers WhatsApp updates. All of it is translatable and easy to change.

![Dukaan WooCommerce block theme store front page with hero, trust bar and product sections](screenshot.png)

## Features

- **Complete WooCommerce templates:** shop and product category archive, single product, product search results, cart, checkout with a distraction-free header and footer, my account and order confirmation.
- **Site templates:** front page, blog (posts page), single post, page, full width page, archive, search and 404.
- **Store patterns** in the inserter under *Patterns → Dukaan store*:
  - Store hero with an offer badge, rating and an original illustration
  - Trust bar: nationwide delivery, cash on delivery, 7-day returns, real support
  - Shop by category grid with linked tiles
  - Featured products (WooCommerce *Featured* collection)
  - New arrivals (newest products)
  - Cash on delivery info: three steps, COD fee and limits, open-parcel policy and an Urdu line
  - Customer reviews with star ratings and cities
  - Newsletter call to action with email and WhatsApp updates buttons (plain links, so no newsletter plugin is needed)
  - A complete **Store home page** pattern for new pages
- **Header** with announcement bar, navigation, product search, account icon and mini cart.
- **Product pages** show COD, delivery and returns promises right under *Add to cart*, plus related products.
- **Three looks:** the default warm light design, a cool **Light** variation (indigo accent) and a **Dark** variation.
- **Block styles:** Card, Panel, Dashed notice, Linked tile, Eyebrow, Badge, Icon circle, Star rating and Checklist (ticks or numbered steps).
- **Accessible:** WCAG AA contrast is checked automatically for every palette, including sale badges and highlight badges. Focus rings are visible and each template has one `main` landmark.
- **RTL-ready:** the stylesheet uses logical properties (`inline-start`, `block-end`), so Urdu and Arabic stores lay out correctly.
- **Lightweight:** bundled variable fonts (Inter and Plus Jakarta Sans) served from your own site, one small stylesheet and **no theme JavaScript**.
- **Translation ready:** every pattern string uses the `dukaan` text domain and is escaped.

## Requirements

- WordPress 6.6 or newer (tested up to 7.2)
- WooCommerce 9.4 or newer for the store templates and product sections
- PHP 7.4 or newer

## Installation

1. Download the latest release zip from the [Releases page](https://github.com/asimcreative/storefront-block-theme/releases), or use **Code → Download ZIP**. If you use the GitHub "Download ZIP" button, rename the folder inside the zip to `dukaan` before uploading.
2. In WordPress, go to **Appearance → Themes → Add New Theme → Upload Theme**.
3. Choose the zip, click **Install Now**, then **Activate**.
4. Install and activate **WooCommerce** if you have not already.

Or with WP-CLI:

```bash
wp theme install https://github.com/asimcreative/storefront-block-theme/archive/refs/heads/main.zip
mv wp-content/themes/storefront-block-theme-main wp-content/themes/dukaan
wp theme activate dukaan
wp plugin install woocommerce --activate
```

To build a clean theme zip from a clone (development files are excluded through `.gitattributes`):

```bash
git archive --format=zip --prefix=dukaan/ -o dukaan.zip HEAD
```

## Setting up your store

1. **Front page:** the `front-page` template is the store home. Edit it in *Appearance → Editor → Templates → Front Page*, or start a normal page from the **Store home page** pattern.
2. **Blog:** create a page called *Blog* and choose it as the *Posts page* in *Settings → Reading*. The header links to `/blog/`.
3. **Sale page:** the *Sale* links open `/shop/?on_sale=1`, which the theme limits to products with an active sale price. Nothing to set up; the same parameter works on category pages and product searches.
4. **Featured products:** click the star next to products in *Products → All Products*.
5. **Categories:** the category tiles link to `/product-category/clothing/`, `footwear`, `home-living` and `beauty`. Select a tile heading to change the link, image and text.
6. **Currency:** set *WooCommerce → Settings → General → Currency* to *Pakistani rupee (₨)* or your own currency.
7. **Cash on delivery:** enable it in *WooCommerce → Settings → Payments*. Then update the COD fee and limits in the *Cash on delivery info* section to match your rules.
8. **Contact details:** replace the placeholder phone `0300 0000000`, the WhatsApp link and `hello@example.com` in the footer, newsletter and checkout footer.

## Templates

| Template | Used for |
| --- | --- |
| `front-page` | Store home page |
| `home`, `index` | Blog posts page and fallback |
| `single`, `page`, `page-wide` | Posts, pages and full width pages |
| `archive`, `search`, `404` | Blog archives, search results and not found |
| `archive-product` | Shop page, product categories and tags |
| `product-search-results` | Product search |
| `single-product` | Product pages |
| `page-cart`, `page-checkout` | Cart and checkout (checkout uses the slim `checkout-header` part) |
| `page-my-account` | The *My account* page (slug `my-account`) |
| `order-confirmation` | Thank you page after an order |

## Development

The checks have no dependencies. You need Node.js 20 or newer, and PHP on your `PATH` for the syntax check.

```bash
npm test
```

The tests cover:

- **`theme.json`:** schema version 3, known keys, unique presets, preset references in CSS and JSON, bundled fonts and licences.
- **Style variations:** Light and Dark exist and redefine every palette slug.
- **Colour contrast:** WCAG AA for text, links, buttons, sale and highlight badges in every palette.
- **Templates:** all required site and WooCommerce templates are present, each has one `main` landmark and a header, and shop templates include store notices and breadcrumbs.
- **Block markup:** balanced block comments, valid attribute JSON, group `tagName` matching the HTML tag, and only known WooCommerce block names.
- **References:** template parts, patterns, colour, font size, gradient and spacing presets all resolve. Product collections use distinct query IDs.
- **Patterns:** required headers, prefixed slugs, registered categories and block styles, text domain, escaping and image files.
- **PHP:** `php -l` on every PHP file.
- **Sale filter:** `/shop/?on_sale=1` limits the product query to discounted products.

## FAQ

### Is this the WooCommerce Storefront theme?

No. Dukaan is an independent block theme and is not affiliated with WooCommerce or its classic Storefront theme. The repository is called `storefront-block-theme` because that is what it is: a block theme for your storefront.

### Is Dukaan free?

Yes. Dukaan is free and open source under the GNU General Public License v2 or later.

### Can I use Dukaan without WooCommerce?

Yes for the blog, pages and front page. The store templates, mini cart and product sections need WooCommerce 9.4 or newer.

### Do I need a page builder?

No. Everything is made of core and WooCommerce blocks, editable in Appearance > Editor.

### Does it support Urdu or Arabic (RTL)?

Yes. The stylesheet uses logical CSS properties, and the COD section shows an Urdu line with `dir="rtl"`. For full Urdu typography, add an Urdu font (for example Noto Nastaliq Urdu) in Styles > Typography.

### How do I switch to the dark design?

Go to Appearance > Editor > Styles and choose the **Dark** style variation.

## License

Dukaan is licensed under the [GNU General Public License v2 or later](LICENSE).

Bundled fonts (Inter and Plus Jakarta Sans) use the SIL Open Font License 1.1. The illustrations in `assets/images` were made for this theme and are GPL-2.0-or-later.

---

Built by [Muhammad Asim Saleem](https://www.asimsaleem.dev)
