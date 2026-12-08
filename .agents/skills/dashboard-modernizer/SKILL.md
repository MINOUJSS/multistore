---
name: dashboard-modernizer
description: Modernize dashboard UI interfaces across Admin, Seller, and Supplier panels with glassmorphic cards, gradient stat avatars, dynamic hero banners, responsive charts, and high-contrast accessibility standards while preserving base brand colors and functional bindings.
---

# Dashboard Modernizer & UI Architect Skill

Use this skill when designing, upgrading, or modernizing dashboard interfaces across Multi-Store AI user panels (Seller, Supplier, Admin). It enforces state-of-the-art visual aesthetics, glassmorphism, gradient accents, fluid responsiveness, high-contrast text accessibility, and strict preservation of existing controller bindings and Chart.js DOM elements.

---

## 1. Core Architectural Layout & Visual Identity

Dashboards in Multi-Store AI are structured inside master layout templates (e.g., `layouts.users.dashboard.app`) using modular Blade components for sidebars, navbars, statistics cards, and chart panels.

### Brand Color Preservation Rules
- **Seller Panel Base Color**: `#a40c72` / `#be0681` (Plum / Rich Magenta).
- **Supplier Panel Base Color**: `#1e293b` / `#0f172a` (Slate / Navy Blue).
- **Admin Panel Base Color**: `#4f46e5` / `#3730a3` (Indigo / Dark Violet).
- **Rule**: Never overwrite or dilute the domain's primary identity color when modernizing sidebars or header components. Accent background colors should supplement the primary palette.

---

## 2. Component Design Tokens & Standard Layouts

### A. Ideal Hero Header Pattern (Dual-Column Glassmorphic KPI Header — Certified Standard)
For feature pages, service hubs, and modernized dashboard sections across Seller, Supplier, and Admin panels, use this **certified dual-column Hero Banner** (originating from `resources/views/users/sellers/services/index.blade.php`):

- **Left/Start Column (`col-lg-7`)**: High-contrast pill badge (`bg-white text-dark`), responsive title (`fs-3 fs-md-2 fw-bold text-white`), concise muted subtitle (`text-white-50`, `max-width: 580px`), and wrapped glassmorphic metric pills (`.stat-pill`).
- **Right/End Column (`col-lg-5`)**: Frosted glass KPI highlight card (`.hero-highlight-card`) with wrapping header (`d-flex flex-wrap align-items-center justify-content-between gap-2`), solid high-contrast CTA pill (`btn-light text-dark rounded-pill fw-bold`), bold monospaced KPI figure (`fs-2 fw-bolder font-monospace`), and short status footnote.

#### Domain Gradient Tokens for Hero Banners:
- **Seller**: `linear-gradient(135deg, #42042d 0%, #680847 48%, #8e0b62 100%)` (shadow: `0 10px 30px rgba(91, 7, 62, 0.22)`)
- **Supplier**: `linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #2563eb 100%)` (shadow: `0 10px 30px rgba(15, 23, 42, 0.22)`)
- **Admin**: `linear-gradient(135deg, #1e1b4b 0%, #312e81 48%, #4338ca 100%)` (shadow: `0 10px 30px rgba(79, 70, 229, 0.22)`)

#### Standard Blade Markup:
```blade
<div class="dashboard-hero-banner">
    <div class="row align-items-center position-relative" style="z-index: 2;">
        <div class="col-lg-7 mb-4 mb-lg-0">
            <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-white text-dark small fw-semibold mb-3">
                <i class="fa-solid fa-wand-magic-sparkles text-warning"></i>
                <span>{{ __('dashboard.section_badge') }}</span>
            </div>
            <h2 class="fw-bold mb-2 text-white fs-3 fs-md-2">{{ __('dashboard.section_title') }}</h2>
            <p class="text-white-50 mb-3 fs-6" style="max-width: 580px;">
                {{ __('dashboard.section_desc') }}
            </p>
            <div class="d-flex flex-wrap gap-2 pt-1">
                <span class="stat-pill text-white">
                    <i class="fa-solid fa-bolt text-warning"></i>
                    <span>{{ __('dashboard.metric_label') }} <strong>{{ number_format($count) }}</strong></span>
                </span>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="hero-highlight-card text-white">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                    <span class="text-white-50 small d-flex align-items-center gap-2">
                        <i class="fa-solid fa-wallet text-warning fs-6"></i>
                        {{ __('dashboard.highlight_label') }}
                    </span>
                    <a href="{{ route('domain.action') }}"
                        class="btn btn-sm btn-light rounded-pill px-3 py-1 fw-bold text-dark d-flex align-items-center gap-1 shadow-sm">
                        <i class="fa-solid fa-plus-circle text-primary"></i> {{ __('dashboard.cta_label') }}
                    </a>
                </div>
                <div class="fs-2 fw-bolder mb-1 font-monospace">
                    {{ number_format($primaryValue, 2) }} <span class="fs-6 fw-normal">{{ __('dashboard.unit') }}</span>
                </div>
                <p class="small text-white-50 mb-0">
                    <i class="fa-solid fa-circle-check text-success me-1"></i>
                    {{ __('dashboard.highlight_note') }}
                </p>
            </div>
        </div>
    </div>
</div>
```

