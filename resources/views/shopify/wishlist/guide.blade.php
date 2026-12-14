@extends('layouts.shopify')

@section('header_title', 'Wishlist Guide')
@section('header_subtitle', 'Learn how Wishlist works and how to enable it in your store.')

@section('header_actions')
<div class="sn-dashboard-header-actions">
    <div class="sn-dashboard-header-row">
        <span id="wishlist-status-badge"
            class="sn-embed-status sn-warning"
            aria-live="polite">
            Checking Wishlist status...
        </span>

        <button
            type="button"
            id="wishlist-setup-btn"
            data-url="{{ route('shopify.wishlist.setup') }}"
            data-status-url="{{ route('shopify.wishlist.status') }}"
            class="btn btn-primary btn-sm sn-wishlist-setup-btn">

            <svg width="16" height="16" viewBox="0 0 24 24"
                fill="none" stroke="currentColor"
                stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round">
                <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8z" />
            </svg>

            <span>Setup Wishlist</span>

            <svg class="sn-wishlist-arrow"
                width="14" height="14" viewBox="0 0 24 24"
                fill="none" stroke="currentColor"
                stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round">
                <path d="M5 12h14" />
                <path d="m12 5 7 7-7 7" />
            </svg>
        </button>
    </div>
</div>

<style>
    .sn-wishlist-setup-btn {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 38px;
        padding: 0 16px !important;
        border-radius: 8px !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        letter-spacing: .1px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, .10);
        transition: all .2s ease;
        white-space: nowrap;
    }

    .sn-warning {
        background-color: #fff3cd;
        color: #856404;
        border: 1px solid #ffeeba;
        padding: 6px 12px;
        border-radius: 6px;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .sn-wishlist-setup-btn:hover:not(:disabled) {
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(0, 0, 0, .15);
    }

    .sn-wishlist-setup-btn:disabled {
        opacity: .65;
        cursor: not-allowed;
    }

    .sn-wishlist-arrow {
        transition: transform .2s ease;
    }

    .sn-wishlist-setup-btn:hover:not(:disabled) .sn-wishlist-arrow {
        transform: translateX(3px);
    }

    .sn-dashboard-header-row {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    /* =========================================================
   MOBILE TABLE -> ACCORDION LIST (<= 640px)
========================================================= */

    @media (max-width: 640px) {
        .wa-table-wrap {
            display: none !important;
        }

        .wa-mobile-products {
            display: flex;
            flex-direction: column;
            gap: 10px;
            width: 100%;
            padding: 12px;
        }

        .wa-acc-card {
            background: #fff;
            border: 1px solid #e7e9ef;
            border-radius: 10px;
            overflow: hidden;
            transition: border-color .2s ease, box-shadow .2s ease;
        }

        .wa-acc-card.is-open {
            border-color: #d6d2ff;
            box-shadow: 0 2px 8px rgba(36, 35, 80, .05);
        }

        .wa-acc-trigger {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            background: transparent;
            border: 0;
            text-align: left;
            cursor: pointer;
            -webkit-tap-highlight-color: transparent;
        }

        .wa-acc-thumb {
            width: 40px;
            height: 40px;
            flex: 0 0 40px;
            object-fit: cover;
            border-radius: 9px;
            border: 1px solid #edf0f3;
            background: #f5f5fa;
        }

        .wa-acc-info {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .wa-acc-title {
            display: -webkit-box;
            overflow: hidden;
            color: #202223;
            font-size: 13px;
            font-weight: 650;
            line-height: 1.35;
            overflow-wrap: anywhere;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
        }

        .wa-acc-sub {
            color: #7c8594;
            font-size: 11px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .wa-acc-chevron {
            flex: 0 0 auto;
            color: #6b7280;
            transition: transform .2s ease;
        }

        .wa-acc-card.is-open .wa-acc-chevron {
            transform: rotate(180deg);
            color: #5b50df;
        }

        .wa-acc-body {
            border-top: 1px solid #f0f1f4;
            padding: 2px 14px 4px;
            background: #fff;
        }

        .wa-acc-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 10px 0;
            border-bottom: 1px solid #f3f4f6;
        }

        .wa-acc-row:last-child {
            border-bottom: 0;
        }

        .wa-acc-label {
            color: #6b7280;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: .4px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .wa-acc-value {
            color: #202223;
            font-size: 13px;
            font-weight: 600;
            text-align: right;
            overflow-wrap: anywhere;
        }

        .wa-acc-num {
            font-weight: 750;
            font-variant-numeric: tabular-nums;
        }

        .wa-acc-badge {
            display: inline-flex;
            align-items: center;
            padding: 3px 9px;
            border-radius: 6px;
            background: #f0efff;
            color: #5b50df;
            font-size: 11.5px;
            font-weight: 700;
        }

        .wa-empty,
        .wa-locked {
            min-height: 170px;
            padding: 24px 16px;
        }
    }
</style>
@endsection


@section('content')

<div class="wishlist-guide">

    <section class="wg-section">

        <div class="wg-section-heading">
            <h3>What does Wishlist do?</h3>
            <p>Key capabilities of the Wishlist feature.</p>
        </div>

        <div class="wg-grid">

            <article class="wg-card">
                <span class="wg-icon">♡</span>

                <div class="wg-card-content">
                    <h4>Save products</h4>
                    <p>Customers save products they like for later.</p>
                </div>
            </article>

            <span class="wg-arrow" aria-hidden="true">
                <svg viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path d="M5 12h14M13 6l6 6-6 6" />
                </svg>
            </span>

            <article class="wg-card">
                <span class="wg-icon">▤</span>

                <div class="wg-card-content">
                    <h4>View saved items</h4>
                    <p>Customers revisit their saved products anytime.</p>
                </div>
            </article>

            <span class="wg-arrow" aria-hidden="true">
                <svg viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path d="M5 12h14M13 6l6 6-6 6" />
                </svg>
            </span>

            <article class="wg-card">
                <span class="wg-icon">↗</span>

                <div class="wg-card-content">
                    <h4>Continue shopping</h4>
                    <p>Customers return to buy saved items.</p>
                </div>
            </article>

        </div>

    </section>


    {{-- Wishlist Analytics --}}
    <section class="wa-section">

        <div class="wa-heading">
            <div>
                <h3>Wishlist Analytics</h3>
                <p>Understand which products customers are saving in your store.</p>
            </div>
        </div>

        @if($analytics)

        {{-- Compact inline statistics --}}
        <div class="wa-stats-grid">
            <article class="wa-stat-card">
                <span class="wa-stat-icon wa-purple">♙</span>
                <div class="wa-stat-content">
                    <strong class="wa-stat-value">{{ number_format($analytics['active_users']) }}</strong>
                    <span class="wa-stat-label">Active Wishlist Users</span>
                </div>
            </article>

            <article class="wa-stat-card">
                <span class="wa-stat-icon wa-pink">♡</span>
                <div class="wa-stat-content">
                    <strong class="wa-stat-value">{{ number_format($analytics['total_entries']) }}</strong>
                    <span class="wa-stat-label">Total Wishlist Entries</span>
                </div>
            </article>

            <article class="wa-stat-card">
                <span class="wa-stat-icon wa-blue">▦</span>
                <div class="wa-stat-content">
                    <strong class="wa-stat-value">{{ number_format($analytics['unique_products']) }}</strong>
                    <span class="wa-stat-label">Unique Products Wishlisted</span>
                </div>
            </article>

            <article class="wa-stat-card">
                <span class="wa-stat-icon wa-green">↗</span>
                <div class="wa-stat-content">
                    <strong class="wa-stat-value">{{ number_format($analytics['additions_this_month']) }}</strong>
                    <span class="wa-stat-label">Wishlist Adds This Month</span>
                </div>
            </article>
        </div>

        {{-- Interactive charts --}}
        @php
        $chartProducts = $analytics['top_products']
        ->sortByDesc('wishlist_entries')
        ->take(5)
        ->values();

        $chartLabels = $chartProducts->map(function ($product) {
        return $product->product_handle ?: 'Untitled product';
        })->values();

        $chartUsers = $chartProducts->map(function ($product) {
        return (int) $product->wishlist_users;
        })->values();

        $chartEntries = $chartProducts->map(function ($product) {
        return (int) $product->wishlist_entries;
        })->values();
        

        $hasUserChartData = $chartUsers->sum() > 0;
        $hasEntryChartData = $chartEntries->sum() > 0;
        @endphp

        <div class="wa-charts-grid">
            <article class="wa-chart-card">
                <div class="wa-chart-heading">
                    <div>
                        <h4>Most Wishlisted Products</h4>
                        <p>Products ranked by unique wishlist users</p>
                    </div>
                    <span class="wa-chart-tag">TOP 5</span>
                </div>

                <div class="wa-chart-canvas-wrap wa-bar-chart-wrap">
                    @if($hasUserChartData)
                    <canvas id="wishlistUsersChart" aria-label="Most wishlisted products bar chart"></canvas>
                    @else
                    <div class="wa-chart-empty">
                        <span class="wa-chart-empty-icon" aria-hidden="true">♡</span>
                        <strong>No products added to wishlist yet</strong>
                        <p>Once customers start saving products, top wishlisted items will appear here.</p>
                    </div>
                    @endif
                </div>
            </article>

            <article class="wa-chart-card">
                <div class="wa-chart-heading">
                    <div>
                        <h4>Wishlist Save Distribution</h4>
                        <p>Share of total saves across top products</p>
                    </div>
                    <span class="wa-chart-tag">TOP 5</span>
                </div>

                <div class="wa-chart-canvas-wrap wa-doughnut-chart-wrap">
                    @if($hasEntryChartData)
                    <canvas id="wishlistEntriesChart" aria-label="Wishlist save distribution doughnut chart"></canvas>
                    @else
                    <div class="wa-chart-empty">
                        <span class="wa-chart-empty-icon" aria-hidden="true">◔</span>
                        <strong>No wishlist data yet</strong>
                        <p>Save distribution across your top products will show up here.</p>
                    </div>
                    @endif
                </div>
            </article>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
        <script>
            (function() {
                const labels = @json($chartLabels);
                const users = @json($chartUsers);
                const entries = @json($chartEntries);

                function initWishlistCharts() {
                    if (typeof Chart === 'undefined') {
                        console.error('[SocialNest] Chart.js failed to load.');
                        return;
                    }

                    const usersCanvas = document.getElementById('wishlistUsersChart');
                    const entriesCanvas = document.getElementById('wishlistEntriesChart');

                    const hasUserData = Array.isArray(users) && users.some(value => Number(value) > 0);
                    const hasEntryData = Array.isArray(entries) && entries.some(value => Number(value) > 0);

                    if (usersCanvas && usersCanvas.dataset.initialized !== '1') {
                        usersCanvas.dataset.initialized = '1';

                        if (!hasUserData) {
                            const usersEmpty = document.getElementById('wishlistUsersEmpty');
                            if (usersEmpty) usersEmpty.hidden = false;
                            usersCanvas.hidden = true;
                        } else {
                            new Chart(usersCanvas, {
                                type: 'bar',
                                data: {
                                    labels,
                                    datasets: [{
                                        label: 'Wishlist users',
                                        data: users,
                                        backgroundColor: 'rgba(91, 82, 230, 0.78)',
                                        hoverBackgroundColor: 'rgba(75, 65, 220, 0.95)',
                                        borderRadius: 6,
                                        borderSkipped: false,
                                        maxBarThickness: 38
                                    }]
                                },
                                options: {
                                    responsive: true,
                                    maintainAspectRatio: false,
                                    interaction: {
                                        mode: 'index',
                                        intersect: false
                                    },
                                    plugins: {
                                        legend: {
                                            display: false
                                        },
                                        tooltip: {
                                            enabled: true,
                                            displayColors: false,
                                            callbacks: {
                                                title: items => items[0]?.label || '',
                                                label: item => `${item.parsed.y} wishlist users`
                                            }
                                        }
                                    },
                                    scales: {
                                        x: {
                                            grid: {
                                                display: false
                                            },
                                            ticks: {
                                                color: '#697386',
                                                maxRotation: 0,
                                                autoSkip: false,
                                                callback: function(value) {
                                                    const label = this.getLabelForValue(value);
                                                    return label.length > 15 ? label.slice(0, 15) + '…' : label;
                                                }
                                            },
                                            border: {
                                                color: '#e5e7eb'
                                            }
                                        },
                                        y: {
                                            beginAtZero: true,
                                            ticks: {
                                                precision: 0,
                                                color: '#697386'
                                            },
                                            grid: {
                                                color: '#edf0f4'
                                            },
                                            border: {
                                                display: false
                                            }
                                        }
                                    }
                                }
                            });
                        }
                    }

                    if (entriesCanvas && entriesCanvas.dataset.initialized !== '1') {
                        entriesCanvas.dataset.initialized = '1';

                        if (!hasEntryData) {
                            const entriesEmpty = document.getElementById('wishlistEntriesEmpty');
                            if (entriesEmpty) entriesEmpty.hidden = false;
                            entriesCanvas.hidden = true;
                        } else {
                            new Chart(entriesCanvas, {
                                type: 'doughnut',
                                data: {
                                    labels,
                                    datasets: [{
                                        label: 'Wishlist entries',
                                        data: entries,
                                        backgroundColor: [
                                            '#554be0',
                                            '#e94368',
                                            '#ff5a45',
                                            '#22c875',
                                            '#475569'
                                        ],
                                        hoverOffset: 8,
                                        borderColor: '#ffffff',
                                        borderWidth: 3
                                    }]
                                },
                                options: {
                                    responsive: true,
                                    maintainAspectRatio: false,
                                    cutout: '62%',
                                    plugins: {
                                        legend: {
                                            display: true,
                                            position: 'bottom',
                                            labels: {
                                                color: '#596273',
                                                usePointStyle: true,
                                                pointStyle: 'rect',
                                                padding: 14,
                                                boxWidth: 8,
                                                boxHeight: 8,
                                                font: {
                                                    size: 10
                                                }
                                            }
                                        },
                                        tooltip: {
                                            enabled: true,
                                            callbacks: {
                                                label: context => {
                                                    const total = context.dataset.data.reduce((sum, value) => sum + Number(value), 0);
                                                    const value = Number(context.raw || 0);
                                                    const percent = total ? ((value / total) * 100).toFixed(1) : 0;
                                                    return ` ${value} saves (${percent}%)`;
                                                }
                                            }
                                        }
                                    }
                                }
                            });
                        }
                    }
                }

                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', initWishlistCharts, {
                        once: true
                    });
                } else {
                    initWishlistCharts();
                }
            })();
        </script>

        {{-- Top 10 Products --}}
        <div class="wa-top-products">

            <div class="wa-table-heading">
                <div>
                    <h4>Top 10 Most Wishlisted Products</h4>
                    <p>
                        Products ranked by unique customers and guests.
                    </p>
                </div>

                <span class="wa-top-count">TOP 10</span>
            </div>

            @if($analytics['top_products']->isNotEmpty())

            {{-- Mobile product dropdown --}}
            {{-- Mobile product accordion --}}
            <div class="wa-mobile-products" id="waMobileProductAccordion">
                @foreach($analytics['top_products'] as $index => $product)
                @php
                $mobileTitle = $product->product_handle ?: 'Untitled product';
                @endphp

                <article class="wa-acc-card">
                    <button
                        type="button"
                        class="wa-acc-trigger"
                        aria-expanded="false"
                        aria-controls="wa-acc-panel-{{ $index }}">

                        @if($product->product_image)
                        <img
                            src="{{ $product->product_image }}"
                            alt="{{ $mobileTitle }}"
                            class="wa-acc-thumb"
                            loading="lazy"
                            referrerpolicy="no-referrer">
                        @else
                        <div class="wa-acc-thumb wa-product-placeholder">♡</div>
                        @endif

                        <div class="wa-acc-info">
                            <span
                                class="wa-acc-title"
                                @if(mb_strlen($mobileTitle)> 100)
                                title="{{ $mobileTitle }}"
                                @endif>
                                {{ mb_strlen($mobileTitle) > 100 ? mb_substr($mobileTitle, 0, 100) . '…' : $mobileTitle }}
                            </span>
                            <small class="wa-acc-sub">{{ $product->product_id }}</small>
                        </div>

                        <svg class="wa-acc-chevron"
                            width="18" height="18" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </button>

                    <div class="wa-acc-body" id="wa-acc-panel-{{ $index }}" hidden>
                        <div class="wa-acc-row">
                            <span class="wa-acc-label">RANK</span>
                            <span class="wa-acc-badge">#{{ $index + 1 }}</span>
                        </div>

                        <div class="wa-acc-row">
                            <span class="wa-acc-label">PRICE</span>
                            <span class="wa-acc-value">{{ $product->product_price ?: '—' }}</span>
                        </div>

                        <div class="wa-acc-row">
                            <span class="wa-acc-label">WISHLIST USERS</span>
                            <strong class="wa-acc-value wa-acc-num">{{ number_format((int) $product->wishlist_users) }}</strong>
                        </div>

                        <div class="wa-acc-row">
                            <span class="wa-acc-label">TOTAL SAVES</span>
                            <strong class="wa-acc-value wa-acc-num">{{ number_format((int) $product->wishlist_entries) }}</strong>
                        </div>
                    </div>
                </article>
                @endforeach
            </div>

            <div class="wa-table-wrap">
                <table class="wa-table">

                    <thead>
                        <tr>
                            <th>Rank</th>
                            <th>Product</th>
                            <th>Price</th>
                            <th class="wa-number-col">Wishlist Users</th>
                            <th class="wa-number-col">Total Saves</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($analytics['top_products'] as $index => $product)

                        <tr>
                            <td class="wa-rank">
                                #{{ $index + 1 }}
                            </td>

                            <td>
                                @php
                                $productTitle = $product->product_handle ?: 'Untitled product';
                                @endphp

                                <div class="wa-product">
                                    @if($product->product_image)
                                    <img
                                        src="{{ $product->product_image }}"
                                        alt="{{ $productTitle }}"
                                        loading="lazy"
                                        referrerpolicy="no-referrer">
                                    @else
                                    <div class="wa-product-placeholder">♡</div>
                                    @endif

                                    <div class="wa-product-info">
                                        <span
                                            class="wa-product-title"
                                            @if(mb_strlen($productTitle)> 100)
                                            title="{{ $productTitle }}"
                                            @endif>
                                            {{ mb_strlen($productTitle) > 100 ? mb_substr($productTitle, 0, 100) . '…' : $productTitle }}
                                        </span>

                                        <small>{{ $product->product_id }}</small>
                                    </div>
                                </div>
                            </td>

                            <td class="wa-price">
                                {{ $product->product_price ?: '—' }}
                            </td>

                            <td class="wa-number">
                                {{ number_format((int) $product->wishlist_users) }}
                            </td>

                            <td class="wa-number wa-muted-number">
                                {{ number_format((int) $product->wishlist_entries) }}
                            </td>
                        </tr>

                        @endforeach
                    </tbody>

                </table>
            </div>

            @else

            <div class="wa-empty">
                <div class="wa-empty-icon">♡</div>
                <strong>No wishlist activity yet</strong>
                <p>
                    Products will appear here when customers start saving them.
                </p>
            </div>

            @endif

        </div>

        @else

        <div class="wa-locked">
            <strong>Wishlist analytics unavailable</strong>
            <p>
                Analytics require an active Wishlist entitlement.
            </p>
        </div>

        @endif

    </section>


