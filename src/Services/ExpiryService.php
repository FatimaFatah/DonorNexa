<?php

namespace DonorNexa\Services;

use DonorNexa\Repositories\MatchRepository;
use DonorNexa\Repositories\NotificationRepository;
use DonorNexa\Repositories\RequestRepository;
use DonorNexa\Repositories\SettingRepository;

class ExpiryService
{
    private const INTERVAL_SECONDS = 60;

    public static function run(): void
    {
        $last = (int) (SettingRepository::all()['last_maintenance'] ?? 0);

        if (time() - $last < self::INTERVAL_SECONDS) {
            return;
        }

        SettingRepository::set('last_maintenance', (string) time());
        $cfg = SettingRepository::ints();

        foreach (RequestRepository::expireDue() as $requestId) {
            RequestRepository::setStatus($requestId, 'expired');

            foreach (MatchRepository::markNoResponse($requestId) as $donorId) {
                NotificationRepository::add($donorId, 'No response: a request you were notified about has expired.');
            }

            AuditService::log('request_expired', 'blood_request', $requestId, 'open', 'expired');
        }

        foreach (RequestRepository::criticalNeedingPool() as $requestId) {
            RequestRepository::growPool($requestId, $cfg['critical_pool_growth'] ?? 5);

            if (MatchingService::notifyPool($requestId) > 0) {
                AuditService::log('pool_expanded', 'blood_request', $requestId, null, 'critical');
            }
        }
    }
}