#### Standard Hero Banner CSS (with Ambient Glow Orbs & Mobile/Tablet Breakpoints):
```css
.dashboard-hero-banner {
    background: var(--domain-gradient); /* Use domain gradient token */
    border-radius: 1.25rem;
    color: #ffffff;
    position: relative;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(15, 23, 42, 0.22);
    padding: 2.25rem 2rem;
    margin-bottom: 2rem;
}

.dashboard-hero-banner::before {
    content: '';
    position: absolute;
    width: 380px;
    height: 380px;
    background: radial-gradient(circle, rgba(255, 255, 255, 0.12) 0%, rgba(255, 255, 255, 0) 70%);
    top: -120px;
    left: -80px;
    border-radius: 50%;
    pointer-events: none;
}

.dashboard-hero-banner::after {
    content: '';
    position: absolute;
    width: 280px;
    height: 280px;
    background: radial-gradient(circle, rgba(255, 193, 7, 0.15) 0%, rgba(255, 255, 255, 0) 70%);
    bottom: -90px;
    right: -60px;
    border-radius: 50%;
    pointer-events: none;
}

.hero-highlight-card {
    background: rgba(255, 255, 255, 0.12);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border: 1px solid rgba(255, 255, 255, 0.25);
    border-radius: 1rem;
    padding: 1.25rem 1.5rem;
    transition: transform 0.25s ease, background 0.25s ease;
}

.hero-highlight-card:hover {
    transform: translateY(-2px);
    background: rgba(255, 255, 255, 0.16);
}

.stat-pill {
    background: rgba(255, 255, 255, 0.12);
    backdrop-filter: blur(6px);
    border: 1px solid rgba(255, 255, 255, 0.22);
    border-radius: 50rem;
    padding: 0.5rem 1.15rem;
    font-size: 0.9rem;
    display: inline-flex;
    align-items: center;
    gap: 0.55rem;
}

@media (max-width: 991.98px) {
    .dashboard-hero-banner {
        padding: 1.75rem 1.5rem;
    }
}

@media (max-width: 767.98px) {
    .dashboard-hero-banner {
        padding: 1.35rem 1.15rem;
        border-radius: 1rem;
        margin-bottom: 1.5rem;
    }

    .stat-pill {
        width: 100%;
        font-size: 0.82rem;
        padding: 0.45rem 0.85rem;
        justify-content: flex-start;
    }

    .hero-highlight-card {
        padding: 1rem 1.15rem;
    }
}
```

> **Note**: For simpler welcome banners without a right-side KPI card, a compact single-column hero with `btn-warning text-dark fw-bold` and `btn-outline-light text-white fw-bold border-2` action buttons may also be used.

### B. Modern Statistics Cards (Daily, Weekly, Monthly)
Stat cards use `border-0`, `shadow-sm`, `rounded-4` (18px), soft HSL icon wrappers (`44px x 44px`), and subtle hover lift animations:

```blade
<div class="card border-0 shadow-sm rounded-4 h-100 bg-white dashboard-stat-card">
    <div class="card-body p-3">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <span class="stat-icon-wrapper bg-indigo-subtle text-indigo">
                <i class="fa-solid fa-cart-arrow-down fa-lg"></i>
            </span>
            <span class="badge bg-indigo-subtle text-indigo px-2.5 py-1 rounded-pill fw-semibold small">اليوم</span>
        </div>
        <h6 class="text-muted fw-semibold small mb-1">طلبات اليوم</h6>
        <h3 class="fw-bold mb-0 text-dark">{{ $count }}</h3>
    </div>
</div>
```

