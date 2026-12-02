<?php
/**
 * Blog draft schedule (NOT published, not rendered anywhere).
 * Publish one per week: write the post as content/posts/{slug}.php with 'published' => the date below.
 * Posts with a future 'published' date stay hidden until that date.
 */
return [
    ['2026-12-09', 'how-to-choose-gold-rate-for-jewellery-shop', 'Which gold rate should a jewellery shop display?', 'jewellery-website', 'Spot vs MCX vs association rates; margin; showing both; labelling; examples.'],
    ['2026-12-16', 'gold-rate-api-caching-guide', 'Gold rate API caching: show live rates without wasting hits', 'integrations', 'Server cache patterns in PHP/WordPress/Node; stale fallback; numbers per cache time.'],
    ['2026-12-23', 'how-gold-rate-is-decided-in-india', 'How the gold rate is decided in India', 'rates-explained', 'Global price, USD/INR, import duty, MCX, bullion premium, festivals; table of factors.'],
    ['2026-12-30', 'bis-hallmark-huid-guide', 'BIS hallmark and HUID: how to check gold purity', 'pricing-gst', 'Hallmark parts, HUID, BIS CARE app, purity codes, buyer checklist.'],
    ['2027-01-06', 'gold-rate-on-shopify-store', 'How to show a live gold rate on a Shopify store', 'integrations', 'Custom Liquid widget, app proxy/back-end option, caching, design.'],
    ['2027-01-13', 'making-charges-explained', 'Gold making charges explained: %, per gram and wastage', 'pricing-gst', 'Types of making charges, typical ranges by design, how to compare shops.'],
    ['2027-01-20', 'mcx-gold-contract-expiry-rollover', 'MCX gold contract expiry and rollover: why rates jump', 'rates-explained', 'Contract months, rollover, how a rate API should handle it.'],
    ['2027-01-27', 'gold-rate-whatsapp-daily-message', 'Send the daily gold rate to customers on WhatsApp', 'jewellery-website', 'Morning rate message format, automation options, consent and opt-out.'],
    ['2027-02-03', 'platinum-rate-in-india', 'Platinum rate in India: how it is priced', 'silver-platinum', 'Purity 950, pricing, GST, how it differs from gold.'],
    ['2027-02-10', 'gold-rate-api-nodejs', 'Gold rate API in Node.js with caching', 'integrations', 'fetch + in-memory/Redis cache, Express endpoint, error handling.'],
    ['2027-02-17', 'gold-savings-scheme-rate-conversion', 'Converting gold savings scheme instalments to grams', 'jewellery-website', 'Using the day\'s rate, rounding, records, transparency.'],
    ['2027-02-24', 'gold-rate-api-security', 'Keeping your gold rate API key safe', 'gold-rate-api', 'Domain lock, server proxy for apps, regenerating keys, OWASP basics.'],
];
