# QA Checklist, 3D Asset Budget & End-to-End Demo Script

## 3D Scene & Performance Budget
- **Hero Subject:** Procedural Three.js stepped Gopuram silhouette + Kalasam finials + warm diya/sunrise lighting + restrained particle field (20–80 particles depending on device tier).
- **Draw Calls:** < 12 meshes, zero external heavy textures, no blocking scripts (`requestIdleCallback` lazy load).
- **Fallbacks:** Static SVG poster (`public/images/samples/hero-poster.svg`) renders immediately; WebGL-unavailable, `prefers-reduced-motion`, and the top-bar "Static Scene" toggle cleanly disable WebGL and GSAP ScrollTrigger.
- **Lifecycle:** Pauses `requestAnimationFrame` on `visibilitychange` and `IntersectionObserver` off-screen; disposes geometries, materials, and renderer on teardown.

## End-to-End Demo Script
1. Visit `/` — observe the 3D Gopuram hero, switch language to `தமிழ்` and back to `English`, and toggle `Static Scene`.
2. Visit `/temples` — search/filter temples, open a temple detail page, inspect verified timings and daily rituals.
3. Visit `/donations` — choose a campaign, click **Donate Now**.
4. Complete checkout (`/donate/{slug}`) — select a suggested or custom amount, fill donor details, acknowledge policies, and click **Continue to Payment**.
5. On `/checkout/{ref}/gateway` (local/testing), click **Simulate Confirmed Payment** — this dispatches a signed webhook through `WebhookProcessorService`, confirms the order, and generates a numbered PDF receipt (`TD-YYYY-XXXXXX`).
6. Download the PDF receipt and verify it in `/donor/dashboard` (sign in as `devotee@aalayasankalpa.local`).
7. Sign in as `finance@aalayasankalpa.local` -> `/admin/finance` -> reconcile the payment and export CSV, then verify the action in `/admin/audit-logs`.

## Known Limitations / Owner Sign-Off Required Before Live Launch
- Live payment gateway adapter (e.g. live Razorpay/Cashfree/PayU credentials & KYC) must be configured and tested in staging.
- Sample trust registration details, sample temples, and sample SVG illustrations must be replaced with legally verified organization data and licensed photography.
- Legal/CA review required before enabling `TEMPLE_TAX_EXEMPT_ELIGIBLE=true` (e.g. 80G).

