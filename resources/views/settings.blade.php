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
            <div class="userform"
                 style="@if(!empty($data['user_email']) && substr($data['user_email'], 0, 9) !== 'no-reply@') display:none; @endif">
                <!-- Email Registration Toggle Wrapper -->
                <div id="skynetEmailToggleWrapper" style="display:block;">
            
                    <!-- Toggle Bar -->
                    <div class="skynet-email-toggle-bar">
            
                        <span class="skynet-email-toggle-label">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 width="18"
                                 height="18"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 style="vertical-align:middle;margin-right:6px;">
                                <path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9
                                2-2V6c0-1.1-.9-2-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z"
                                      fill="#420083"/>
                            </svg>
            
                            Please Enter Your Email for further Scanning Reports.
                        </span>
            
                        <button
                            id="skynetEmailToggleBtn"
                            class="skynet-email-toggle-btn"
                            type="button"
                            onclick="window._skynetToggleEmailForm(event)">
            
                            <span id="skynetEmailToggleBtnText">
                                Add Email
                            </span>
            
                            <svg id="skynetEmailToggleArrow"
                                 xmlns="http://www.w3.org/2000/svg"
                                 width="12"
                                 height="12"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 style="margin-left:6px;transition:transform .25s;">
            
                                <path d="M7 10l5 5 5-5H7z"
                                      fill="currentColor"/>
                            </svg>
            
                        </button>
            
                    </div>
            
                    <!-- Email Form -->
                    <div id="skynetEmailFormPanel"
                         class="skynet-email-form-panel"
                         style="display:none;">
            
                        <div class="skynet-email-form-inner">
            
                            <h3 class="skynet-email-form-title">
                                Register Your Details
                            </h3>
            
                            <div id="skynetEmailFormError"
                                 class="skynet-email-form-error"
                                 style="display:none;"></div>
            
                            <div id="skynetEmailFormSuccess"
                                 class="skynet-email-form-success"
                                 style="display:none;"></div>
            
                            <div class="skynet-email-form-row">
            
                                <label class="skynet-email-form-label"
                                       for="skynetRegName">
                                    Full Name
                                    <span style="color:#e53e3e;">*</span>
                                </label>
            
                                <input
                                    id="skynetRegName"
                                    class="skynet-email-form-input"
                                    type="text"
                                    placeholder="Enter your full name"
                                    autocomplete="name">
            
                            </div>
            
                            <div class="skynet-email-form-row">
            
                                <label class="skynet-email-form-label"
                                       for="skynetRegEmail">
                                    Email Address
                                    <span style="color:#e53e3e;">*</span>
                                </label>
            
                                <input
                                    id="skynetRegEmail"
                                    class="skynet-email-form-input"
                                    type="email"
                                    placeholder="Enter your email address"
                                    autocomplete="email">
            
                            </div>
            
                            <div class="skynet-email-form-actions">
            
                                <button
                                    id="skynetRegSaveBtn"
                                    class="skynet-email-save-btn"
                                    type="button"
                                    onclick="window._skynetSaveEmail(event)">
            
                                    <span id="skynetRegSaveBtnText">
                                        Save
                                    </span>
            
                                    <svg id="skynetRegSaveSpinner"
                                         xmlns="http://www.w3.org/2000/svg"
                                         width="16"
                                         height="16"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         style="display:none;margin-left:8px;animation:skynet-spin .8s linear infinite;">
            
                                        <circle
                                            cx="12"
                                            cy="12"
                                            r="10"
                                            stroke="currentColor"
                                            stroke-width="3"
                                            stroke-dasharray="31.4"
                                            stroke-dashoffset="10"/>
            
                                    </svg>
            
                                </button>
            
                                <button
                                    class="skynet-email-cancel-btn"
                                    type="button"
                                    onclick="window._skynetToggleEmailForm(event)">
                                    Cancel
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <!-- ═══ END OF COMPONENT ═══ -->
            <!-- Section 1-->
            <div id="section1">
                <div class="dialog-off-canvas-main-canvas" data-off-canvas-main-canvas>
                    <div id="page-wrapper">
                        <div id="page">
                            <div id="main-wrapper" class="layout-main-wrapper clearfix">
                                <div id="main" class="container">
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
                                                                                @if(!empty($data['is_expired']) && $data['is_expired'] == 1)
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
    
     
    /**
		 * _skynetToggleEmailForm
		 * Show or hide the email registration form panel (accordion toggle).
		 */
		window._skynetToggleEmailForm = function _skynetToggleEmailForm(e) {
			if (e) e.preventDefault();

			const wrapper = document.getElementById('skynetEmailToggleWrapper');
			const panel   = document.getElementById('skynetEmailFormPanel');
			if (!wrapper || !panel) return;

			const isOpen = wrapper.classList.contains('skynet-form-open');
			if (isOpen) {
				panel.style.display = 'none';
				wrapper.classList.remove('skynet-form-open');
			} else {
				panel.style.display = 'block';
				wrapper.classList.add('skynet-form-open');
				// Clear previous messages on each open
				const errEl = document.getElementById('skynetEmailFormError');
				const okEl  = document.getElementById('skynetEmailFormSuccess');
				if (errEl) errEl.style.display = 'none';
				if (okEl)  okEl.style.display  = 'none';
			}
		};

		/**
		 * _skynetSaveEmail
		 * Validate name + email, then call registerDomain() API.
		 * On success: hide the entire toggle wrapper (email is now set).
		 *
		 * NOTE: In production this calls the real registerDomain() function
		 * which posts FormData to skynetaccessibilityscan.com.
		 * In this standalone demo it calls _demoRegisterDomain() instead.
		 */

		window._skynetSaveEmail = async function _skynetSaveEmail(e) {
			if (e) e.preventDefault();

			const nameInput  = document.getElementById('skynetRegName');
			const emailInput = document.getElementById('skynetRegEmail');
			const errEl      = document.getElementById('skynetEmailFormError');
			const okEl       = document.getElementById('skynetEmailFormSuccess');
			const saveBtn    = document.getElementById('skynetRegSaveBtn');
			const saveTxt    = document.getElementById('skynetRegSaveBtnText');
			const spinner    = document.getElementById('skynetRegSaveSpinner');

			// Clear previous error state
			[nameInput, emailInput].forEach(el => el && el.classList.remove('skynet-input-error'));
			if (errEl) errEl.style.display = 'none';
			if (okEl)  okEl.style.display  = 'none';

			// ── Validate ──
			const name  = (nameInput  && nameInput.value.trim())  || '';
			const email = (emailInput && emailInput.value.trim()) || '';
			let hasError = false;

			if (!name) {
				nameInput && nameInput.classList.add('skynet-input-error');
				hasError = true;
			}
			const emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
			if (!email || !emailRe.test(email)) {
				emailInput && emailInput.classList.add('skynet-input-error');
				hasError = true;
			}
			if (hasError) {
				if (errEl) {
					errEl.textContent = 'Please enter a valid name and email address.';
					errEl.style.display = 'block';
				}
				return;
			}

			// ── Show loading state ──
			if (saveBtn) saveBtn.disabled = true;
			if (saveTxt) saveTxt.textContent = 'Saving…';
			if (spinner) spinner.style.display = 'inline-block';

			try {
				const websiteUrl = window.location.origin;
				let domain = '';
				try { domain = new URL(websiteUrl).hostname; }
				catch (_) { domain = websiteUrl.replace(/^https?:\/\//, '').split('/')[0]; }

				const userInfo = { name, email };

				// In production: await registerDomain(websiteUrl, userInfo, domain);
				// In this demo:
				await _skynetRegisterUser(websiteUrl, userInfo, domain);

				// ── Success ──
				if (okEl) {
					okEl.textContent = 'Email registered successfully!';
					okEl.style.display = 'block';
				}
				setTimeout(function () {
					const wrapper = document.getElementById('skynetEmailToggleWrapper');
					const parent = wrapper?.closest('.userform');
					const divider = document.querySelector('.divider');

					if (parent) {
						parent.style.display = 'none';
					}

					if (divider) {
						divider.style.display = 'none';
					}
				}, 1200);

			} catch (err) {
				const msg = (err && err.message) ? err.message : 'Registration failed. Please try again.';
				if (errEl) {
					errEl.textContent = msg;
					errEl.style.display = 'block';
				}
			} finally {
				if (saveBtn) saveBtn.disabled = false;
				if (saveTxt) saveTxt.textContent = 'Save & Register';
				if (spinner) spinner.style.display = 'none';
			}
		};

		/**
		 * _skynetHandleEmailToggle
		 * Called after user-info fetch. Shows wrapper if email is missing/fallback.
		 */
		function _skynetHandleEmailToggle(userInfoResponse) {
			const wrapper = document.getElementById('skynetEmailToggleWrapper');
			if (!wrapper) return;

			const parent = wrapper.closest('.userform');
			const email = userInfoResponse?.email || "";
			const isFallback =
					!email ||
					email.startsWith("no-reply@");

			if (parent) {
				parent.style.display = isFallback ? "block" : "none";
			}
		}

		/* ─────────────────────────────────────────────
           DEMO HELPERS — not part of the production module
        ───────────────────────────────────────────── */

		/** Simulates a 1.2 s network delay, then resolves successfully */
		function _skynetRegisterUser(websiteUrl, userInfo, domain) {

            if (!window.appData || !appData.websiteId || !appData.userId) {
                return Promise.reject(new Error("Missing appData (websiteId/userId)"));
            }
        
            const body = new URLSearchParams({
                website_id: appData.websiteId,
                user_id: appData.userId,
                name: userInfo.name,
                email: userInfo.email,
            });
            console.log("appData:", window.appData);
            return fetch("https://skynetaccessibilityscan.com/api/update-user", {
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded",
                },
                body: body,
            })
            .then(async res => {
                const text = await res.text();
        
                try {
                    const json = JSON.parse(text);
        
                    if (!res.ok) {
                        throw new Error(json.message || "API Error");
                    }
        
                    return json;
        
                } catch (e) {
                    console.error("Invalid response:", text);
                    throw new Error("Invalid server response");
                }
            });
        }

		function skynetReset() {
			const wrapper  = document.getElementById('skynetEmailToggleWrapper');
			const panel    = document.getElementById('skynetEmailFormPanel');
			const errEl    = document.getElementById('skynetEmailFormError');
			const okEl     = document.getElementById('skynetEmailFormSuccess');
			const nameInp  = document.getElementById('skynetRegName');
			const emailInp = document.getElementById('skynetRegEmail');

			wrapper.style.display = 'block';
			panel.style.display   = 'none';
			wrapper.classList.remove('skynet-form-open');
			errEl.style.display   = 'none';
			okEl.style.display    = 'none';
			nameInp.value         = '';
			emailInp.value        = '';
			[nameInp, emailInp].forEach(el => el.classList.remove('skynet-input-error'));
		}

		function scanSimulateSuccess() {
			_skynetHandleEmailToggle({ email: 'user@example.com' });
		}

		function scanSimulateError() {
			// Temporarily override so it always rejects
			const orig = window._skynetRegisterUser;
			window._skynetRegisterUser = () =>
					new Promise((_, reject) =>
							setTimeout(() => reject(new Error('Registration failed. Please try again.')), 800));

			// Open the form first if not open
			const wrapper = document.getElementById('skynetEmailToggleWrapper');
			if (!wrapper.classList.contains('skynet-form-open')) {
				window._skynetToggleEmailForm(null);
			}

			// Fill in valid-looking data so validation passes
			document.getElementById('skynetRegName').value  = 'Test User';
			document.getElementById('skynetRegEmail').value = 'test@example.com';

			window._skynetSaveEmail(null).then(() => {
				window._skynetRegisterUser = orig;
			});
		}
</script>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
@endsection
