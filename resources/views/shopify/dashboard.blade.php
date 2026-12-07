@extends('layouts.shopify')

@section('title', 'SocialvireDashboard - ' . $shop)
@section('header_title', 'Dashboard')
@section('header_subtitle', 'Store overview, social engagement, and storefront feature controls')

@section('header_actions')
<div class="sn-dashboard-header-actions">
    <div class="sn-dashboard-header-row">
        <span id="wishlist-status-badge" class="sn-embed-status" aria-live="polite">
            Checking Wishlist status...
        </span>

        <button
            type="button"
            id="wishlist-setup-btn"
            data-url="{{ route('shopify.wishlist.setup') }}"
            data-status-url="{{ route('shopify.wishlist.status') }}"
            class="btn btn-secondary btn-sm sn-wishlist-setup-btn">
            <span>Setup Wishlist</span>
        </button>

        <a href="{{ route('shopify.social-links.index') }}" class="btn btn-primary btn-sm">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <line x1="12" y1="5" x2="12" y2="19" />
                <line x1="5" y1="12" x2="19" y2="12" />
            </svg>
            <span>Social Link</span>
        </a>
    </div>

    <div class="sn-dashboard-header-row sn-dashboard-header-row-secondary">
        <button
            type="button"
            class="btn btn-secondary btn-sm"
            data-embed-enable
            data-url="{{ route('shopify.social-links.activate-embed', array_filter([
                    'shop' => $shop,
                    'host' => request('host') ?? session('shopify_host'),
                ])) }}"
            hidden>
            Enable Storefront Widget
        </button>

        <span data-embed-status-badge class="sn-embed-status" aria-live="polite">
            Checking storefront status...
        </span>
    </div>
</div>
@endsection

