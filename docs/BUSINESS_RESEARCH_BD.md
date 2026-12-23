# Payments, affiliates and suppliers for a Bangladesh-based operator (research, 2026-12-18)

**Status:** desk research only. No account was opened, no application was sent and nothing was paid. Most sources below are third-party guides, some of them commercial, and they sometimes conflict. **Every "go" decision must be confirmed on the provider's own sign-up or terms page**, with your real business details, before you rely on it. Nothing here is legal, tax or banking advice.

Confidence key: **High** = consistent across sources, including official pages · **Medium** = several secondary sources agree · **Low** = a single source, an old source, or sources that conflict.

## 1. Payment gateways (selling digital products and physical goods in USD)

| Option | What we found | Confidence | Fit |
|---|---|---|---|
| **Stripe** | Bangladesh is **not** a supported merchant country. The common workaround (a US LLC, EIN and US bank account) is a legal and tax decision for you and an advisor; Stripe refuses virtual bank accounts. | High | ❌ Not now. Never assume it works |
| **PayPal (receiving)** | PayPal does not offer payment receiving or withdrawal to Bangladeshi bank accounts. | Medium | ❌ |
| **Shopify Payments** | Not available to Bangladesh merchants (we use WooCommerce anyway). | Medium | n/a |
| **SSLCommerz** (local, BB-licensed PSP) | Accepts international Visa/Mastercard **with special approval**. Supports USD as a currency code, but may settle to BDT. Typical documents: trade license, TIN, NID, business bank account, website Terms, Privacy and Refund policies. 3–7 working days reported. WooCommerce plugins exist, but check the official one with SSLCommerz. | Medium (third-party summaries of official docs) | ✅ **Best first candidate** for WooCommerce checkout once you have a trade license and business bank account |
| Other local PSPs (aamarPay, shurjoPay, Portwallet) | Similar model: local merchant agreement; international cards subject to approval. Not researched in depth. | Low | Compare against SSLCommerz on fees and international approval |
| **2Checkout / Verifone** | Often named as usable from Bangladesh in community threads; not confirmed this round. | Low | Ask Verifone sales with your details |
| **Paddle** (merchant of record) | Bangladesh is not on Paddle's unsupported list, but Paddle reviews applicants and focuses on software/SaaS. **PDF guides may not be accepted**: check its acceptable-use list. Monthly payouts, $100 minimum. | Low–Medium | ⚠️ Possible for the digital products only, if Paddle accepts the product type |
| **Lemon Squeezy** | Closed to new sellers (Nov 2026) and stops processing payments in Mar 2027. | Medium | ❌ |
| **Polar** | Reported as accepting Bangladesh; not verified. | Low | Check |
| **Gumroad** (planned checkout for digital guides) | Bank payouts to Bangladesh in BDT, $100 minimum. Merchant of record. Account verified, per the owner (December 23, 2026). [Gumroad: getting paid](https://gumroad.com/help/article/13-getting-paid) | High | ✅ Planned. The owner still has to confirm the payout settings |
| **Payhip** | Payouts depend on PayPal or Stripe. | Low | ❌ |

**Recommendation (subject to your verification):**
1. Keep WooCommerce checkout **disabled** (current state).
2. Apply to **SSLCommerz** (or a comparable local PSP) for international card acceptance. You need a **trade license**, TIN and a **business bank account** first. Those are your decisions and registrations: I can't make them.
3. While waiting, the digital products can go on sale through a merchant-of-record **only if** one confirms in writing that it accepts a Bangladesh seller **and** PDF guides. Link out from the product pages; nothing is activated on the site until approval.
4. After approval, I wire the gateway in WooCommerce **test mode** first and run sandbox orders. Live mode needs your explicit go.

## 2. Affiliate programs

| Program | What we found | Confidence | Next step |
|---|---|---|---|
| **Amazon Associates (US)** | Bangladeshi publishers report being accepted; the official help page lists payment by direct deposit (limited countries), gift card or check. International direct deposit doesn't cover Bangladesh, so payouts would likely be by **check or gift card**, or via a foreign-currency account (e.g. Payoneer). Accounts are closed if there are **no 3 qualifying sales within 180 days**, so apply only once the site has real traffic. | Medium | Apply after launch and first traffic, with true details. I don't apply on your behalf |
| **Chewy** (via Partnerize) | US-focused (Chewy ships to the US and parts of Canada). Commission terms reported inconsistently ($15 per new customer vs. 4%). Non-US publisher eligibility is set in Partnerize and **not confirmed**. | Low | Ask Chewy/Partnerize whether a Bangladesh-based publisher with a US audience is accepted |
| Pet brands on Impact / ShareASale (Awin) / CJ | Many pet brands run programs on these networks. Network sign-up is usually open internationally, but each brand approves individually. Not researched brand by brand. | Low | Shortlist brands relevant to German Shepherds after launch |

**Already built on the site:** the affiliate disclosure page (`/about/affiliate-disclosure/`), a footer disclosure, the Shepherd Core `Affiliate` module (external/affiliate WooCommerce products with tracked outbound links), and the gear notes structure. **No affiliate links are live**, because no program has approved us.

## 3. Suppliers and dropshipping

| Platform | What we found | Confidence |
|---|---|---|
| **Printify** | You pay production and shipping from a card or a USD balance. Top-ups only in USD; PayPal and Payoneer can't be used for automatic charges. A Bangladesh-issued card's acceptance is **not confirmed**. | Medium |
| **CJdropshipping** | Pays by card/PayPal/wallet balance; Bangladesh-specific requirements not found. | Low |
| **Spocket** | US/EU suppliers; paid plans (a purchase needs your approval). | Low |

**Bangladesh constraint:** paying suppliers needs a card or account that can pay foreign merchants in USD. Bangladeshi dual-currency cards have annual limits under Bangladesh Bank rules (one anecdotal report cites ~$1,000/year for some cards), which may not cover ongoing supplier costs. This is reported in forums, **not verified**. Ask your bank about an ERQ/RFCD or business foreign-currency account.

**Recommendation:** don't list dropshipped products until a supplier and a payment route are both confirmed, with sample orders checked for quality and real shipping times. Until then the shop stays in **affiliate/"coming soon" mode**, which is the current setup: checkout is disabled and no products are listed.

## 4. Decisions only you can make
- Whether to register a trade license or company, or form a US LLC (legal/tax advice recommended).
- Which bank and foreign-currency account to open.
- Applying to SSLCommerz, Paddle or others, and to affiliate programs, with your real details.
- Buying any paid plan (Spocket, Printify Premium, etc.).

## Sources (third-party unless marked)
- [Amazon Associates Central: payment help (official)](https://affiliate-program.amazon.com/help/node/topic/G8VUMS6GTBCR9RGV)
- [Medium: Amazon affiliate account in Bangladesh](https://medium.com/@mzhossain365/how-to-create-amazon-affiliate-account-in-bangladesh-i-amazon-affiliate-marketing-173d7f4d4ff9) · [Infoghor: affiliate programs in Bangladesh](https://infoghor.com/best-affiliate-programs-in-bangladesh/)
- [WorldFirst: Stripe guide for Pakistan and Bangladesh](https://www.worldfirst.com/sasia/blog/business-banking-insights/stripe-guide-south-asia/) · [Moneybag: international gateways for Bangladesh](https://moneybag.com.bd/international-payment-gateway-list/) · [Saikat Roy: Stripe in Bangladesh](https://saikatroy.netlify.app/blog/stripe-in-bangladesh)
- [SSLCommerz developer docs (official)](https://developer.sslcommerz.com/doc/v4/) · [BengalCloud: payment gateways in Bangladesh](https://bengalcloud.com/best-payment-gateway-in-bangladesh/) · [PaymentGateways.org: SSLCommerz](https://paymentgateways.org/gateway/sslcommerz)
- [FounderPayouts: Paddle alternatives and countries](https://founderpayouts.com/guides/paddle-alternatives/) · [Tagada: Lemon Squeezy countries](https://www.tagada.io/processors/lemon-squeezy/supported-countries) · [AgentaOS: merchant-of-record payouts by country](https://agentaos.ai/answers/which-merchant-of-record-pays-out-to-my-country)
- [Rubab's Digital: Gumroad selling in Bangladesh](https://rubabsdigital.com/blog/gumroad-selling-in-bangladesh) · [Self Made Newbie: Payhip review](https://selfmadenewbie.com/payhip-review/)
- [Chewy affiliate program (official)](https://www.chewy.com/app/content/affiliate) · [Authority Hacker: Chewy review](https://authorityhacker.com/chewy-affiliate-program-review/)
- [Printify help: setting up payments (official)](https://help.printify.com/hc/en-us/articles/4483644218769) · [Shopify community: payment issues from Bangladesh](https://community.shopify.com/t/payment-issues-from-bangladesh/321503) · [Shopify community: dropshipping from Bangladesh](https://community.shopify.com/t/can-i-start-dropshipping-from-bangladesh/283763)