#### Palette Utility Tokens:
- **Indigo**: `bg-indigo-subtle` (`rgba(79, 70, 229, 0.08)`), `text-indigo` (`#4f46e5`).
- **Emerald**: `bg-emerald-subtle` (`rgba(16, 185, 129, 0.08)`), `text-emerald` (`#10b981`).
- **Rose**: `bg-rose-subtle` (`rgba(244, 63, 94, 0.08)`), `text-rose` (`#f43f5e`).
- **Amber**: `bg-amber-subtle` (`rgba(245, 158, 11, 0.08)`), `text-amber` (`#f59e0b`).

```css
.dashboard-stat-card {
    transition: transform 0.25s ease, box-shadow 0.25s ease;
}
.dashboard-stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 25px rgba(0, 0, 0, 0.07) !important;
}
.stat-icon-wrapper {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
```

### C. Glassmorphism & Beta Support Section
Collapsible support banners (`#betaSupport`) must feature soft translucent backdrops, direct contact pills, and glass badges:

```blade
<div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
    <div class="card-header bg-warning bg-opacity-15 border-0 py-3 px-4 d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-2 text-dark">
            <i class="fas fa-flask text-warning fs-5"></i>
            <strong class="fs-6">منصة Dzora في المرحلة التجريبية</strong>
        </div>
        <button class="btn btn-sm btn-light border-0 shadow-sm rounded-circle p-2" type="button" data-bs-toggle="collapse" data-bs-target="#betaSupport">
            <i class="fas fa-chevron-down"></i>
        </button>
    </div>
    <div class="collapse show" id="betaSupport">
        <div class="card-body p-4">
            <!-- Contact Action Pills -->
            <div class="row g-3">
                <div class="col-lg-4 col-md-6">
                    <div class="border border-light-subtle rounded-3 p-3 h-100 text-center bg-light bg-opacity-50">
                        <div class="fs-3 mb-1">📞</div>
                        <h6 class="fw-bold mb-1">الهاتف</h6>
                        <div class="fw-bold text-dark mb-3 dir-ltr">0672816709</div>
                        <a href="tel:672816709" class="btn btn-primary btn-sm w-100 rounded-2 fw-semibold">اتصال مباشر</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
```

---

## 3. Sidebar Modernization Protocol

When upgrading domain sidebars:

1. **Logo & Profile Box**:
   - Encapsulate store logo inside `.logo-avatar-wrapper` with a 50% border radius, 8px blur backdrop, and verification checkmark badge (`.verified-badge`) for approved accounts.
   - Display tenant ID or username inside a glass pill badge (`.user-tenant-badge`).
2. **Store Action Button ("الإنتقال إلى المتجر")**:
   - Style with `.store-visit-btn`: `background: linear-gradient(135deg, rgba(255,255,255,0.22), rgba(255,255,255,0.1)); backdrop-filter: blur(10px); border-radius: 12px;`.
3. **Menu Links & Active Route Highlights**:
   - Round menu items (`10px`).
   - Use `request()->routeIs('domain.*')` to dynamically apply `.active` states with solid white indicator borders and elevated background.
   - Preserve all dropdown submenus (`.sub-btn`, `.sub-menu`, `.sub-item`).

---

## 4. Color Contrast & Accessibility Protocols

To ensure WCAG AAA compliance across dark and light dashboard backgrounds:

1. **Dark Gradient Hero Banners**:
   - Primary action buttons: `btn-warning text-dark fw-bold` or `btn-light text-dark fw-bold` (solid light/yellow background with dark text).
   - Secondary action buttons: `btn-outline-light text-white fw-bold border-2` (solid white outline & clear white text).
   - Top pill badges: Use `bg-white text-dark` (or `bg-white bg-opacity-10 border border-white border-opacity-15 text-white`) — **NEVER** use undefined Bootstrap classes like `bg-opacity-20` paired with `text-white`, because Bootstrap 5 falls back to solid `#ffffff` and makes white text invisible.
   - **Prohibited**: Do NOT use translucent `btn-light bg-opacity-10 text-white` without solid borders, as it causes text contrast failure.
2. **Light Background Cards**:
   - Use dark text (`#1e293b` or `text-dark`) with muted subtitles (`text-muted small`).

---

## 5. Safe UI Styling & DOM Preservation Rules

1. **Chart Bindings**:
   - Never remove or rename Chart canvas IDs (`#ordersChart`, `#statusChart`, `#visitorsChart`) or time filter select IDs (`#timeRange`, `#visitorsTimeRange`).
   - Ensure canvas containers maintain explicit minimum height (`min-height: 260px; position: relative;`).
2. **Modal & JS Bindings**:
   - Preserve all data attributes (`data-bs-toggle`, `data-bs-target`, `data-id`).