@section('content')
<!-- Scoped Polaris-inspired Design Styles for Dashboard -->
<style>
    /* Hide developer-facing Live & Authenticated badge on Dashboard */
    .top-actions .badge-live {
        display: none !important;
    }

    .sn-dash-wrap {
        display: flex;
        flex-direction: column;
        gap: 1rem;
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
    }

    .sn-dash-wrap > * {
        min-width: 0;
        max-width: 100%;
    }

    .sn-dashboard-header-actions {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 8px;
        width: 100%;
        max-width: 100%;
        margin-left: auto;
        box-sizing: border-box;
    }

    .sn-dashboard-header-row {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 8px;
        width: 100%;
        min-height: 32px;
    }

    .sn-dashboard-header-row .btn,
    .sn-dashboard-header-row .sn-embed-status {
        flex: 0 0 auto;
        max-width: 100%;
        box-sizing: border-box;
    }

    .sn-dashboard-header-row-secondary .btn {
        padding: 0.4rem 0.75rem;
        font-size: 0.8125rem;
    }

    .sn-wishlist-setup-btn {
        color: #ffffff !important;
        background: #168A32 !important;
        border: 1px solid #168A32 !important;
    }

    .sn-wishlist-setup-btn:hover {
        background: #117027 !important;
        border-color: #117027 !important;
    }

    .sn-wishlist-setup-btn:disabled {
        opacity: 0.65;
        cursor: not-allowed;
    }

    [hidden] {
        display: none !important;
    }

    .sn-embed-status {
        display: inline-flex;
        align-items: center;
        padding: .3rem .65rem;
        border-radius: 999px;
        border: 1px solid #d1d5db;
        background: #f9fafb;
        color: #4b5563;
        font-size: .75rem;
        font-weight: 700;
    }

    .sn-embed-status.is-active {
        color: #065f46;
        background: #ecfdf5;
        border-color: #a7f3d0;
    }

    .sn-embed-status.is-inactive {
        color: #92400e;
        background: #fffbeb;
        border-color: #fde68a;
    }

    .sn-embed-warning {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1rem 1.125rem;
        border: 1.5px solid #f43f5e;
        border-left: 6px solid #be123c;
        border-radius: 8px;
        background: #fff1f2;
        /* Soft Rose Tint */
        color: #881337;
        /* Deep Crimson Text (High Contrast) */
        box-sizing: border-box;
    }

    .sn-embed-warning p {
        margin: .2rem 0 0;
        font-size: .8rem;
        color: #92400e;
    }

    .sn-card {
        background: #ffffff;
        border: 1px solid #e1e3e5;
        border-radius: 8px;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
        box-sizing: border-box;
    }

    .sn-metric-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 0.75rem;
    }

    .sn-metric-card {
        padding: 0.625rem 0.75rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.35rem;
        min-height: 44px;
        white-space: nowrap;
        overflow: hidden;
        box-sizing: border-box;
        min-width: 0;
    }

    .sn-metric-label {
        font-size: 0.6875rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        color: #5c5f62;
        margin: 0;
        flex-shrink: 0;
    }

    .sn-metric-body {
        display: flex;
        align-items: center;
        gap: 0.3rem;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        flex-shrink: 0;
        min-width: 0;
    }

    .sn-metric-val {
        font-size: 1rem;
        font-weight: 700;
        color: #202223;
        line-height: 1;
    }

    .sn-metric-sub {
        font-size: 0.75rem;
        color: #000000;
        white-space: nowrap;
    }

    .sn-nav-icon-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 20px;
        height: 20px;
        border-radius: 4px;
        color: var(--primary, #4f46e5);
        background: #f1f2f4;
        text-decoration: none;
        transition: all 0.15s ease;
        flex-shrink: 0;
    }

    .sn-nav-icon-link:hover {
        background: #eef2ff;
        color: #3730a3;
    }

    .sn-features-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 0.75rem;
    }

    .sn-feature-card {
        padding: 1rem 1.125rem;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-width: 0;
    }

    .sn-feature-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        flex-wrap: wrap;
        margin-bottom: 0.5rem;
    }

    .sn-feature-title {
        font-size: 0.875rem;
        font-weight: 700;
        color: #202223;
        margin: 0;
    }

    .sn-badge-on {
        font-size: 0.6875rem;
        font-weight: 600;
        color: #007f5f;
        background: #e4f8ed;
        padding: 0.15rem 0.5rem;
        border-radius: 4px;
        white-space: nowrap;
    }

    .sn-badge-off {
        font-size: 0.6875rem;
        font-weight: 600;
        color: #000000;
        background: #f1f2f4;
        padding: 0.15rem 0.5rem;
        border-radius: 4px;
        white-space: nowrap;
    }

    .sn-feature-desc {
        font-size: 0.75rem;
        color: #000000;
        line-height: 1.4;
        margin: 0 0 0.75rem 0;
        flex: 1;
    }

    .sn-feature-link {
        font-size: 0.75rem;
        font-weight: 600;
        color: var(--primary, #4f46e5);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
    }

    .sn-feature-link:hover {
        text-decoration: underline;
    }

    .sn-filter-bar {
        padding: 0.75rem 1rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.75rem;
        border-bottom: 1px solid #f1f2f4;
    }

    .sn-seg-control {
        display: inline-flex;
        background: #f1f2f4;
        padding: 2px;
        border-radius: 6px;
        max-width: 100%;
        box-sizing: border-box;
    }

    .sn-seg-btn {
        padding: 0.25rem 0.65rem;
        font-size: 0.75rem;
        font-weight: 600;
        border: none;
        background: transparent;
        color: #5c5f62;
        border-radius: 4px;
        cursor: pointer;
        transition: all 0.15s ease;
        white-space: nowrap;
    }

    .sn-seg-btn.active {
        background: #ffffff;
        color: #202223;
        font-weight: 700;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.08);
    }

    .sn-date-btn {
        padding: 0.25rem 0.55rem;
        font-size: 0.75rem;
        font-weight: 600;
        border: 1px solid #e1e3e5;
        background: #ffffff;
        color: #5c5f62;
        border-radius: 4px;
        cursor: pointer;
        transition: all 0.15s ease;
        white-space: nowrap;
    }

    .sn-date-btn.active {
        border-color: var(--primary, #4f46e5);
        background: #eef2ff;
        color: var(--primary, #4f46e5);
        font-weight: 700;
    }

    .sn-charts-grid {
        display: grid;
        grid-template-columns: 3fr 2fr;
        gap: 0.75rem;
    }

    .sn-charts-grid > * {
        min-width: 0;
        max-width: 100%;
    }

    .sn-chart-card {
        padding: 1rem 1.125rem;
    }

    .sn-chart-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        flex-wrap: wrap;
        margin-bottom: 0.75rem;
    }

    .sn-chart-title {
        font-size: 0.875rem;
        font-weight: 700;
        color: #202223;
        margin: 0;
    }

    .sn-chart-sub {
        font-size: 0.75rem;
        color: #000000;
        margin: 0.1rem 0 0 0;
    }

    .sn-table-card {
        padding: 0.875rem 1rem;
    }

    .sn-table-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        flex-wrap: wrap;
        margin-bottom: 0.75rem;
    }

    .sn-table-scroll {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        width: 100%;
    }

    .sn-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.8125rem;
        text-align: left;
    }

    .sn-table th {
        padding: 0.5rem 0.5rem 0.5rem 0;
        font-size: 0.6875rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #000000;
        border-bottom: 1px solid #e1e3e5;
        white-space: nowrap;
    }

    .sn-table td {
        padding: 0.625rem 0.5rem 0.625rem 0;
        border-bottom: 1px solid #f1f2f4;
        color: #202223;
        vertical-align: middle;
    }

    .sn-table tr:last-child td {
        border-bottom: none;
    }

    /* Tablet Breakpoint */
    @media (max-width: 1024px) {
        .sn-metric-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .sn-features-grid {
            grid-template-columns: 1fr;
        }

        .sn-charts-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 900px) {
        .sn-dashboard-header-actions {
            align-items: flex-start;
        }

        .sn-dashboard-header-row {
            justify-content: flex-start;
        }
    }

    /* Mobile Breakpoint */
    @media (max-width: 768px) {
        .sn-table {
            min-width: 600px;
        }
    }

    @media (max-width: 640px) {
        .sn-dash-wrap {
            gap: 0.75rem;
        }

        /* Make Dashboard header non-sticky on mobile only */
        header:has(.sn-dashboard-header-actions),
        .topbar:has(.sn-dashboard-header-actions),
        .top-header:has(.sn-dashboard-header-actions),
        .page-header:has(.sn-dashboard-header-actions),
        .app-header:has(.sn-dashboard-header-actions),
        .header:has(.sn-dashboard-header-actions),
        *:has(> .top-actions .sn-dashboard-header-actions),
        *:has(> * > .top-actions .sn-dashboard-header-actions) {
            position: static !important;
            top: auto !important;
        }

        /* Normal responsive buttons & badges on mobile */
        .sn-dashboard-header-actions {
            flex-direction: column;
            align-items: flex-start;
            gap: 6px;
            width: 100%;
            margin-left: 0;
        }

        .sn-dashboard-header-row {
            width: 100%;
            flex-wrap: wrap;
            justify-content: flex-start;
            gap: 6px;
        }

        .sn-dashboard-header-row .btn,
        .sn-dashboard-header-row .sn-embed-status {
            width: auto;
            height: auto;
            white-space: normal;
        }

        /* Hide Setup Wishlist button on mobile */
        #wishlist-setup-btn {
            display: none !important;
        }

        .sn-embed-warning {
            align-items: flex-start;
            flex-direction: column;
            padding: 0.875rem 1rem;
            gap: 0.75rem;
        }

        .sn-embed-warning .btn {
            width: 100%;
            justify-content: center;
        }

        .sn-plan-banner {
            padding: 12px !important;
            gap: 10px !important;
        }

        .sn-plan-banner-btn {
            width: 100%;
            text-align: center;
            justify-content: center;
        }

        .sn-metric-grid {
            grid-template-columns: 1fr;
            gap: 0.5rem;
        }

        .sn-metric-card {
            padding: 0.65rem 0.85rem;
        }

        .sn-metric-card #sn-top-platform-name {
            max-width: 120px !important;
        }

        .sn-feature-card {
            padding: 0.875rem 1rem;
        }

        .sn-filter-bar {
            flex-direction: column;
            align-items: stretch;
            padding: 0.75rem;
            gap: 0.65rem;
        }

        .sn-filter-left,
        .sn-filter-right {
            width: 100%;
            flex-direction: column;
            align-items: stretch !important;
            gap: 0.5rem !important;
        }

        .sn-seg-control {
            width: 100%;
            display: flex;
        }

        .sn-seg-btn {
            flex: 1 1 0;
            text-align: center;
            padding: 0.35rem 0.4rem;
            font-size: 0.72rem;
        }

        #sn-date-range-pills {
            width: 100%;
            display: flex !important;
            flex-wrap: wrap;
        }

        .sn-date-btn {
            flex: 1 1 auto;
            text-align: center;
            padding: 0.35rem 0.45rem;
        }

        #sn-custom-date-box {
            width: 100%;
            flex-wrap: wrap;
            margin-left: 0 !important;
            gap: 0.4rem !important;
        }

        #sn-custom-date-box input[type="date"] {
            flex: 1 1 120px;
            min-width: 0;
            box-sizing: border-box;
        }

        #sn-apply-custom-date {
            width: 100%;
            padding: 0.35rem 0.6rem !important;
        }

        #sn-range-label {
            margin-left: 0 !important;
        }

        .sn-charts-pad {
            padding: 0.75rem !important;
        }

        .sn-chart-box {
            padding: 0.75rem !important;
        }

        .sn-table-card {
            padding: 0.75rem;
        }

        /* Mobile Accordion / Dropdown Table for Link Performance */
        .sn-table-scroll {
            overflow-x: visible;
        }

        .sn-table {
            min-width: 0 !important;
            width: 100%;
            display: block;
        }

        .sn-table thead {
            display: none;
        }

        .sn-table tbody {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            width: 100%;
        }

        .sn-table tr.sn-perf-row {
            display: block;
            border: 1px solid #e1e3e5;
            border-radius: 8px;
            background: #ffffff;
            overflow: hidden;
        }

        /* Dropdown Header (Link Name + Icon + Chevron) */
        .sn-table tr.sn-perf-row td:first-child {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.65rem 2.25rem 0.65rem 0.75rem;
            border-bottom: none;
            cursor: pointer;
            position: relative;
            user-select: none;
            -webkit-tap-highlight-color: transparent;
        }

        .sn-table tr.sn-perf-row td:first-child::after {
            content: "";
            position: absolute;
            right: 0.85rem;
            top: 50%;
            width: 7px;
            height: 7px;
            border-right: 2px solid #5c5f62;
            border-bottom: 2px solid #5c5f62;
            transform: translateY(-65%) rotate(45deg);
            transition: transform 0.2s ease;
        }

        .sn-table tr.sn-perf-row.is-open td:first-child::after {
            transform: translateY(-35%) rotate(-135deg);
        }

        /* Dropdown Body (Hidden by default) */
        .sn-table tr.sn-perf-row td:not(:first-child) {
            display: none;
            align-items: center;
            justify-content: space-between;
            padding: 0.5rem 0.75rem;
            border-top: 1px solid #f1f2f4;
            border-bottom: none;
            background: #f9fafb;
            text-align: right !important;
        }

        .sn-table tr.sn-perf-row.is-open td:not(:first-child) {
            display: flex;
        }

        /* Row Labels inside Dropdown */
        .sn-table tr.sn-perf-row td:not(:first-child)::before {
            font-size: 0.6875rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #5c5f62;
            text-align: left;
            margin-right: 0.75rem;
        }

        .sn-table tr.sn-perf-row td:nth-child(2)::before { content: "Platform"; }
        .sn-table tr.sn-perf-row td:nth-child(3)::before { content: "Status"; }
        .sn-table tr.sn-perf-row td:nth-child(4)::before { content: "Total Clicks"; }
        .sn-table tr.sn-perf-row td:nth-child(5)::before { content: "This Week"; }
        .sn-table tr.sn-perf-row td:nth-child(6)::before { content: "Last Click"; }
    }
