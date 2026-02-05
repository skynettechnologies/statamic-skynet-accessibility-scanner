@extends('statamic::layout')
@section('title', __('SkynetAccessibility Scanner'))
@section('wrapper_class', 'max-w-3xl')
@section('meta')
    <meta name="description" content="" />
    <link rel="mask-icon" href="" />
    <meta name="Generator" content="Drupal 9 (https://www.drupal.org)" />
    <meta name="MobileOptimized" content="width" />
    <meta name="HandheldFriendly" content="true" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <link rel="icon" href="https://www.skynettechnologies.com/sites/default/files/favicon_0.webp" type="image/png" />
@endsection
@section('content')
<head>
    <meta charset="utf-8" />
    <link href="{{ asset('assets/skynetaccessibilityscanner/css/skynetaccessibilityscanner.css') }}" rel="stylesheet" />
</head>
<body class="layout-no-sidebars has-featured-top page-node-1860 path-node node--type-page scrolled scrolldown">
<div class="container">
    <div class="row">
        <div class="col-xs-12 margin-top">
            <!-- Section 1-->
            <div id="section1">
                {{--<a href="#main-content" class="visually-hidden focusable skip-link"> Skip to main content </a>--}}
                <div class="dialog-off-canvas-main-canvas" data-off-canvas-main-canvas>
                    <div id="page-wrapper">
                        <div id="page">
                            <div id="main-wrapper" class="layout-main-wrapper clearfix">
                                <div id="main-content" class="container">
                                    <div class="row row-offcanvas row-offcanvas-left clearfix access-check">
                                        <main class="main-content col" id="content" role="main">
                                            <section class="section">
                                                <div id="main-content" tabindex="-1"></div>
                                                <div id="block-skynettechnologies-content" class="block block-system block-system-main-block">
                                                    <div class="content">
                                                        <article data-history-node-id="529" class="node node--type-page node--view-mode-full clearfix">
                                                            <div class="node__content clearfix ">
                                                                <div class="scanning-monitoring-app">
                                                                    <div class="scans">
                                                                        <p class="title">My Scans</p>
                                                                        <!-- Status Section -->
                                                                        <section class="status">
                                                                            <div class="page-background"></div>
                                                                            {{-- ✅ Scan Score Card --}}
                                                                            <div class="status-card">
                                                                                <span class="status-title">Scan Score</span>
                                                                                @if(!empty($data['is_expired'] && $data['is_expired'] == 1))
                                                                                    <span class="status-value status-inactive">N/A</span>
                                                                                @elseif(($data['scan_violation_total'] ?? 0) == 0)
                                                                                    <span class="status-value status-inactive">N/A</span>
                                                                                @else
                                                                                    <span class="status-value status-progress" style="cursor:pointer;" onclick="showDetails()">
                                                                                        {{ $data['success_percentage'] ?? 0 }}%
                                                                                        <div class="progress-bar">
                                                                                            <div class="progress-fill" style="width: {{ $data['success_percentage'] ?? 0 }}%;"></div>
                                                                                        </div>
                                                                                        <div class="violations">
                                                                                            Violations:
                                                                                            <span class="status-value" style="font-size:15px;">
                                                                                                {{ $data['total_fail_sum'] ?? 0 }}
                                                                                            </span>
                                                                                        </div>
                                                                                    </span>
                                                                                @endif
                                                                            </div>

                                                                            {{-- ✅ Last Scanned Card --}}
                                                                            <div class="status-card">
                                                                                <span class="status-title">Last Scanned</span>
                                                                                @if(($data['url_scan_status'] ?? 0) < 2)
                                                                                    <span class="status-value status-inactive">
                                                                                        <img src="{{ asset('assets/skynetaccessibilityscanner/images/not-shared.svg') }}" alt="" title="Not Started">
                                                                                        Not Started
                                                                                        </span>

                                                                                @elseif(($data['scan_status'] ?? 0) == 0)
                                                                                    <span class="status-value status-inactive">
                                                                                            <img src="{{ asset('assets/skynetaccessibilityscanner/images/not-shared.svg') }}" alt="" title="Not Started">
                                                                                            Not Started
                                                                                        </span>
                                                                                @elseif(in_array(($data['scan_status'] ?? 0), [1,2]))
                                                                                    <span class="status-value status-inactive">
                                                                                            <img src="{{ asset('assets/skynetaccessibilityscanner/images/not-shared.svg') }}" alt="" title="Scanning in process">
                                                                                            Scanning<br>
                                                                                            {{ $data['total_scan_pages'] ?? 0 }}/{{ $data['total_selected_pages'] ?? 0 }}
                                                                                        </span>
                                                                                @elseif(($data['scan_status'] ?? 0) == 3)
                                                                                    <span class="status-value status-active">
                                                                                            {{ $data['total_scan_pages'] ?? 0 }} Pages<br>
                                                                                            @if(!empty($data['last_scan']))
                                                                                            {{ \Carbon\Carbon::parse($data['last_scan'])->format('F jS Y') }}
                                                                                        @endif
                                                                                        </span>
                                                                                @endif
                                                                            </div>
                                                                        </section>


                                                                        <hr class="divider">
                                                                        <!-- Plan Section -->
                                                                        <section class="plan">
                                                                            <div class="page-background"></div>
                                                                            <div class="plan-info">
                                                                                <div class="plans-left">
                                                                                    <span class="plan-type free">
                                                                                        <div class="icon-circle">
                                                                                            <img src="{{ asset('assets/skynetaccessibilityscanner/images/round.svg') }}" alt="" height="20" width="20">
                                                                                        </div>
                                                                                        @php
                                                                                            $is_expired = isset($data['is_expired']) && $data['is_expired'] == 1;
                                                                                            // Cancel logic
                                                                                            $today = date('Y-m-d');
                                                                                            $cancel = isset($data['cancel_date']) ? substr($data['cancel_date'], 0, 10) : '';
                                                                                            $cancelCheck = ($cancel && $cancel <= $today);
                                                                                            // Cancelled badge logic (same as PHP)
                                                                                            $isCancelled = $cancelCheck || $is_expired;
                                                                                        @endphp
                                                                                        {{-- PLAN TITLE --}}
                                                                                        <span>
                                                                                            @if($is_expired)
                                                                                                <span style="color:#9F0000;font-weight:700;">Your Plan has Expired</span>
                                                                                            @else
                                                                                                @if(!empty($data['is_trial_period']) && $data['is_trial_period'] == 1)
                                                                                                    Free Plan
                                                                                                @else
                                                                                                    {{ $data['package_name'] ?? '' }} Plan
                                                                                                @endif

                                                                                        </span>
                                                                                        {{-- PLAN DESCRIPTION --}}
                                                                                        <span class="plan-desc">
                                                                                            <ul>
                                                                                                @if(!$is_expired)
                                                                                                    <li>Scan up to {{ $data['page_views'] ?? 0 }} Pages</li>
                                                                                                @endif
                                                                                            </ul>
                                                                                        </span>
                                                                                        {{-- BADGE (MATCH EXACT PHP COLORS) --}}
                                                                                        @php
                                                                                            // Cancel logic
                                                                                            $today = date('Y-m-d');
                                                                                            $cancel = isset($data['cancel_date']) ? substr($data['cancel_date'], 0, 10) : '';
                                                                                            $isExpired = !empty($data['is_expired']);
                                                                                            // Cancelled badge logic (same as PHP)
                                                                                            $isCancelled = ($cancel && $cancel <= $today) || $isExpired;
                                                                                        @endphp
                                                                                        <span class="plan-badge"
                                                                                              style="color: {{ $isCancelled ? '#940000' : 'green' }};
                                                                                                  background: {{ $isCancelled ? '#ffd1d1' : '#D1FFD3' }};">
                                                                                            {{ $isCancelled ? 'Cancelled Plan' : 'Current Plan' }}
                                                                                        </span>
                                                                                    </span>
                                                                                    @endif
                                                                                </div>

                                                                                {{-- RIGHT SIDE --}}
                                                                                <div class="plans-right">

                                                                                    {{-- RENEW / RENews ON / EXPIRED ON TEXT --}}
                                                                                    <span class="plan-renewal">
                                                                                        @php
                                                                                            $today = date('Y-m-d');
                                                                                            $cancelDate = !empty($data['cancel_date']) ? substr($data['cancel_date'],0,10) : '';
                                                                                            $isCancelledRight = ($cancelDate && $cancelDate <= $today);
                                                                                            $isExpiredRight = isset($data['is_expired']) && $data['is_expired'] == 1;
                                                                                            $formattedDate = !empty($data['end_date'])
                                                                                                ? \Carbon\Carbon::parse($data['end_date'])->format('F j, Y')
                                                                                                : '';
                                                                                        @endphp
                                                                                        @if(!$isExpiredRight)
                                                                                            {{-- Not expired --}}
                                                                                            @if(!empty($data['end_date']))
                                                                                                @if($isCancelledRight)
                                                                                                    Expires on: <strong>{{ $formattedDate }}</strong>
                                                                                                @else
                                                                                                    Renews on: <strong>{{ $formattedDate }}</strong>
                                                                                                @endif
                                                                                            @endif
                                                                                        @else
                                                                                            {{-- Already expired --}}
                                                                                            Expired on: <strong>{{ $formattedDate }}</strong>
                                                                                        @endif
                                                                                    </span>
                                                                                    {{-- RENEW / CANCEL BUTTON (MATCH EXACT PHP LOGIC) --}}
                                                                                    @php
                                                                                        $cancel = (!empty($data['cancel_date'])) ? substr($data['cancel_date'], 0, 10) : null;
                                                                                        $isExpiredFlag = isset($data['is_expired']) && $data['is_expired'] == 1;
                                                                                        if ($isExpiredFlag) {
                                                                                            $showRenew = true;
                                                                                        } elseif (!is_null($cancel)) {
                                                                                            $showRenew = true;
                                                                                        } elseif (!is_null($cancel) && $cancel <= $today) {
                                                                                            $showRenew = true;
                                                                                        } else {
                                                                                            $showRenew = false;
                                                                                        }
                                                                                    @endphp
                                                                                    <button
                                                                                        class="cancel-btn"
                                                                                        style="{{ $showRenew ? 'background-color:#420083;color:#fff;' : '' }}"
                                                                                        onclick="window.open('{{ !empty($data['dashboard_link']) ? $data['dashboard_link'] : '#' }}','_blank')">
                                                                                    {{ $showRenew ? 'Renew Plan' : 'Cancel Subscription' }}
                                                                                    </button>
                                                                                </div>
                                                                            </div>
                                                                        </section>
                                                                        <!-- Plan Section -->
                                                                        <!-- Pricing Section -->
                                                                        <section class="pricing">
                                                                            <div class="page-background"></div>
                                                                            {{-- Billing Switch --}}
                                                                            <div class="billing-toggle">
                                                                                <span class="label active" id="monthly-label">Pay Monthly</span>
                                                                                <label class="switch">
                                                                                    <input type="checkbox" id="billing-toggle">
                                                                                    <span class="slider"></span>
                                                                                </label>
                                                                                <span class="label" id="annual-label">Pay Annually</span>
                                                                                <span class="save">Save 20%</span>
                                                                            </div>
                                                                            <!-- Monthly Plans -->
                                                                            <div id="monthlyclass" class="monthlyclass">
                                                                                <div class="pricing-tiers">
                                                                                    @if(!empty($data['plans']))
                                                                                        @foreach($data['plans'] as $index => $plan)
                                                                                            @php
                                                                                                $icons = ['diamond.svg','pentagon.svg','hexagon.svg','hexagon.svg'];
                                                                                                $icon = $icons[$index] ?? 'default.svg';
                                                                                                // exact PHP logic
                                                                                                $is_expired = !empty($data['end_date']) &&
                                                                                                    (date('Y-m-d', strtotime($data['end_date'])) < date('Y-m-d'));
                                                                                                $is_current_month =
                                                                                                    (!$is_expired &&
                                                                                                     !empty($data['package_id']) &&
                                                                                                     $data['package_id'] == $plan['id'] &&
                                                                                                     $plan['interval'] == 'M');
                                                                                            @endphp
                                                                                            <div class="tier"
                                                                                                 data-plan-id="{{ $plan['id'] }}"
                                                                                                 data-annual-price="{{ $plan['price'] }}"
                                                                                                 data-monthly-price="{{ $plan['monthly_price'] }}">
                                                                                                <div class="pricing-top">
                                                                                                    <div class="pricing-header">
                                                                                                        <div class="icon-circle">
                                                                                                            <img src="{{ asset('assets/skynetaccessibilityscanner/images/'.$icon) }}" height="20" width="20" alt="">
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="pricing-info">
                                                                                                        <h3 class="tier-title">{{ $plan['name'] }}</h3>
                                                                                                        <p class="tier-pages">{{ $plan['page_views'] }} Pages</p>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <hr class="pricing-divider">
                                                                                                <div class="pricing-body">
                                                                                                    <p class="old-price">${{ $plan['strick_monthly_price'] }}</p>
                                                                                                    <p class="new-price">
                                                                                                        ${{ $plan['monthly_price'] }}
                                                                                                        <span class="per-year">/Monthly</span>
                                                                                                    </p>
                                                                                                </div>

                                                                                                {{-- Exact PHP button logic --}}
                                                                                                <button class="upgrade-btn{{ $is_current_month ? ' cancel-btnn' : '' }}"
                                                                                                        data-action="{{ $is_expired ? 'upgrade' : ($is_current_month ? 'cancel' : 'upgrade') }}"
                                                                                                        onclick="handleUpgradeClick('{{ $plan['id'] }}', this.dataset.action, 'M')">

                                                                                                    {{ $is_expired ? 'Upgrade' : ($is_current_month ? 'Cancel' : 'Upgrade') }}
                                                                                                </button>

                                                                                            </div>
                                                                                        @endforeach
                                                                                    @else
                                                                                        <p>No plans available.</p>
                                                                                    @endif

                                                                                </div>
                                                                            </div>

                                                                            <!-- Annual Plans -->
                                                                            <div id="annualclass" class="annualclass">
                                                                                <div class="pricing-tiers">

                                                                                    @if(!empty($data['plans']))
                                                                                        @foreach($data['plans'] as $index => $plan)

                                                                                            @php
                                                                                                $icons = ['diamond.svg','pentagon.svg','hexagon.svg','hexagon.svg'];
                                                                                                $icon = $icons[$index] ?? 'default.svg';

                                                                                                // exact PHP logic
                                                                                                $is_expired = !empty($data['end_date']) &&
                                                                                                    (date('Y-m-d', strtotime($data['end_date'])) < date('Y-m-d'));

                                                                                                $is_current_annual =
                                                                                                    (!$is_expired &&
                                                                                                     !empty($data['package_id']) &&
                                                                                                     $data['package_id'] == $plan['id'] &&
                                                                                                     $plan['interval'] == 'Y');
                                                                                            @endphp

                                                                                            <div class="tier"
                                                                                                 data-plan-id="{{ $plan['id'] }}"
                                                                                                 data-annual-price="{{ $plan['strick_price'] }}"
                                                                                                 data-monthly-price="{{ $plan['strick_monthly_price'] }}">

                                                                                                <div class="pricing-top">
                                                                                                    <div class="pricing-header">
                                                                                                        <div class="icon-circle">
                                                                                                            <img src="{{ asset('assets/skynetaccessibilityscanner/images/'.$icon) }}" height="20" width="20" alt="">
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="pricing-info">
                                                                                                        <h3 class="tier-title">{{ $plan['name'] }}</h3>
                                                                                                        <p class="tier-pages">{{ $plan['page_views'] }} Pages</p>
                                                                                                    </div>
                                                                                                </div>

                                                                                                <hr class="pricing-divider">

                                                                                                <div class="pricing-body">
                                                                                                    <p class="old-price">${{ $plan['strick_price'] }}</p>
                                                                                                    <p class="new-price">
                                                                                                        ${{ $plan['price'] }}
                                                                                                        <span class="per-year">/Year</span>
                                                                                                    </p>
                                                                                                </div>

                                                                                                {{-- Exact PHP button logic --}}
                                                                                                <button class="upgrade-btn{{ $is_current_annual ? ' cancel-btnn' : '' }}"
                                                                                                        data-action="{{ $is_expired ? 'upgrade' : ($is_current_annual ? 'cancel' : 'upgrade') }}"
                                                                                                        onclick="handleUpgradeClick('{{ $plan['id'] }}', this.dataset.action, 'Y')">

                                                                                                    {{ $is_expired ? 'Upgrade' : ($is_current_annual ? 'Cancel' : 'Upgrade') }}
                                                                                                </button>

                                                                                            </div>

                                                                                        @endforeach
                                                                                    @else
                                                                                        <p>No plans available.</p>
                                                                                    @endif

                                                                                </div>
                                                                            </div>

                                                                            <p class="pricing-contact">
                                                                                Are you looking for a custom plan or Enterprise plan? Contact us
                                                                                <a href="mailto:hello@skynettechnologies.com">hello@skynettechnologies.com</a>
                                                                            </p>
                                                                        </section>

                                                                        <hr class="divider">
                                                                        <!-- Help Section -->
                                                                        <section class="help">
                                                                            <p class="help-text">
                                                                                <strong>Facing any issues with SkynetAccessibility Scanner?</strong>
                                                                                Report a problem, we will get back to you very soon!
                                                                            </p>
                                                                            <a href="https://www.skynettechnologies.com/report-accessibility-problem" class="help-btn" target="_blank" rel="noopener noreferrer">Report a problem</a>
                                                                        </section>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </article>
                                                    </div>
                                                </div>
                                            </section>
                                        </main>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Section 1-->
            <!-- Section 2-->
            <!-- Violation Report data -->
            <div id="section2" style="display:none;">
                <div class="dialog-off-canvas-main-canvas" data-off-canvas-main-canvas>
                    <div id="page-wrapper">
                        <div id="page">
                            <div id="main-wrapper" class="layout-main-wrapper clearfix">
                                <div id="main" class="container">
                                    <div class="row row-offcanvas row-offcanvas-left clearfix access-check">
                                        <main class="main-content col" id="content" role="main">
                                            <section class="section">
                                                <div id="main-content" tabindex="-1"></div>
                                                <div id="block-skynettechnologies-content"
                                                     class="block block-system block-system-main-block">
                                                    <div class="content">
                                                        <article class="node node--type-page node--view-mode-full clearfix">
                                                            <div class="node__content clearfix">
                                                                <div class="scanning-monitoring-app">
                                                                    <div class="accessibility-report">
                                                                        <div class="report-date">
                                                                            <label for="report-date">Report Date:</label>
                                                                            <select id="report-date">
                                                                                <option selected>
                                                                                    {{ !empty($data['last_scan']) ? \Carbon\Carbon::parse($data['last_scan'])->format('jS F, Y') : '' }}
                                                                                </option>
                                                                            </select>
                                                                        </div>

                                                                        <section class="top-section">
                                                                            <div class="card score-card">
                                                                                <h3>Accessibility Score</h3>
                                                                                <div class="accessibility-score">
                                                                                    @php
                                                                                        $percentage = $data['success_percentage'] ?? 0;
                                                                                        if ($percentage < 50) {
                                                                                            $statusClass='not-compliant' ;
                                                                                            $statusText='Not Compliant' ;
                                                                                            } elseif ($percentage < 85) {
                                                                                            $statusClass='semi-compliant' ;
                                                                                            $statusText='Semi Compliant' ;
                                                                                            } else {
                                                                                            $statusClass='compliant' ;
                                                                                            $statusText='Compliant' ;
                                                                                            }
                                                                                    @endphp
                                                                                    <div class="score-value">{{ $percentage }}%</div>
                                                                                    <span class="status-text {{ $statusClass }}">{{ $statusText }}</span>
                                                                                </div>
                                                                                <div class="progress-bar">
                                                                                    <div class="progress-fill" style="width: {{ $percentage }}%;"></div>
                                                                                </div>
                                                                                <p class="note">
                                                                                    Automated Accessibility score has limitations.
                                                                                    We recommend Manual Accessibility Audit.
                                                                                </p>
                                                                            </div>

                                                                            <!-- Web Pages Scanned -->
                                                                            @php
                                                                                $totalScanPages = $data['total_scan_pages'] ?? 0;
                                                                                $totalPages = $data['total_pages'] ?? 0;
                                                                                $progressWidth = ($totalPages > 0) ? ($totalScanPages / $totalPages * 100) : 0;
                                                                            @endphp
                                                                            <div class="card pages-card">
                                                                                <h3>Web Pages Scanned</h3>
                                                                                <div class="pages-value">{{ $totalScanPages }}</div>
                                                                                <div class="progress-bar">
                                                                                    <div class="progress-fill" style="width: {{ $progressWidth }}%;"></div>
                                                                                </div>
                                                                                <p class="note">
                                                                                    {{ $totalScanPages }} pages scanned out of {{ $totalPages }}
                                                                                </p>
                                                                            </div>
                                                                        </section>

                                                                        <!-- WCAG Section -->
                                                                        <section class="wcag-section">
                                                                            <div class="wcag-header">
                                                                                <h3>WCAG 2.1/2.2</h3>
                                                                                <button onclick="window.open('{{ $data['violation_link'] ?? '#' }}', '_blank')" class="view-btn">
                                                                                    View all Violations <span> > </span>
{{--                                                                                    <svg xmlns="http://www.w3.org/2000/svg" width="6" height="10" viewBox="0 0 6 10" fill="none">--}}
{{--                                                                                        <path d="M6 5.00002C6 5.17924 5.92797 5.35843 5.78422 5.49507L1.25832 9.79486C0.970413 10.0684 0.503627 10.0684 0.21584 9.79486C-0.0719468 9.52145 -0.0719468 9.07807 0.21584 8.80452L4.22061 5.00002L0.21598 1.19549C-0.0718073 0.921968 -0.0718073 0.478632 0.21598 0.205242C0.503767 -0.0684128 0.970553 -0.0684128 1.25846 0.205242L5.78436 4.50496C5.92814 4.64166 6 4.82086 6 5.00002Z" fill="white" />--}}
{{--                                                                                    </svg>--}}
                                                                                </button>
                                                                            </div>

                                                                            <!-- Checks Grid -->
                                                                            <div class="checks-grid">
                                                                                <div class="check-card failed">
                                                                                    <span class="check-value">{{ $data['scan_details']['with_remediation']['total_fail'] ?? 0 }}</span>
                                                                                    <span class="check-label">Failed Checks</span>
                                                                                </div>
                                                                                <div class="check-card passed">
                                                                                    <span class="check-value">{{ $data['scan_details']['with_remediation']['total_success'] ?? 0 }}</span>
                                                                                    <span class="check-label">Passed Checks</span>
                                                                                </div>
                                                                                <div class="check-card na">
                                                                                    <span class="check-value">{{ $data['scan_details']['with_remediation']['severity_counts']['Not_Applicable'] ?? 0 }}</span>
                                                                                    <span class="check-label">N/A Checks</span>
                                                                                </div>
                                                                            </div>

                                                                            <hr class="divider">

                                                                            <!-- Violations Grid -->
                                                                            <div class="violations-grid">
                                                                                <div class="violation-card">
                                                                                    <span class="violation-title">Level A</span>
                                                                                    <span class="violation-count">{{ $data['scan_details']['with_remediation']['criteria_counts']['A'] ?? 0 }} violations</span>
                                                                                </div>
                                                                                <div class="violation-card">
                                                                                    <span class="violation-title">Level AA</span>
                                                                                    <span class="violation-count">{{ $data['scan_details']['with_remediation']['criteria_counts']['AA'] ?? 0 }} violations</span>
                                                                                </div>
                                                                                <div class="violation-card">
                                                                                    <span class="violation-title">Level AAA</span>
                                                                                    <span class="violation-count">{{ $data['scan_details']['with_remediation']['criteria_counts']['AAA'] ?? 0 }} violations</span>
                                                                                </div>
                                                                            </div>
                                                                        </section>

                                                                        <br>
                                                                        <button class="back-btn" onclick="goBack()">Back</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </article>
                                                    </div>
                                                </div>
                                            </section>
                                        </main>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Section 2 -->
        </div>
    </div>
