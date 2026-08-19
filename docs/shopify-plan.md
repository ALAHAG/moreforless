# Deferred: Shopify-backed shop

**Status: parked, not discarded.** Superseded for now by the B2B trade catalogue,
which needs no cart, checkout or payment. Kept because the research stands and
the decision may be revisited once wholesale is running.

## Why Shopify was the recommendation for a real shop

A market-stall clothing business selling online needs variants with stock,
Australian GST, shipping rates, refunds, order emails and PCI-compliant
payments. Shopify supplies all of it with no code, plus two things a custom
build cannot easily match:

- **Local pickup** at Laverton Market as a checkout option
- **Shopify POS on the stall, sharing the same inventory** — otherwise the
  market and the website are two disconnected stock systems

## B2B on Shopify (researched August 2026)

Since **April 2026**, foundational B2B is included on **Basic, Grow and
Advanced** at no extra cost: company profiles, up to **3 catalogs**, volume
pricing, quantity rules and net payment terms.

**Plus** (~$2,300–2,500/mo) is only required for unlimited catalogs, direct
catalog-to-company assignment, ACH payments, company store credit and higher API
limits. Two or three wholesale price lists fit within a standard plan.

Verify against current plan terms before committing — this changed recently.

## Architecture if it is revived

**Headless, not Buy Buttons.** Buy Buttons render Shopify's own markup and would
break the bespoke design.

- Product data via the **Storefront API** (GraphQL, read-only, server-side),
  rendered by the existing Blade components
- Cart created and mutated through the Storefront API, cart ID in session
- Checkout redirects to Shopify's hosted checkout (`cart.checkoutUrl`), keeping
  PCI scope with Shopify
- A thin `ShopifyStorefront` service over Laravel's `Http` client — no SDK to
  track against Shopify's dated API versioning

Products, variants, prices and stock would live in Shopify; the local `products`
tables would be retired. Categories map to Shopify **Collections** keyed by the
existing `women` / `men` / `kids` slugs, so URLs are unchanged.

**Caching:** collections ~10 min, products ~5 min, with `products/update` and
`inventory_levels/update` webhooks busting keys. Stock and price re-read at
add-to-cart so a cached page can never sell a sold-out item.

**B2B would stay off the headless storefront.** B2B pricing is only visible to an
authenticated buyer attached to a company, which on a headless storefront means
implementing Storefront customer auth and `buyerIdentity` on every cart. The
pragmatic split is retail headless here, wholesale on Shopify's own hosted B2B
storefront at a subdomain.

## What carries over from the B2B work

The Blade storefront, product detail pages, variant selection UI, hover
interactions and discount badges are all reusable. Only the data source and the
trade tables would change.

## Environment it would need

```
SHOPIFY_DOMAIN=moreforless.myshopify.com
SHOPIFY_STOREFRONT_TOKEN=...
SHOPIFY_API_VERSION=2025-07
SHOPIFY_WEBHOOK_SECRET=...
```