</div>

<style>
    /* =========================================================
   SOCIALNEST - WISHLIST GUIDE & ANALYTICS
   Desktop styles completely untouched
========================================================= */

    .wishlist-guide,
    .wishlist-guide * {
        box-sizing: border-box;
    }

    .wishlist-guide {
        width: 100%;
        max-width: 100%;
        margin: 0;
        color: #202223;
        font-size: 13px;
        overflow: hidden;
    }

    /* =========================================================
   WISHLIST GUIDE
========================================================= */

    .wg-section {
        width: 100%;
        margin-bottom: 18px;
    }

    .wg-section-heading {
        margin-bottom: 12px;
    }

    .wg-section-heading h3,
    .wa-heading h3 {
        margin: 0;
        color: #202223;
        font-size: 16px;
        font-weight: 700;
        letter-spacing: -.3px;
    }

    .wg-section-heading p,
    .wa-heading p {
        margin: 5px 0 0;
        color: #737b87;
        font-size: 12px;
        line-height: 1.6;
    }

    /* Feature Flow */

    .wg-grid {
        display: flex;
        align-items: center;
        width: 100%;
        gap: 12px;
    }

    .wg-card {
        flex: 1 1 0;
        min-width: 0;
        min-height: 76px;
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 13px 15px;
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        transition: border-color .2s ease, box-shadow .2s ease;
    }

    .wg-card:hover {
        border-color: #c8c5f5;
        box-shadow: 0 4px 12px rgba(36, 35, 80, .05);
    }

    .wg-card-content {
        min-width: 0;
    }

    .wg-card h4 {
        margin: 0;
        color: #202223;
        font-size: 13px;
        font-weight: 650;
    }

    .wg-card p {
        margin: 4px 0 0;
        color: #737b87;
        font-size: 12px;
        line-height: 1.5;
    }

    .wg-icon {
        display: grid;
        place-items: center;
        width: 36px;
        height: 36px;
        flex: 0 0 36px;
        border-radius: 9px;
        background: #f3f4f8;
        color: #554be0;
        font-size: 20px;
    }

    .wg-arrow {
        display: flex;
        flex: 0 0 28px;
        align-items: center;
        justify-content: center;
        color: #7770d8;
    }

    .wg-arrow svg {
        display: block;
        width: 22px;
        height: 22px;
        fill: none !important;
        stroke: currentColor;
        stroke-width: 2;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .wg-arrow svg path {
        fill: none !important;
    }

    /* =========================================================
   ANALYTICS SECTION
========================================================= */

    .wa-section {
        width: 100%;
        margin-top: 18px;
        margin-bottom: 20px;
        min-width: 0;
    }

    .wa-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 11px;
    }

    .wa-heading>div {
        min-width: 0;
    }

    .wa-heading h3 {
        font-size: 17px;
    }

    .wa-heading p {
        font-size: 12px;
    }

    .wa-live-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        flex-shrink: 0;
        padding: 7px 11px;
        color: #16804b;
        background: #ecfdf3;
        border: 1px solid #d1f0dd;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 650;
        white-space: nowrap;
    }

    .wa-live-badge span {
        width: 7px;
        height: 7px;
        flex-shrink: 0;
        border-radius: 50%;
        background: #16a34a;
        box-shadow: 0 0 0 3px rgba(22, 163, 74, .12);
    }

    /* =========================================================
   STATISTICS CARDS
========================================================= */

    .wa-stats-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 9px;
        margin-bottom: 12px;
    }

    .wa-stat-card {
        min-width: 0;
        min-height: 66px;
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        background: #fff;
        border: 1px solid #e7e9ef;
        border-radius: 10px;
        transition: border-color .2s ease, box-shadow .2s ease;
    }

    .wa-stat-card:hover {
        border-color: #d6d2ff;
        box-shadow: 0 3px 10px rgba(36, 35, 80, .05);
    }

    .wa-stat-icon {
        display: grid;
        place-items: center;
        width: 34px;
        height: 34px;
        flex: 0 0 34px;
        border-radius: 9px;
        font-size: 17px;
    }

    .wa-purple {
        background: #f0edff;
        color: #6557e8;
    }

    .wa-pink {
        background: #fff0f4;
        color: #ed5477;
    }

    .wa-blue {
        background: #edf4ff;
        color: #4383e8;
    }

    .wa-green {
        background: #eaf8f0;
        color: #24a66a;
    }

    .wa-stat-content {
        display: flex;
        flex-direction: column;
        min-width: 0;
        gap: 2px;
    }

    .wa-stat-value {
        color: #202223;
        font-size: 21px;
        line-height: 1.05;
        font-weight: 750;
        letter-spacing: -.5px;
    }

    .wa-stat-label {
        color: #596273;
        font-size: 11px;
        line-height: 1.3;
        font-weight: 600;
    }

    /* Interactive chart cards */
    .wa-charts-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.2fr) minmax(0, 1fr);
        gap: 12px;
        margin: 0 0 13px;
    }

    .wa-chart-card {
        min-width: 0;
        padding: 13px 14px 10px;
        background: #fff;
        border: 1px solid #e7e9ef;
        border-radius: 10px;
    }

    .wa-chart-heading {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 7px;
    }

    .wa-chart-heading h4,
    .wa-table-heading h4 {
        margin: 0;
        color: #202223;
        font-size: 13px;
        font-weight: 700;
    }

    .wa-chart-heading p,
    .wa-table-heading p {
        margin: 3px 0 0;
        color: #7b8492;
        font-size: 11px;
        line-height: 1.4;
    }

    .wa-chart-tag,
    .wa-top-count {
        flex-shrink: 0;
        padding: 5px 8px;
        color: #5b50df;
        background: #f0efff;
        border-radius: 6px;
        font-size: 9px;
        font-weight: 750;
        letter-spacing: .2px;
    }

    .wa-chart-canvas-wrap {
        position: relative;
        width: 100%;
        min-width: 0;
    }

    .wa-bar-chart-wrap {
        height: 205px;
    }

    .wa-doughnut-chart-wrap {
        height: 205px;
    }

    .wa-chart-empty[hidden] {
        display: none !important;
    }

    .wa-chart-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 6px;
        width: 100%;
        height: 100%;
        min-height: 180px;
        padding: 20px 16px;
        text-align: center;
        background: #fafbfc;
        border: 1px dashed #dfe3eb;
        border-radius: 9px;
    }

    .wa-chart-empty-icon {
        display: grid;
        place-items: center;
        width: 38px;
        height: 38px;
        margin-bottom: 2px;
        border-radius: 10px;
        background: #f0efff;
        color: #5b50df;
        font-size: 18px;
    }

    .wa-chart-empty strong {
        color: #30343b;
        font-size: 13px;
        font-weight: 700;
        line-height: 1.35;
    }

    .wa-chart-empty p {
        max-width: 260px;
        margin: 0;
        color: #7c8594;
        font-size: 11.5px;
        line-height: 1.5;
    }

    .wa-top-products {
        width: 100%;
        min-width: 0;
        overflow: hidden;
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        box-shadow: 0 2px 5px rgba(20, 25, 40, .025);
    }

    .wa-table-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 14px;
        border-bottom: 1px solid #edf0f3;
    }

    .wa-table-heading>div {
        min-width: 0;
    }

    .wa-table-heading h4 {
        margin: 0;
        color: #202223;
        font-size: 14px;
        font-weight: 700;
    }

    .wa-table-heading p {
        margin: 5px 0 0;
        color: #858b95;
        font-size: 11px;
        line-height: 1.5;
    }

    .wa-top-count {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        padding: 6px 11px;
        color: #5b50c8;
        background: #f1efff;
        border: 1px solid #e6e2ff;
        border-radius: 7px;
        font-size: 10px;
        font-weight: 750;
        letter-spacing: .5px;
    }

    /* =========================================================
   PRODUCTS TABLE
========================================================= */

    .wa-mobile-products {
        display: none;
    }

    .wa-product-title[title],
    .wa-mobile-product-title[title] {
        cursor: help;
        text-decoration: underline dotted rgba(91, 80, 223, .35);
        text-underline-offset: 2px;
    }

    .wa-table-wrap {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: thin;
        scrollbar-color: #d5d7df transparent;
    }

    .wa-table {
        width: 100%;
        min-width: 650px;
        border-collapse: separate;
        border-spacing: 0;
        text-align: left;
    }

    .wa-table th {
        padding: 9px 12px;
        color: #7c8490;
        background: #fafbfc;
        border-bottom: 1px solid #edf0f3;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .5px;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .wa-table td {
        padding: 2px 12px;
        color: #363b44;
        border-bottom: 1px solid #f0f1f4;
        font-size: 12px;
        vertical-align: middle;
    }

    .wa-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .wa-table tbody tr {
        transition: background .15s ease;
    }

    .wa-table tbody tr:hover {
        background: #fafaff;
    }

    .wa-number-col,
    .wa-number {
        text-align: right !important;
    }

    .wa-rank {
        width: 65px;
        color: #727987 !important;
        font-weight: 700;
        white-space: nowrap;
    }

    .wa-product {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 200px;
    }

    .wa-product img,
    .wa-product-placeholder {
        display: grid;
        place-items: center;
        width: 44px;
        height: 44px;
        flex: 0 0 44px;
        object-fit: cover;
        color: #7770d8;
        background: #f5f5fa;
        border: 1px solid #ececf2;
        border-radius: 8px;
    }

    .wa-product-info {
        display: flex;
        flex-direction: column;
        min-width: 0;
        gap: 4px;
    }

    .wa-product-title {
        display: -webkit-box;
        overflow: hidden;
        color: #30343b;
        font-size: 12px;
        font-weight: 650;
        line-height: 1.5;
        overflow-wrap: anywhere;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }

    .wa-product-info small {
        color: #9298a2;
        font-size: 10px;
        overflow-wrap: anywhere;
    }

    .wa-price {
        color: #444b56;
        font-weight: 600;
        white-space: nowrap;
    }

    .wa-number {
        color: #5c50ce !important;
        font-size: 13px !important;
        font-weight: 750;
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }

    .wa-muted-number {
        color: #737b87 !important;
        font-weight: 600;
    }

    /* =========================================================
   EMPTY & LOCKED STATES
========================================================= */

    .wa-empty,
    .wa-locked {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: 210px;
        padding: 30px 20px;
        text-align: center;
        background: #fff;
    }

    .wa-empty-icon {
        display: grid;
        place-items: center;
        width: 48px;
        height: 48px;
        margin-bottom: 12px;
        color: #7165d8;
        background: #f1efff;
        border-radius: 14px;
        font-size: 27px;
    }

    .wa-empty strong,
    .wa-locked strong {
        color: #30343b;
        font-size: 14px;
        font-weight: 700;
    }

    .wa-empty p,
    .wa-locked p {
        max-width: 350px;
        margin: 6px 0 0;
        color: #858b95;
        font-size: 12px;
        line-height: 1.6;
    }

    .wa-locked {
        min-height: 150px;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
    }

    /* =========================================================
   TABLET RESPONSIVENESS (unchanged for desktop/laptop)
========================================================= */

    @media (max-width: 1100px) {
        .wa-stats-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .wa-stat-card {
            min-height: 145px;
        }

        .wg-grid {
            gap: 8px;
        }

        .wg-card {
            padding: 11px;
            gap: 9px;
        }

        .wg-card p {
            font-size: 11px;
        }

        .wg-arrow {
            flex-basis: 22px;
        }
    }

    /* =========================================================
   MOBILE RESPONSIVENESS (<= 700px)
========================================================= */

    @media (max-width: 700px) {
        .wishlist-guide {
            padding: 0;
        }

        .wg-section {
            margin-bottom: 18px;
        }

        .wg-section-heading h3,
        .wa-heading h3 {
            font-size: 15px;
        }

        .wg-grid {
            flex-direction: column;
            align-items: stretch;
            gap: 6px;
        }

        .wg-card {
            flex: none;
            width: 100%;
            min-height: auto;
            padding: 12px 13px;
        }

        .wg-card p {
            font-size: 11.5px;
        }

        .wg-arrow {
            flex: none;
            width: 100%;
            height: 18px;
        }

        .wg-arrow svg {
            width: 18px;
            height: 18px;
            transform: rotate(90deg);
        }

        .wa-section {
            margin-top: 18px;
            margin-bottom: 16px;
        }

        .wa-heading {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
            margin-bottom: 12px;
        }

        .wa-live-badge {
            padding: 5px 10px;
            font-size: 10.5px;
        }

        .wa-stats-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 9px;
            margin-bottom: 12px;
        }

        .wa-stat-card {
            flex-direction: column;
            align-items: flex-start;
            justify-content: flex-start;
            min-height: auto;
            padding: 12px;
            gap: 8px;
            border-radius: 10px;
        }

        .wa-stat-icon {
            width: 32px;
            height: 32px;
            flex: 0 0 32px;
            margin-bottom: 0;
            font-size: 15px;
        }

        .wa-stat-value {
            font-size: 20px;
        }

        .wa-stat-label {
            font-size: 11px;
            line-height: 1.35;
        }

        .wa-charts-grid {
            grid-template-columns: 1fr;
            gap: 10px;
            margin-bottom: 12px;
        }

        .wa-chart-card {
            padding: 12px;
        }

        .wa-chart-heading {
            align-items: flex-start;
            gap: 8px;
        }

        .wa-bar-chart-wrap {
            height: 210px;
        }

        .wa-doughnut-chart-wrap {
            height: 240px;
        }

        .wa-table-heading {
            padding: 12px;
            align-items: flex-start;
        }

        .wa-table-heading h4 {
            font-size: 13.5px;
        }

        .wa-table-heading p {
            font-size: 11px;
        }

        .wa-table th,
        .wa-table td {
            padding: 10px 11px;
        }
    }

    /* =========================================================
   MOBILE TABLE -> DROPDOWN & CARD VIEW (<= 640px)
========================================================= */

    @media (max-width: 640px) {
        .wa-table-wrap {
            display: none !important;
        }

        .wa-mobile-products {
            display: block;
            width: 100%;
            padding: 12px;
        }

        .wa-mobile-select-label {
            display: block;
            margin: 0 0 6px;
            color: #596273;
            font-size: 11.5px;
            font-weight: 600;
        }

        .wa-mobile-product-select {
            display: block;
            width: 100%;
            max-width: 100%;
            min-height: 42px;
            padding: 8px 34px 8px 12px;
            color: #202223;
            background-color: #fff;
            border: 1px solid #d8dde6;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            line-height: 1.3;
            outline: none;
            text-overflow: ellipsis;
        }

        .wa-mobile-product-select:focus {
            border-color: #6256e8;
            box-shadow: 0 0 0 2px rgba(98, 86, 232, .14);
        }

        .wa-mobile-product-list {
            margin-top: 10px;
        }

        .wa-mobile-product-card {
            padding: 12px;
            background: #fff;
            border: 1px solid #e7e9ef;
            border-radius: 10px;
        }

        .wa-mobile-product-main {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            min-width: 0;
        }

        .wa-mobile-product-main img,
        .wa-mobile-product-main .wa-product-placeholder {
            width: 44px;
            height: 44px;
            flex: 0 0 44px;
            object-fit: cover;
            border: 1px solid #edf0f3;
            border-radius: 8px;
        }

        .wa-mobile-product-info {
            display: flex;
            flex: 1;
            flex-direction: column;
            min-width: 0;
            gap: 3px;
        }

        .wa-mobile-product-title {
            display: -webkit-box;
            overflow: hidden;
            color: #202223;
            font-size: 13px;
            font-weight: 650;
            line-height: 1.4;
            overflow-wrap: anywhere;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
        }

        .wa-mobile-product-info small {
            color: #8a93a1;
            font-size: 10.5px;
            overflow-wrap: anywhere;
        }

        .wa-mobile-rank {
            flex: 0 0 auto;
            padding: 4px 8px;
            color: #5b50df;
            background: #f0efff;
            border-radius: 6px;
            font-size: 10.5px;
            font-weight: 700;
        }

        .wa-mobile-product-metrics {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
            margin-top: 12px;
            padding-top: 10px;
            border-top: 1px solid #eef0f3;
        }

        .wa-mobile-product-metrics>div {
            display: flex;
            flex-direction: column;
            min-width: 0;
            gap: 3px;
            padding: 8px;
            background: #f9fafb;
            border: 1px solid #eff1f5;
            border-radius: 7px;
        }

        .wa-mobile-product-metrics small {
            color: #7c8594;
            font-size: 10px;
            line-height: 1.25;
        }

        .wa-mobile-product-metrics strong {
            overflow: hidden;
            color: #202223;
            font-size: 13px;
            font-weight: 700;
            font-variant-numeric: tabular-nums;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .wa-empty,
        .wa-locked {
            min-height: 170px;
            padding: 24px 16px;
        }
    }

    /* =========================================================
   SMALL MOBILE (<= 380px)
========================================================= */

    @media (max-width: 380px) {
        .wa-stats-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 7px;
        }

        .wa-stat-card {
            padding: 10px;
        }

        .wa-stat-value {
            font-size: 18px;
        }

        .wa-stat-label {
            font-size: 10.5px;
        }

        .wa-top-count {
            padding: 5px 7px;
            font-size: 9px;
        }

        .wa-mobile-product-metrics {
            gap: 6px;
        }

        .wa-mobile-product-metrics>div {
            padding: 6px;
        }

        .wa-mobile-product-metrics strong {
            font-size: 12px;
        }
    }

    /* =========================================================
   REDUCED MOTION ACCESSIBILITY
========================================================= */

    @media (prefers-reduced-motion: reduce) {

        .wg-card,
        .wa-stat-card,
        .wg-arrow svg {
            transition: none !important;
        }

        .wa-stat-card:hover {
            transform: none;
        }
    }