</div>
<script>
    window.skynetData = @json($data ?? []);
    console.log("Skynet Data:", window.skynetData);

    function handleUpgradeClick(planId, actionType, interval) {
        const websiteId = "{{ $data['website_id'] ?? '' }}";
        const paypalSubscrId = "{{ $data['paypal_subscr_id'] ?? '' }}";

        // Force upgrade if PayPal subscription is missing
        if (!paypalSubscrId || paypalSubscrId === 'null') {
            actionType = 'upgrade';
        }

        const payload = {
            website_id: websiteId,
            current_package_id: "{{ $data['package_id'] ?? '' }}",
            action: actionType
        };

        if (actionType === 'upgrade') {
            payload.package_id = planId;
            payload.interval = interval;
        }

        const formBody = new URLSearchParams(payload).toString();
        const newWindow = window.open('', '_blank');

        fetch('https://skynetaccessibilityscan.com/api/generate-plan-action-link', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: formBody
        })
            .then(res => res.json())
            .then(data => {
                console.log("API Response:", data);
                const redirectUrl = data.action_link || data.url;
                if (redirectUrl) {
                    newWindow.location.href = redirectUrl;
                } else {
                    newWindow.close();
                    alert("No link returned from API");
                }
            })
            .catch(err => console.error("API Error:", err));
    }

    document.addEventListener('DOMContentLoaded', function() {
        const activeSubscrInterval = "{{ $data['subscr_interval'] ?? '' }}";
        const endDateStr = "{{ $data['end_date'] ?? '' }}";
        const paypalSubscrId = "{{ $data['paypal_subscr_id'] ?? '' }}";
        console.log(endDateStr);
        // Missing part added from PHP:
        const cancelDateStr = "{{ isset($data['cancel_date']) ? substr($data['cancel_date'],0,10) : '' }}";
        const todayStr = new Date().toISOString().split('T')[0]; // YYYY-MM-DD

        const toggle = document.getElementById("billing-toggle");
        const monthlyLabel = document.getElementById("monthly-label");
        const annualLabel = document.getElementById("annual-label");
        const monthlyclass = document.getElementById("monthlyclass");
        const annualclass = document.getElementById("annualclass");
        //  Expired check
        const isExpired = endDateStr && new Date(endDateStr) < new Date();
        //  Cancel check — only if cancelDateStr is not empty
        const isCancelToday = cancelDateStr && cancelDateStr <= todayStr;

        //  Update Upgrade/Cancel buttons
        function updateButtons(container) {
            container.querySelectorAll('.upgrade-btn').forEach(btn => {
                let planAction = btn.dataset.action;

                // If PayPal subscription ID is null or empty → force upgrade
                /*if (!paypalSubscrId || paypalSubscrId === 'null') {
                    planAction = 'upgrade';
                }*/
                // If plan expired OR cancel date is today/past → Upgrade
                if (isExpired || isCancelToday) {
                    btn.textContent = 'Upgrade';
                    btn.dataset.action = 'upgrade';
                    btn.classList.remove('cancel-btnn');
                } else {
                    if (planAction === 'cancel') {
                        btn.textContent = 'Cancel';
                        btn.dataset.action = 'cancel';
                        btn.classList.add('cancel-btnn');
                    } else {
                        btn.textContent = 'Upgrade';
                        btn.dataset.action = 'upgrade';
                        btn.classList.remove('cancel-btnn');
                    }
                }
            });
        }

        updateButtons(monthlyclass);
        updateButtons(annualclass);

        //  Toggle Monthly / Annual Plans
        function showMonthly() {
            toggle.checked = false;
            monthlyLabel.classList.add("active");
            annualLabel.classList.remove("active");
            monthlyclass.style.display = "block";
            annualclass.style.display = "none";
        }

        function showAnnual() {
            toggle.checked = true;
            monthlyLabel.classList.remove("active");
            annualLabel.classList.add("active");
            monthlyclass.style.display = "none";
            annualclass.style.display = "block";
        }

        if (activeSubscrInterval === 'Y') {
            showAnnual();
        } else {
            showMonthly();
        }

        toggle.addEventListener("change", () => {
            if (toggle.checked) showAnnual();
            else showMonthly();
        });
    });

    function showDetails() {
        document.getElementById("section1").style.display = "none";
        document.getElementById("section2").style.display = "block";
    }

    function goBack() {
        document.getElementById("section2").style.display = "none";
        document.getElementById("section1").style.display = "block";
    }
</script>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
@endsection