</style>

<div class="sn-dash-wrap">
    <div id="sn-embed-warning" class="sn-embed-warning" hidden>
        <div>
            <strong>Your storefront widget is not enabled.</strong>
            <p>Social icons may not appear on your online store. Enable the Socialvire app embed and save your published theme.</p>
        </div>
        <button type="button" class="btn btn-secondary btn-sm" data-embed-enable
            data-url="{{ route('shopify.social-links.activate-embed', array_filter([
                    'shop' => $shop,
                    'host' => request('host') ?? session('shopify_host'),
                ])) }}">
            Enable Storefront Widget
        </button>
    </div>

    @php
    $displayPlanName = $activeSubscription?->plan?->name
    ?? $currentPlan?->name
    ?? $effectivePlan?->name
    ?? $store->plan_name
    ?? 'Free Plan';
    $isSubActive = $hasActiveSubscription || (!empty($activeSubscription) && $activeSubscription->isActive());
    $isUnlimitedLinks = $isPro || ($creationStatus['limit'] ?? null) === null;
    @endphp

    @if(!$isSubActive)
    <div class="sn-plan-banner" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px 16px; display: flex; align-items: center; justify-content: space-between; gap: 16px; margin-bottom: 0.5rem; flex-wrap: wrap;">
        <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
            <span style="display: inline-flex; align-items: center; gap: 6px; background: #e0f2fe; color: #0369a1; font-size: 0.75rem; font-weight: 700; padding: 3px 10px; border-radius: 9999px;">
                Activate Your Socialvire Free Plan
            </span>
            <span style="font-size: 0.875rem; color: #374151;">
                @if($isUnlimitedLinks)
                Unlimited Social Links, Custom Themes & Floating CTA, Full Features Enabled.
                @else
                Social Links: <strong>{{ $totalLinks }} of {{ $creationStatus['limit'] ?? 2 }}</strong> used.Confirm your free subscription through Shopify to activate your plan.
                @endif
            </span>
        </div>
        <a href="{{ route('shopify.plans.index', array_filter(['shop' => $shop, 'host' => $host])) }}" class="btn btn-primary btn-sm sn-plan-banner-btn" style="flex-shrink: 0;">
            Activate Free Plan
        </a>
    </div>
    @endif


    <!-- 1. Store Overview Metric Cards (Single-Line Content) -->
    <div class="sn-metric-grid">
        <!-- Metric 1: Configured Social Links -->
        <div class="sn-card sn-metric-card">
            <span class="sn-metric-label">Social Links</span>
            <div class="sn-metric-body">
                <span class="sn-metric-val">{{ $activeLinks }}</span>
                <span class="sn-metric-sub">/ {{ $totalLinks }}</span>
                <a href="{{ route('shopify.social-links.index') }}" class="sn-nav-icon-link" title="Manage links" aria-label="Manage links">
                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <polyline points="9 18 15 12 9 6" />
                    </svg>
                </a>
            </div>
        </div>

        <!-- Metric 2: Total Shopper Clicks -->
        <div class="sn-card sn-metric-card">
            <span class="sn-metric-label">Total Clicks</span>
            <div class="sn-metric-body">
                <span class="sn-metric-val" id="sn-total-clicks">{{ number_format($analyticsData['summary']['total_clicks']) }}</span>
                <span class="sn-metric-sub" id="sn-breakdown-clicks">({{ $analyticsData['summary']['social_links_clicks'] }} dock)</span>
            </div>
        </div>

        <!-- Metric 3: Today's Clicks & Weekly Total -->
        <div class="sn-card sn-metric-card">
            <span class="sn-metric-label">Clicks Today</span>
            <div class="sn-metric-body">
                <span class="sn-metric-val" id="sn-today-clicks">{{ number_format($analyticsData['summary']['clicks_today']) }}</span>
                <span class="sn-metric-sub">(<span id="sn-week-clicks">{{ number_format($analyticsData['summary']['clicks_this_week']) }}</span> wk)</span>
            </div>
        </div>

        <!-- Metric 4: Top Platform -->
        <div class="sn-card sn-metric-card">
            <span class="sn-metric-label">Top Platform</span>
            <div class="sn-metric-body">
                <span id="sn-top-platform-badge" style="width: 18px; height: 18px; border-radius: 4px; background: {{ $analyticsData['summary']['top_platform_color'] ?? '#f1f2f4' }}; color: #ffffff; display: inline-flex; align-items: center; justify-content: center; overflow: hidden; flex-shrink: 0;">
                    @if(!empty($analyticsData['summary']['top_platform_icon']))
                    {!! $analyticsData['summary']['top_platform_icon'] !!}
                    @else
                    <span style="font-weight: 700; font-size: 0.625rem; color: #5c5f62;">—</span>
                    @endif
                </span>
                <strong id="sn-top-platform-name" style="font-size: 0.8125rem; font-weight: 700; color: #202223; max-width: 65px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $analyticsData['summary']['top_platform_name'] ?? 'None yet' }}</strong>
                <span class="sn-metric-sub" id="sn-top-platform-clicks">
                    @if($analyticsData['summary']['top_platform'])
                    ({{ number_format($analyticsData['summary']['top_platform_clicks']) }})
                    @endif
                </span>
            </div>
        </div>
    </div>

    <!-- 2. Storefront Features Status & Quick Shortcuts -->
    <div class="sn-features-grid">
        <!-- Feature 1: Floating Social Dock -->
        <div class="sn-card sn-feature-card">
            <div>
                <div class="sn-feature-head">
                    <h3 class="sn-feature-title">Floating Social Dock</h3>
                    <span class="sn-badge-off" data-embed-status-label>Checking Shopify status...</span>
                </div>
                <p class="sn-feature-desc">
                    Floating dock displayed on storefront. Position: <strong>{{ ucfirst(str_replace('_', ' ', $settings->position)) }}</strong> ({{ ucfirst($settings->icon_size) }} icons).
                </p>
            </div>
            <div>
                <a href="{{ route('shopify.settings.index') }}" class="sn-feature-link">Configure dock settings &rarr;</a>
            </div>
        </div>

        <!-- Feature 2: Product Page Sharing -->
        <div class="sn-card sn-feature-card">
            <div>
                <div class="sn-feature-head">
                    <h3 class="sn-feature-title">Product Sharing</h3>
                    @if($settings->product_share_enabled ?? true)
                    <span class="sn-badge-on">Active</span>
                    @else
                    <span class="sn-badge-off">Off</span>
                    @endif
                </div>
                <p class="sn-feature-desc">
                    Native share buttons allowing shoppers to share product URLs directly to WhatsApp, Facebook, X, and Pinterest.
                </p>
            </div>
            <div>
                <a href="{{ route('shopify.settings.index') }}" class="sn-feature-link">Customize buttons &rarr;</a>
            </div>
        </div>

        <!-- Feature 3: Supported Social Networks -->
        <div class="sn-card sn-feature-card">
            <div>
                <div class="sn-feature-head">
                    <h3 class="sn-feature-title">Connected Platforms</h3>
                    <span class="sn-badge-on">{{ $totalLinks }} Connected</span>
                </div>
                <p class="sn-feature-desc">
                    Connect Instagram, WhatsApp, Facebook, TikTok, YouTube, X, Pinterest, LinkedIn, Threads, and more.
                </p>
            </div>
            <div>
                <a href="{{ route('shopify.social-links.create') }}" class="sn-feature-link">Add another platform &rarr;</a>
            </div>
        </div>
    </div>

    <!-- 3. Social Link Click Analytics Section -->
    <div id="sn-analytics-section" class="sn-card" style="padding: 0; overflow: hidden;">
        <!-- Filter Bar -->
        <div class="sn-filter-bar">
            <div class="sn-filter-left" style="display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap;">
                <span style="font-size: 0.8125rem; font-weight: 700; color: #202223;">Click Analytics</span>
                <!-- Event Type Tabs -->
                <div class="sn-seg-control" id="sn-event-type-tabs">
                    <button type="button" class="sn-seg-btn sn-filter-btn active" data-type="all">All Clicks</button>
                    <button type="button" class="sn-seg-btn sn-filter-btn" data-type="social_links">Social Links</button>
                    <button type="button" class="sn-seg-btn sn-filter-btn" data-type="product_shares">Product Shares</button>
                </div>
            </div>

            <!-- Date Range Filters -->
            <div class="sn-filter-right" style="display: flex; align-items: center; gap: 0.4rem; flex-wrap: wrap;">
                <div id="sn-date-range-pills" style="display: inline-flex; gap: 0.25rem;">
                    <button type="button" class="sn-date-btn active" data-range="last_7_days">7 Days</button>
                    <button type="button" class="sn-date-btn" data-range="last_30_days">30 Days</button>
                    <button type="button" class="sn-date-btn" data-range="last_90_days">90 Days</button>
                    <button type="button" class="sn-date-btn" data-range="custom">Custom</button>
                </div>

                <!-- Custom Date Inputs -->
                <div id="sn-custom-date-box" style="display: none; align-items: center; gap: 0.35rem; margin-left: 0.25rem;">
                    <input type="date" id="sn-start-date" value="{{ $analyticsData['filter']['start_date'] }}" style="padding: 0.2rem 0.4rem; font-size: 0.75rem; border: 1px solid #e1e3e5; border-radius: 4px;">
                    <span style="font-size: 0.75rem; color:  #000000;">to</span>
                    <input type="date" id="sn-end-date" value="{{ $analyticsData['filter']['end_date'] }}" style="padding: 0.2rem 0.4rem; font-size: 0.75rem; border: 1px solid #e1e3e5; border-radius: 4px;">
                    <button type="button" id="sn-apply-custom-date" class="btn btn-secondary btn-sm" style="padding: 0.2rem 0.5rem; font-size: 0.75rem;">Apply</button>
                </div>

                <div style="font-size: 0.6875rem; color:  #000000; margin-left: 0.25rem;" id="sn-range-label">
                    <span id="sn-range-dates">{{ $analyticsData['filter']['start_date'] }} &ndash; {{ $analyticsData['filter']['end_date'] }}</span>
                </div>
            </div>
        </div>

        <!-- Charts Container -->
        <div class="sn-charts-pad" style="padding: 1rem 1.125rem;">
            <div class="sn-charts-grid">
                <!-- Weekly Clicks Bar Chart -->
                <div class="sn-chart-box" style="border: 1px solid #f1f2f4; border-radius: 6px; padding: 0.875rem 1rem;">
                    <div class="sn-chart-head">
                        <div>
                            <h4 class="sn-chart-title">Weekly Clicks</h4>
                            <p class="sn-chart-sub" id="sn-week-range-text">{{ $analyticsData['weekly_chart']['week_range'] }}</p>
                        </div>
                        <span style="font-size: 0.6875rem; font-weight: 600; color: #4f46e5; background: #eef2ff; padding: 0.15rem 0.45rem; border-radius: 4px;" id="sn-week-total-pill">
                            {{ $analyticsData['weekly_chart']['total_week_clicks'] }} clicks this week
                        </span>
                    </div>
                    <div style="position: relative; height: 190px;" id="sn-weekly-chart-wrapper">
                        <canvas id="sn-weekly-chart"></canvas>
                        <div id="sn-weekly-empty-state" style="{{ $analyticsData['weekly_chart']['has_data'] ? 'display: none;' : 'display: flex;' }} position: absolute; inset: 0; align-items: center; justify-content: center; flex-direction: column; background: rgba(255,255,255,0.92); text-align: center;">
                            <div style="font-size: 0.8125rem; font-weight: 600; color: #202223;">No clicks recorded this week</div>
                            <div style="font-size: 0.75rem; color:  #000000; margin-top: 0.2rem;">Daily counts update automatically as visitors interact with your links.</div>
                        </div>
                    </div>
                </div>

                <!-- Platform Distribution Doughnut Chart -->
                <div class="sn-chart-box" style="border: 1px solid #f1f2f4; border-radius: 6px; padding: 0.875rem 1rem;">
                    <div class="sn-chart-head">
                        <div>
                            <h4 class="sn-chart-title">Clicks by Platform</h4>
                            <p class="sn-chart-sub">
                                Top: <strong id="sn-top-platform-name">{{ $analyticsData['summary']['top_platform_name'] ?? 'None yet' }}</strong>
                                <span id="sn-top-platform-clicks" style="color:  #000000;">
                                    @if($analyticsData['summary']['top_platform'])
                                    ({{ number_format($analyticsData['summary']['top_platform_clicks']) }} clicks)
                                    @endif
                                </span>
                            </p>
                        </div>
                        <span id="sn-top-platform-badge" style="width: 24px; height: 24px; border-radius: 6px; background: {{ $analyticsData['summary']['top_platform_color'] ?? '#f1f2f4' }}; color: #ffffff; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                            @if(!empty($analyticsData['summary']['top_platform_icon']))
                            {!! $analyticsData['summary']['top_platform_icon'] !!}
                            @else
                            <span style="font-weight: 700; font-size: 0.6875rem; color: #5c5f62;">—</span>
                            @endif
                        </span>
                    </div>
                    <div style="position: relative; height: 190px;" id="sn-platform-chart-wrapper">
                        <canvas id="sn-platform-chart"></canvas>
                        <div id="sn-platform-empty-state" style="{{ $analyticsData['platform_chart']['has_data'] ? 'display: none;' : 'display: flex;' }} position: absolute; inset: 0; align-items: center; justify-content: center; flex-direction: column; background: rgba(255,255,255,0.92); text-align: center;">
                            <div style="font-size: 0.8125rem; font-weight: 600; color: #202223;">No platform clicks recorded</div>
                            <div style="font-size: 0.75rem; color:  #000000; margin-top: 0.2rem;">Data appears here once shoppers click your icons.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 4. Social Link Performance Table -->
    <div class="sn-card sn-table-card">
        <div class="sn-table-head">
            <div>
                <h3 style="font-size: 0.875rem; font-weight: 700; color: #202223; margin: 0;">Link Performance</h3>
                <p style="font-size: 0.75rem; color: #000000; margin: 0.15rem 0 0 0;">Click volume per configured social link</p>
            </div>
            <span style="font-size: 0.75rem; color:  #000000;" id="sn-table-count">{{ count($analyticsData['social_links']['links']) }} links tracked</span>
        </div>

        <div class="sn-table-scroll">
            <table class="sn-table">
                <thead>
                    <tr>
                        <th style="width: 35%;">Link</th>
                        <th style="width: 15%;">Platform</th>
                        <th style="width: 12%;">Status</th>
                        <th style="width: 12%; text-align: right;">Total Clicks</th>
                        <th style="width: 12%; text-align: right;">This Week</th>
                        <th style="width: 14%; text-align: right;">Last Click</th>
                    </tr>
                </thead>
                <tbody id="sn-performance-tbody">
                    @forelse($analyticsData['social_links']['links'] as $item)
                    <tr class="sn-perf-row">
                        <td>
                            <div style="display: flex; align-items: center; gap: 0.5rem;">
                                <div style="width: 26px; height: 26px; border-radius: 6px; background: {{ $item['brand_color'] }}; color: #ffffff; display: flex; align-items: center; justify-content: center; flex-shrink: 0; overflow: hidden;">
                                    {!! $item['icon_html'] ?? $item['icon_svg'] !!}
                                </div>
                                <div>
                                    <div style="font-weight: 600; color: #202223; font-size: 0.8125rem;">
                                        {{ $item['label'] }}
                                    </div>
                                    @if(!empty($item['url']))
                                    <div style="font-size: 0.6875rem; color:  #000000; max-width: 220px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                        {{ $item['url'] }}
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>
                            <span style="text-transform: capitalize; font-size: 0.75rem; font-weight: 500;">{{ $item['platform_name'] }}</span>
                        </td>
                        <td>
                            @if($item['is_deleted'] ?? false)
                            <span class="sn-badge-off" style="color: #991b1b; background: #fef2f2;">Archived</span>
                            @elseif($item['is_active'])
                            <span class="sn-badge-on">Active</span>
                            @else
                            <span class="sn-badge-off">Inactive</span>
                            @endif
                        </td>
                        <td style="text-align: right; font-weight: 700;">
                            {{ number_format($item['total_clicks']) }}
                        </td>
                        <td style="text-align: right; color: {{ $item['week_clicks'] > 0 ? '#4f46e5' : ' #000000' }}; font-weight: {{ $item['week_clicks'] > 0 ? '700' : '500' }};">
                            {{ number_format($item['week_clicks']) }}
                        </td>
                        <td style="text-align: right; font-size: 0.75rem; color:  #000000;">
                            {{ $item['last_clicked_formatted'] }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="padding: 1.5rem; text-align: center; color:  #000000; font-size: 0.8125rem;">
                            No social links configured yet. Click "Add Social Link" above to start.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Chart.js 4.4.1 for Polaris-style analytics graphs -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

<script>
    (function() {
        // Initial server-rendered payload
        let initialData = @json($analyticsData);

        let state = {
            dateRange: initialData.filter.date_range || 'last_7_days',
            eventType: initialData.filter.event_type || 'all',
            startDate: initialData.filter.start_date || '',
            endDate: initialData.filter.end_date || '',
            loading: false
        };

        let weeklyChartInstance = null;
        let platformChartInstance = null;
        let pollTimer = null;

        function onVisibilityChange() {
            if (!document.hidden && !state.loading) {
                fetchAnalytics(true);
            }
        }

        function onWindowFocus() {
            if (!state.loading) {
                fetchAnalytics(true);
            }
            if (typeof checkWishlistStatus === 'function') {
                checkWishlistStatus();
            }
        }

        // Safe Teardown for Client-Side Authenticated Navigation
        document.addEventListener('shopify:before-swap', function onDashboardBeforeSwap() {
            if (weeklyChartInstance) {
                try {
                    weeklyChartInstance.destroy();
                } catch (e) {}
                weeklyChartInstance = null;
            }
            if (platformChartInstance) {
                try {
                    platformChartInstance.destroy();
                } catch (e) {}
                platformChartInstance = null;
            }
            if (pollTimer) {
                clearInterval(pollTimer);
                pollTimer = null;
            }
            document.removeEventListener('visibilitychange', onVisibilityChange);
            window.removeEventListener('focus', onWindowFocus);
            document.removeEventListener('shopify:before-swap', onDashboardBeforeSwap);
        });

        // DOM Elements
        const eventTabs = document.getElementById('sn-event-type-tabs');
        const datePills = document.getElementById('sn-date-range-pills');
        const customBox = document.getElementById('sn-custom-date-box');
        const startDateInp = document.getElementById('sn-start-date');
        const endDateInp = document.getElementById('sn-end-date');
        const applyCustomBtn = document.getElementById('sn-apply-custom-date');
        const rangeDatesLabel = document.getElementById('sn-range-dates');

        // Summary card elements
        const totalClicksEl = document.getElementById('sn-total-clicks');
        const breakdownClicksEl = document.getElementById('sn-breakdown-clicks');
        const todayClicksEl = document.getElementById('sn-today-clicks');
        const weekClicksEl = document.getElementById('sn-week-clicks');
        const topPlatformBadge = document.getElementById('sn-top-platform-badge');
        const topPlatformName = document.getElementById('sn-top-platform-name');
        const topPlatformClicks = document.getElementById('sn-top-platform-clicks');
        const weekTotalPill = document.getElementById('sn-week-total-pill');
        const weekRangeText = document.getElementById('sn-week-range-text');

        // Empty states
        const weeklyEmptyState = document.getElementById('sn-weekly-empty-state');
        const platformEmptyState = document.getElementById('sn-platform-empty-state');
        const tbody = document.getElementById('sn-performance-tbody');
        const tableCount = document.getElementById('sn-table-count');

        // Initialize Charts
        function initWeeklyChart(chartData) {
            const ctx = document.getElementById('sn-weekly-chart');
            if (!ctx || typeof Chart === 'undefined') return;

            const labels = (chartData.days || []).map(d => d.day_name + ' (' + d.formatted_date + ')');
            const dataValues = (chartData.days || []).map(d => d.clicks);
            const backgroundColors = (chartData.days || []).map(d => d.is_today ? '#4f46e5' : '#818cf8');

            if (weeklyChartInstance) {
                weeklyChartInstance.data.labels = labels;
                weeklyChartInstance.data.datasets[0].data = dataValues;
                weeklyChartInstance.data.datasets[0].backgroundColor = backgroundColors;
                weeklyChartInstance.update();
            } else {
                weeklyChartInstance = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Clicks',
                            data: dataValues,
                            backgroundColor: backgroundColors,
                            borderRadius: 4,
                            maxBarThickness: 24,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                backgroundColor: '#202223',
                                titleFont: {
                                    size: 11,
                                    weight: '700'
                                },
                                bodyFont: {
                                    size: 11
                                },
                                padding: 8,
                                cornerRadius: 4,
                                displayColors: false,
                                callbacks: {
                                    label: function(context) {
                                        return context.parsed.y + ' click' + (context.parsed.y === 1 ? '' : 's');
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    stepSize: 1,
                                    precision: 0,
                                    font: {
                                        size: 10
                                    },
                                    color: ' #000000'
                                },
                                grid: {
                                    color: '#f1f2f4'
                                }
                            },
                            x: {
                                ticks: {
                                    font: {
                                        size: 10,
                                        weight: '600'
                                    },
                                    color: '#5c5f62'
                                },
                                grid: {
                                    display: false
                                }
                            }
                        }
                    }
                });
            }

            if (weeklyEmptyState) {
                weeklyEmptyState.style.display = chartData.has_data ? 'none' : 'flex';
            }
        }

        function initPlatformChart(platformData) {
            const ctx = document.getElementById('sn-platform-chart');
            if (!ctx || typeof Chart === 'undefined') return;

            const platforms = platformData.platforms || [];
            const labels = platforms.map(p => p.platform_name);
            const counts = platforms.map(p => p.clicks);
            const colors = platforms.map(p => p.brand_color || '#4f46e5');

            if (platformChartInstance) {
                platformChartInstance.data.labels = labels;
                platformChartInstance.data.datasets[0].data = counts;
                platformChartInstance.data.datasets[0].backgroundColor = colors;
                platformChartInstance.update();
            } else {
                platformChartInstance = new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: labels,
                        datasets: [{
                            data: counts,
                            backgroundColor: colors,
                            borderWidth: 2,
                            borderColor: '#ffffff',
                            hoverOffset: 4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    boxWidth: 10,
                                    padding: 10,
                                    font: {
                                        size: 10,
                                        weight: '600'
                                    },
                                    color: '#5c5f62'
                                }
                            },
                            tooltip: {
                                backgroundColor: '#202223',
                                titleFont: {
                                    size: 11,
                                    weight: '700'
                                },
                                bodyFont: {
                                    size: 11
                                },
                                padding: 8,
                                cornerRadius: 4,
                                callbacks: {
                                    label: function(context) {
                                        const val = context.parsed;
                                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                        const pct = total > 0 ? ((val / total) * 100).toFixed(1) : 0;
                                        return ' ' + val + ' clicks (' + pct + '%)';
                                    }
                                }
                            }
                        },
                        cutout: '66%'
                    }
                });
            }

            if (platformEmptyState) {
                platformEmptyState.style.display = platformData.has_data ? 'none' : 'flex';
            }
        }

        // Update UI with newly fetched analytics payload
        function updateDashboardUI(data) {
            if (!data || !data.success) return;

            // Update summary metrics
            const s = data.summary || {};
            if (totalClicksEl) totalClicksEl.textContent = Number(s.total_clicks || 0).toLocaleString();
            if (breakdownClicksEl) breakdownClicksEl.textContent = '(' + (s.social_links_clicks || 0) + ' dock)';
            if (todayClicksEl) todayClicksEl.textContent = Number(s.clicks_today || 0).toLocaleString();
            if (weekClicksEl) weekClicksEl.textContent = Number(s.clicks_this_week || 0).toLocaleString();

            if (topPlatformBadge) {
                topPlatformBadge.style.background = s.top_platform_color || '#f1f2f4';
                if (s.top_platform_icon) {
                    topPlatformBadge.innerHTML = s.top_platform_icon;
                } else {
                    topPlatformBadge.innerHTML = '<span style="font-weight: 700; font-size: 0.6875rem; color: #5c5f62;">—</span>';
                }
            }
            if (topPlatformName) {
                topPlatformName.textContent = s.top_platform_name || 'None yet';
            }
            if (topPlatformClicks) {
                topPlatformClicks.textContent = s.top_platform ? '(' + Number(s.top_platform_clicks || 0).toLocaleString() + ')' : '';
            }

            // Update week range labels
            const w = data.weekly_chart || {};
            if (weekTotalPill) weekTotalPill.textContent = (w.total_week_clicks || 0) + ' clicks this week';
            if (weekRangeText) weekRangeText.textContent = w.week_range || '';

            // Update date filter indicator
            if (rangeDatesLabel && data.filter) {
                rangeDatesLabel.textContent = data.filter.start_date + ' \u2013 ' + data.filter.end_date;
            }

            // Update charts
            initWeeklyChart(w);
            initPlatformChart(data.platform_chart || {});

            // Update performance table (preserving open mobile accordion rows)
            const links = (data.social_links && data.social_links.links) ? data.social_links.links : [];
            if (tableCount) tableCount.textContent = links.length + ' links tracked';

            if (tbody) {
                const openIndexes = [];
                tbody.querySelectorAll('tr.sn-perf-row').forEach(function(row, idx) {
                    if (row.classList.contains('is-open')) openIndexes.push(idx);
                });

                if (links.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="6" style="padding: 1.5rem; text-align: center; color:  #000000; font-size: 0.8125rem;">No social links configured yet. Click "Add Social Link" above to start.</td></tr>';
                } else {
                    tbody.innerHTML = links.map(function(item, idx) {
                        const isOpenClass = openIndexes.includes(idx) ? ' is-open' : '';
                        const badge = item.is_deleted ?
                            '<span class="sn-badge-off" style="color: #991b1b; background: #fef2f2;">Archived</span>' :
                            (item.is_active ?
                                '<span class="sn-badge-on">Active</span>' :
                                '<span class="sn-badge-off">Inactive</span>');

                        const urlHtml = item.url ? '<div style="font-size: 0.6875rem; color:  #000000; max-width: 220px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">' + escapeHtml(item.url) + '</div>' : '';
                        const isNever = item.last_clicked_formatted === 'Never';
                        const iconContent = item.icon_html || item.icon_svg || ('<span style="font-weight: 700; font-size: 0.6875rem;">' + escapeHtml((item.platform || '').slice(0, 2).toUpperCase()) + '</span>');

                        return '<tr class="sn-perf-row' + isOpenClass + '">' +
                            '<td>' +
                            '<div style="display: flex; align-items: center; gap: 0.5rem;">' +
                            '<div style="width: 26px; height: 26px; border-radius: 6px; background: ' + (item.brand_color || '#4f46e5') + '; color: #ffffff; display: flex; align-items: center; justify-content: center; flex-shrink: 0; overflow: hidden;">' +
                            iconContent +
                            '</div>' +
                            '<div>' +
                            '<div style="font-weight: 600; color: #202223; font-size: 0.8125rem;">' + escapeHtml(item.label || item.platform_name) + '</div>' +
                            urlHtml +
                            '</div>' +
                            '</div>' +
                            '</td>' +
                            '<td><span style="text-transform: capitalize; font-size: 0.75rem; font-weight: 500;">' + escapeHtml(item.platform_name) + '</span></td>' +
                            '<td>' + badge + '</td>' +
                            '<td style="text-align: right; font-weight: 700;">' + Number(item.total_clicks || 0).toLocaleString() + '</td>' +
                            '<td style="text-align: right; color: ' + (item.week_clicks > 0 ? '#4f46e5' : ' #000000') + '; font-weight: ' + (item.week_clicks > 0 ? '700' : '500') + ';">' + Number(item.week_clicks || 0).toLocaleString() + '</td>' +
                            '<td style="text-align: right; font-size: 0.75rem; color:  #000000;">' + escapeHtml(item.last_clicked_formatted) + '</td>' +
                            '</tr>';
                    }).join('');
                }
            }
        }

        function escapeHtml(str) {
            if (!str) return '';
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        // Fetch live analytics from backend
        function fetchAnalytics(silent) {
            if (state.loading) return;
            state.loading = true;
            const section = document.getElementById('sn-analytics-section');
            if (!silent && section) section.style.opacity = '0.65';

            const params = new URLSearchParams({
                date_range: state.dateRange,
                event_type: state.eventType,
                _t: Date.now()
            });

            if (state.dateRange === 'custom') {
                if (state.startDate) params.set('start_date', state.startDate);
                if (state.endDate) params.set('end_date', state.endDate);
            }

            // Preserve host/shop for Shopify embedded context
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('host')) params.set('host', urlParams.get('host'));
            if (urlParams.get('shop')) params.set('shop', urlParams.get('shop'));

            shopifyAuthenticatedFetch('{{ route('shopify.analytics') }}?' + params.toString(), {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                .then(function(res) {
                    if (!res.ok) throw new Error('Network error: ' + res.status);
                    return res.json();
                })
                .then(function(data) {
                    state.loading = false;
                    if (section) section.style.opacity = '1';
                    updateDashboardUI(data);
                })
                .catch(function(err) {
                    state.loading = false;
                    if (section) section.style.opacity = '1';
                    console.error('Failed to fetch analytics:', err);
                });
        }

        // Event Listeners for Event Type Tabs
        if (eventTabs) {
            eventTabs.addEventListener('click', function(e) {
                const btn = e.target.closest('.sn-filter-btn');
                if (!btn) return;

                eventTabs.querySelectorAll('.sn-filter-btn').forEach(function(b) {
                    b.classList.remove('active');
                });
                btn.classList.add('active');

                state.eventType = btn.dataset.type;
                fetchAnalytics(false);
            });
        }

        // Event Listeners for Date Range Pills
        if (datePills) {
            datePills.addEventListener('click', function(e) {
                const btn = e.target.closest('.sn-date-btn');
                if (!btn) return;

                datePills.querySelectorAll('.sn-date-btn').forEach(function(b) {
                    b.classList.remove('active');
                });
                btn.classList.add('active');

                state.dateRange = btn.dataset.range;

                if (state.dateRange === 'custom') {
                    if (customBox) customBox.style.display = 'inline-flex';
                } else {
                    if (customBox) customBox.style.display = 'none';
                    fetchAnalytics(false);
                }
            });
        }

        // Custom Date Range Apply Button
        if (applyCustomBtn) {
            applyCustomBtn.addEventListener('click', function() {
                const s = startDateInp ? startDateInp.value : '';
                const e = endDateInp ? endDateInp.value : '';
                if (s && e) {
                    state.startDate = s;
                    state.endDate = e;
                    fetchAnalytics(false);
                }
            });
        }

        // Initial chart rendering
        initWeeklyChart(initialData.weekly_chart || {});
        initPlatformChart(initialData.platform_chart || {});

        // Polling interval to refresh analytics automatically while the dashboard is open
        function startPolling() {
            if (pollTimer) clearInterval(pollTimer);
            pollTimer = setInterval(function() {
                if (!document.hidden && !state.loading) {
                    fetchAnalytics(true);
                }
            }, 8000);
        }

        document.addEventListener('visibilitychange', onVisibilityChange);
        window.addEventListener('focus', onWindowFocus);

        startPolling();

        // Wishlist status and setup handler
        const wishlistBtn = document.getElementById('wishlist-setup-btn');
        const wishlistStatusBadge = document.getElementById('wishlist-status-badge');
        let inFlightWishlistCheck = false;
        let currentWishlistStatus = 'unknown';

        function setWishlistUI(status, customMessage) {
            if (!wishlistStatusBadge || !wishlistBtn) return;

            wishlistStatusBadge.classList.remove('is-active', 'is-inactive');

            if (status === 'checking') {
                wishlistStatusBadge.textContent = 'Checking Wishlist Status...';
                wishlistBtn.textContent = 'Setup Wishlist';
            } else if (status === 'active') {
                wishlistStatusBadge.textContent = 'Wishlist Active';
                wishlistStatusBadge.classList.add('is-active');
                wishlistBtn.textContent = 'Customize Wishlist';
                wishlistBtn.disabled = false;
            } else if (status === 'setup_pending') {
                wishlistStatusBadge.textContent = 'Waiting for Theme Save';
                wishlistStatusBadge.classList.add('is-inactive');
                wishlistBtn.textContent = 'Complete Wishlist Setup';
                wishlistBtn.disabled = false;
            } else if (status === 'preparing') {
                wishlistStatusBadge.textContent = 'Waiting for Theme Save';
                wishlistStatusBadge.classList.add('is-inactive');
                wishlistBtn.textContent = 'Preparing Wishlist Setup...';
                wishlistBtn.disabled = true;
            } else if (status === 'not_configured') {
                wishlistStatusBadge.textContent = 'Wishlist Not Configured';
                wishlistStatusBadge.classList.add('is-inactive');
                wishlistBtn.textContent = 'Setup Wishlist';
                wishlistBtn.disabled = false;
            } else {
                wishlistStatusBadge.textContent = customMessage || 'Wishlist status unavailable';
                wishlistBtn.disabled = false;
            }
        }

        async function checkWishlistStatus() {
            if (!wishlistBtn || !wishlistBtn.dataset.statusUrl || inFlightWishlistCheck) {
                return;
            }

            inFlightWishlistCheck = true;

            try {
                const response = await shopifyAuthenticatedFetch(
                    wishlistBtn.dataset.statusUrl,
                    {
                        method: 'GET',
                        credentials: 'same-origin',
                        headers: {
                            Accept: 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    }
                );

                const data = await response.json();

                // Plan access restricted: show upgrade CTA, not verification error.
                if (
                    response.status === 403 &&
                    (data.code === 'UPGRADE_REQUIRED' || data.error === 'UPGRADE_REQUIRED')
                ) {
                    wishlistBtn.dataset.upgradeUrl = data.upgrade_url || '';

                    wishlistStatusBadge.textContent = 'Wishlist Available on free plan';
                    wishlistStatusBadge.classList.remove('is-active');
                    wishlistStatusBadge.classList.add('is-inactive');

                    wishlistBtn.disabled = false;
                    wishlistBtn.textContent = 'Activate Free Plan';

                    return;
                }

                if (!response.ok || !data.success) {
                    throw new Error(data.message || `Status check HTTP error ${response.status}`);
                }

                delete wishlistBtn.dataset.upgradeUrl;

                setWishlistUI(data.setup_status || 'not_configured');

                if (data.deep_link_url) {
                    wishlistBtn.dataset.editorUrl = data.deep_link_url;
                }

            } catch (error) {
                console.warn('[SocialNest] Wishlist status check failed:', error);

                wishlistStatusBadge.textContent = 'Unable to Verify Wishlist Status';
                wishlistStatusBadge.classList.remove('is-active');
                wishlistStatusBadge.classList.add('is-inactive');

                wishlistBtn.disabled = false;
                wishlistBtn.textContent = 'Check Wishlist Setup';

            } finally {
                inFlightWishlistCheck = false;
            }
        }

        if (wishlistBtn && !wishlistBtn._boundWishlist) {
            wishlistBtn._boundWishlist = true;
            wishlistBtn.addEventListener('click', async function() {

                // User does not have Wishlist entitlement.
                if (wishlistBtn.dataset.upgradeUrl) {
                    window.top.location.href = wishlistBtn.dataset.upgradeUrl;
                    return;
                }

                setWishlistUI('preparing');

                try {
                    const response = await shopifyAuthenticatedFetch(wishlistBtn.dataset.url, {
                        method: 'POST',
                        credentials: 'same-origin',
                        headers: {
                            'Content-Type': 'application/json',
                            Accept: 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({
                            preview_path: '/pages/wishlist'
                        })
                    });

                    const responseText = await response.text();
                    let data;
                    try {
                        data = JSON.parse(responseText);
                    } catch (parseError) {
                        console.error('Wishlist invalid JSON response:', {
                            status: response.status,
                            response: responseText
                        });
                        throw new Error('Server returned an invalid response.');
                    }

                    if (!response.ok || !data.success) {
                        console.error('Wishlist setup API failed:', {
                            status: response.status,
                            response: data
                        });
                        throw new Error(data.message || `Request failed: ${response.status}`);
                    }

                    if (!data.deep_link_url) {
                        throw new Error('Theme Editor URL missing.');
                    }

                    console.info('Wishlist setup successful:', data);

                    if (!data.installed) {
                        setWishlistUI('setup_pending');
                    }

                    let targetUrl = data.deep_link_url;
                    try {
                        const parsedUrl = new URL(targetUrl, window.location.origin);
                        if (parsedUrl.searchParams.get('template') === 'page') {
                            parsedUrl.searchParams.delete('template');
                        }
                        const pageHandle = (data.page && data.page.handle) ? data.page.handle : 'wishlist';
                        parsedUrl.searchParams.set('previewPath', '/pages/' + pageHandle);
                        targetUrl = parsedUrl.toString();
                    } catch (urlError) {
                        if (targetUrl && !targetUrl.includes('previewPath=')) {
                            const glue = targetUrl.includes('?') ? '&' : '?';
                            targetUrl += glue + 'previewPath=%2Fpages%2Fwishlist';
                        }
                    }

                    window.top.location.href = targetUrl;
                } catch (error) {
                    console.error('Wishlist setup failed:', error);
                    AppNotice.error(error.message || 'Wishlist setup failed. Please try again.', 'Wishlist Setup Failed');
                    setWishlistUI(currentWishlistStatus !== 'unknown' ? currentWishlistStatus : 'not_configured');
                }
            });
        }

        // Mobile accordion toggle for Link Performance table
        if (tbody && !tbody._boundAccordion) {
            tbody._boundAccordion = true;
            tbody.addEventListener('click', function(e) {
                if (window.innerWidth > 640) return;
                const row = e.target.closest('tr.sn-perf-row');
                if (!row) return;
                row.classList.toggle('is-open');
            });
        }

        // Trigger initial Wishlist status check
        checkWishlistStatus();
    })();
</script>
@endsection