</style>


<script>
    (function() {

        function initWishlistHeader() {

            const wishlistBtn = document.getElementById('wishlist-setup-btn');
            const wishlistStatusBadge = document.getElementById('wishlist-status-badge');

            if (!wishlistBtn || !wishlistStatusBadge || wishlistBtn._boundWishlist) {
                return;
            }

            wishlistBtn._boundWishlist = true;

            let inFlightWishlistCheck = false;
            let currentWishlistStatus = 'unknown';

            function setWishlistUI(status, customMessage) {

                if (!wishlistStatusBadge || !wishlistBtn) return;

                if (['active', 'setup_pending', 'preparing', 'not_configured'].includes(status)) {
                    currentWishlistStatus = status;
                }

                wishlistStatusBadge.classList.remove('is-active', 'is-inactive');

                if (status === 'checking') {

                    wishlistStatusBadge.textContent = 'Checking Wishlist Status...';
                    wishlistBtn.textContent = 'Setup Wishlist';
                    wishlistBtn.disabled = true;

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

                if (!wishlistBtn.dataset.statusUrl || inFlightWishlistCheck) {
                    return;
                }

                inFlightWishlistCheck = true;

                try {

                    const response = await shopifyAuthenticatedFetch(
                        wishlistBtn.dataset.statusUrl, {
                            method: 'GET',
                            credentials: 'same-origin',
                            headers: {
                                Accept: 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        }
                    );

                    const data = await response.json();

                    if (
                        response.status === 403 &&
                        (data.code === 'UPGRADE_REQUIRED' ||
                            data.error === 'UPGRADE_REQUIRED')
                    ) {

                        wishlistBtn.dataset.upgradeUrl = data.upgrade_url || '';

                        wishlistStatusBadge.textContent = '';// 'Wishlist Available on Pro';
                        wishlistStatusBadge.classList.remove('is-active');
                        wishlistStatusBadge.classList.add('is-inactive');

                        wishlistBtn.disabled = false;
                        wishlistBtn.textContent = 'Activate Free Plan';

                        return;
                    }

                    if (!response.ok || !data.success) {
                        throw new Error(
                            data.message || `Status check HTTP error ${response.status}`
                        );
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

            wishlistBtn.addEventListener('click', async function() {

                if (wishlistBtn.dataset.upgradeUrl) {
                    window.top.location.href = wishlistBtn.dataset.upgradeUrl;
                    return;
                }

                if (wishlistBtn.disabled) return;

                setWishlistUI('preparing');

                try {

                    const response = await shopifyAuthenticatedFetch(
                        wishlistBtn.dataset.url, {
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
                        }
                    );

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

                        throw new Error(
                            data.message || `Request failed: ${response.status}`
                        );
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

                        const pageHandle = data.page && data.page.handle ?
                            data.page.handle :
                            'wishlist';

                        parsedUrl.searchParams.set(
                            'previewPath',
                            '/pages/' + pageHandle
                        );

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

                    AppNotice.error(
                        error.message || 'Wishlist setup failed. Please try again.',
                        'Wishlist Setup Failed'
                    );

                    setWishlistUI(
                        currentWishlistStatus !== 'unknown' ?
                        currentWishlistStatus :
                        'not_configured'
                    );
                }
            });

            setWishlistUI('checking');
            checkWishlistStatus();
        }

        function initWishlistMobileAccordion() {
            const container = document.getElementById('waMobileProductAccordion');
            if (!container || container.dataset.bound === '1') return;

            container.dataset.bound = '1';

            container.addEventListener('click', function(event) {
                const trigger = event.target.closest('.wa-acc-trigger');
                if (!trigger || !container.contains(trigger)) return;

                const currentCard = trigger.closest('.wa-acc-card');
                const currentBody = currentCard ? currentCard.querySelector('.wa-acc-body') : null;
                if (!currentCard || !currentBody) return;

                const isOpening = !currentCard.classList.contains('is-open');

                // Close other open cards for clean accordion behavior
                container.querySelectorAll('.wa-acc-card.is-open').forEach(function(card) {
                    if (card === currentCard) return;
                    card.classList.remove('is-open');
                    const btn = card.querySelector('.wa-acc-trigger');
                    const body = card.querySelector('.wa-acc-body');
                    if (btn) btn.setAttribute('aria-expanded', 'false');
                    if (body) body.hidden = true;
                });

                currentCard.classList.toggle('is-open', isOpening);
                trigger.setAttribute('aria-expanded', isOpening ? 'true' : 'false');
                currentBody.hidden = !isOpening;
            });
        }

        initWishlistHeader();
        initWishlistMobileAccordion();

        if (!window._wishlistHeaderObserver) {
            window._wishlistHeaderObserver = new MutationObserver(function() {
                initWishlistHeader();
                initWishlistMobileAccordion();
            });

            window._wishlistHeaderObserver.observe(document.body, {
                childList: true,
                subtree: true
            });
        }

        initWishlistHeader();
        initWishlistMobileProductDropdown();

        // Support Shopify SPA header/content replacement
        if (!window._wishlistHeaderObserver) {

            window._wishlistHeaderObserver = new MutationObserver(function() {
                initWishlistHeader();
                initWishlistMobileProductDropdown();
            });

            window._wishlistHeaderObserver.observe(document.body, {
                childList: true,
                subtree: true
            });
        }

    })();
</script>

@endsection