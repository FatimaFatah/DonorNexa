<?php

namespace DonorNexa\Services;

use DonorNexa\Core\Auth;
use DonorNexa\Repositories\AuditRepository;

class AuditService
{
    public static function log(
        string $action,
        string $entity,
        ?int $entityId = null,
        ?string $old = null,
        ?string $new = null,
        ?int $userId = null
    ): void {
        AuditRepository::insert(
            $userId ?? Auth::id(),
            $action,
            $entity,
            $entityId,
            $old,
            $new,
            $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1'
        );
    }
}
