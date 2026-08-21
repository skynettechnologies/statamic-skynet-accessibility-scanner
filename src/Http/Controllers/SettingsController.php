<?php

namespace Skynettechnologies\SkynetAccessibilityScanner\Http\Controllers;

use Statamic\Http\Controllers\CP\CpController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Statamic\Facades\User;

class SettingsController extends CpController
{
    public function index(Request $request)
    {
        $domain = $request->getHost();
        $base64Domain = base64_encode($domain);
        $data = [];
        $message = '';
        $user = User::current();
        $adminName = $user ? $user->name() : $domain;
        $adminEmail = $user? $user->email(): 'no-reply@' . $request->getHost();

        try {
            // --- 1. Register Domain ---
            $registerPayload = [
                'website'         => $base64Domain,
                'platform'        => 'Statamic',
                'is_trial_period' => 1,
                'name'            => $adminName,
                'email'           => $adminEmail,
                'company_name'    => $domain,
                'package_type'    => '25-pages'
            ];

            $registerResponse = $this->curlPost(
                'https://skynetaccessibilityscan.com/api/register-domain-platform',
                $registerPayload
            );

            if (empty($registerResponse)) {
                $message .= "Domain registration failed. ";
            } else {
                $message .= "Domain registered successfully. ";
            }
            $remoteUserId = $registerResponse['Data']['id'] ?? $registerResponse['website_data']['user_id'] ?? null;

            // --- 2. Update User Details ---
            if ($remoteUserId) {
                $updateUserPayload = [
                    'user_id'      => $remoteUserId,
                    'name'         => $adminName,
                    'email'        => $adminEmail,
                    'company_name' => $domain,
                    'website'      => $domain,
                    'phone'        => '',
                ];

                $updateResponse = $this->curlPostJson(
                    'https://skynetaccessibilityscan.com/api/update-user',
                    $updateUserPayload
                );

                if (isset($updateResponse['error']['email']) &&
                    str_contains(strtolower($updateResponse['error']['email'][0]), 'already been taken')) {
                    unset($updateUserPayload['email']);
                    $this->curlPostJson(
                        'https://skynetaccessibilityscan.com/api/update-user',
                        $updateUserPayload
                    );
                }
            }

            // --- 3. Get Scan Details ---
            $scanDetailResponse = $this->curlPost(
                'https://skynetaccessibilityscan.com/api/get-scan-detail',
                ['website' => $base64Domain]
            );
            if (!empty($scanDetailResponse['data'][0])) {
                $row = $scanDetailResponse['data'][0];
                $data = [
                    'domain' => $row['domain'] ?? '',
                    'fav_icon' => $row['fav_icon'] ?? '',
                    'url_scan_status' => $row['url_scan_status'] ?? 0,
                    'scan_status'=> $row['scan_status'] ?? 0,
                    'total_selected_pages' => $row['total_selected_pages'] ?? 0,
                    'total_last_scan_pages' => $row['total_last_scan_pages'] ?? 0,
                    'total_pages' => $row['total_pages'] ?? 0,
                    'last_url_scan' => $row['last_url_scan'] ?? 0,
                    'total_scan_pages' => $row['total_scan_pages'] ?? 0,
                    'last_scan' => $row['last_scan'] ?? null,
                    'next_scan_date' => $row['next_scan_date'] ?? null,
                    'success_percentage' => $row['success_percentage'] ?? '0',
                    'scan_violation_total' => $row['scan_violation_total'] ?? '0',
                    'total_violations' => $row['total_violations'] ?? 0,
                    'package_name' => $row['name'] ?? '',
                    'package_id' => $row['package_id'] ?? '',
                    'page_views' => $row['page_views'] ?? '',
                    'package_price' => $row['package_price'] ?? '',
                    'subscr_interval' => $row['subscr_interval'] ?? '',
                    'end_date' => $row['end_date'] ?? '',
                    'cancel_date' => $row['cancel_date'] ?? '',
                    'website_id' => $row['website_id'] ?? '',
                    'paypal_subscr_id' => $row['paypal_subscr_id'] ?? '',
                    'is_trial_period' => $row['is_trial_period'] ?? '',
                    'dashboard_link' => $row['dashboard_link'] ?? $scanDetailResponse['dashboard_link'] ?? '',
                    'total_fail_sum' => $row['total_fail_sum'] ?? '',
                    'is_expired' => $row['is_expired'] ?? '',
                ];
                $data['user_email'] = $scanDetailResponse['userData']['email'] ?? '';
                $data['user_id']    = $scanDetailResponse['userData']['id'] ?? '';
            }

            // --- 4. Scan Count ---
            $scanCountResponse = $this->curlPost(
                'https://skynetaccessibilityscan.com/api/get-scan-count',
                ['website' => $base64Domain]
            );

            $withRem = $scanCountResponse['scan_details']['with_remediation'] ?? [];
            $withoutRem = $scanCountResponse['scan_details']['without_remediation'] ?? [];
            $widgetPurchased = $scanCountResponse['widget_purchased'] ?? false;
            
            if (
                $widgetPurchased === false ||
                $widgetPurchased === "false" ||
                $widgetPurchased == 0
            ) {
                $data['scan_details'] = [
                    'with_remediation' => $withoutRem,
                ];
            } else {
                $data['scan_details'] = [
                    'with_remediation' => $withRem,
                ];
            }

            // --- 5. Package List ---
            $packageResponse = $this->curlPostJson(
                'https://skynetaccessibilityscan.com/api/packages-list',
                ['website' => $base64Domain]
            );
            $allowedNames = ['Small Site', 'Medium Site', 'Large Site', 'Extra Large Site'];
            $plans = [];
            $activePackageId = $data['package_id'] ?? '';
            $activeInterval  = $data['subscr_interval'] ?? '';
            $websiteId = (string)($data['website_id'] ?? '');

            $today = now()->timezone('UTC')->toDateString();

            // --- 6. Determine active/expired ---
            if (!empty($packageResponse['current_active_package'])) {
                foreach ($packageResponse['current_active_package'] as $key => $package) {
                    if ((string)$key === $websiteId) {
                        $endDate = !empty($package['end_date']) ? new \DateTime($package['end_date'], new \DateTimeZone('UTC')) : null;
                        if ($endDate && $endDate->format('Y-m-d') === $today) {
                            if (!empty($packageResponse['expired_package_detail'][$websiteId])) {
                                $expiredPackage = $packageResponse['expired_package_detail'][$websiteId];
                                $data['expired_package'] = $expiredPackage;
                                $activePackageId = $expiredPackage['package_id'] ?? '';
                                $activeInterval  = $expiredPackage['subscr_interval'] ?? '';
                            }
                        } else {
                            $activePackageId = $package['package_id'] ?? '';
                            $activeInterval  = $package['subscr_interval'] ?? '';
                        }
                        break;
                    }
                }
            } elseif (!empty($packageResponse['expired_package_detail'])) {
                if (!empty($packageResponse['expired_package_detail'][$websiteId])) {
                    $expiredPackage = $packageResponse['expired_package_detail'][$websiteId];
                    $data['expired_package'] = $expiredPackage;
                    $activePackageId = $expiredPackage['package_id'] ?? '';
                    $activeInterval  = $expiredPackage['subscr_interval'] ?? '';
                }
            }

            // --- Final price ---
            if (!empty($packageResponse['current_active_package'])) {
                $firstKey = array_key_first($packageResponse['current_active_package']);
                if ($firstKey !== null) {
                    $data['final_price'] = $packageResponse['current_active_package'][$firstKey]['final_price'] ?? 0;
                }
            } elseif (!empty($packageResponse['expired_package_detail'])) {
                $firstKey = array_key_first($packageResponse['expired_package_detail']);
                $data['final_price'] = $packageResponse['expired_package_detail'][$firstKey]['final_price'] ?? 0;
            }


            // --- 7. Violation Action Link ---
            $violationResponse = $this->curlPost(
                'https://skynetaccessibilityscan.com/api/generate-plan-action-link',
                [
                    'website_id' => $websiteId,
                    'current_package_id' => $activePackageId,
                    'action' => 'violation'
                ]
            );
            $data['violation_link'] = $violationResponse['action_link'] ?? '#';

            // --- 8. Filter plans ---
            foreach ($packageResponse['Data'] ?? [] as $plan) {
                if (isset($plan['name']) && in_array($plan['name'], $allowedNames)) {
                    $packageId = $plan['id'] ?? null;
                    if (!$packageId) continue;

                    $action = 'upgrade';
                    if ($packageId == $activePackageId) {
                        $plan['interval'] = $activeInterval;
                        $endDateStr = $data['end_date'] ?? '';
                        if ($endDateStr) {
                            $endDate = new \DateTime($endDateStr, new \DateTimeZone('UTC'));
                            $action = ($today <= $endDate) ? 'cancel' : 'upgrade';
                        } else {
                            $action = 'cancel';
                        }
                    }
                    $plan['action'] = $action;
                    $data['activePackageId'] = $activePackageId;
                    $data['packageId'] = $packageId;
                    $data['websiteId'] = $websiteId;

                    $plans[] = $plan;
                }
            }
            $data['plans'] = $plans;
        } catch (\Exception $e) {
            $message = "Error: " . $e->getMessage();
        }
        return view('skynettechnologies/statamic-skynet-accessibility-scanner::settings', compact('data', 'message'));
    }


    /**
     * cURL POST request with form-data
     */
    private function curlPost(string $url, array $fields): array
    {
        $ch = curl_init($url);

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => http_build_query($fields),
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_HTTPHEADER     => [
                'Accept: application/json',
                'Content-Type: application/x-www-form-urlencoded',
            ],
            CURLOPT_TIMEOUT => 30,
        ]);

        $response = curl_exec($ch);

        if ($response === false) {
            curl_close($ch);
            return [];
        }

        curl_close($ch);

        $decoded = json_decode($response, true);

        return is_array($decoded) ? $decoded : [];
    }


    /**
     * cURL POST request with JSON payload
     */
    private function curlPostJson(string $url, array $payload): array
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode($payload),
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
            CURLOPT_SSL_VERIFYPEER => false,
        ]);

        $response = curl_exec($ch);
        if ($response === false) {
            curl_close($ch);
            return [];
        }
        curl_close($ch);
        $jsonStart = strpos($response, '{');
        if ($jsonStart === false) {
            return [];
        }

        $decoded = json_decode(substr($response, $jsonStart), true);
        return is_array($decoded) ? $decoded : [];
    }
}
