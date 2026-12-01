<?php

namespace DonorNexa\Controllers;

use DonorNexa\Core\Pagination;
use DonorNexa\Core\Session;
use DonorNexa\Models\BloodRequest;
use DonorNexa\Models\Hospital;
use DonorNexa\Repositories\HospitalRepository;
use DonorNexa\Repositories\MatchRepository;
use DonorNexa\Repositories\NotificationRepository;
use DonorNexa\Repositories\RequestRepository;
use DonorNexa\Repositories\SettingRepository;
use DonorNexa\Services\AllocationService;
use DonorNexa\Services\AuditService;
use DonorNexa\Services\CompatibilityService;
use DonorNexa\Services\MatchingService;
use DonorNexa\Exceptions\ValidationException;

class HospitalController extends BaseController
{
    public function dashboard(): void
    {
        $user     = $this->requireRole('hospital');
        $hospital = $this->profileOrAbort($user['id']);

        $pager    = new Pagination(RequestRepository::countForHospital($user['id']), 8);
        $requests = RequestRepository::listForHospital(
            $user['id'],
            'r.created_at',
            'DESC',
            $pager->perPage,
            $pager->offset
        );

        $this->render('hospital/dashboard', [
            'pageTitle'     => 'Hospital Dashboard',
            'activePage'    => 'hospital-dashboard',
            'hospital'      => $hospital,
            'canPost'       => Hospital::canPost($hospital),
            'requests'      => $requests,
            'pager'         => $pager,
            'stock'         => HospitalRepository::inventory($user['id']),
            'notifications' => NotificationRepository::recent($user['id'], 5),
        ]);
    }

    public function createForm(): void
    {
        $user     = $this->requireRole('hospital');
        $hospital = $this->profileOrAbort($user['id']);

        $this->renderCreate($hospital, [], []);
    }

    public function create(): void
    {
        $user     = $this->requireRole('hospital');
        $hospital = $this->profileOrAbort($user['id']);
        $this->requireCsrf();

        if (!Hospital::canPost($hospital)) {
            Session::flash('error', 'Your hospital must be verified and in good standing before posting requests.');
            $this->redirect('hospital');
        }

        $in = [
            'blood_group'  => $this->post('blood_group', 3),
            'units_needed' => $this->post('units_needed', 3),
            'urgency'      => $this->post('urgency', 10),
            'required_by'  => $this->post('required_by', 20),
            'ward'         => $this->post('ward', 80),
            'notes'        => $this->post('notes', 500),
        ];

        $errors = [];
        try {
            BloodRequest::validate($in, CompatibilityService::groupCodes())->throwIfFails();
        } catch (ValidationException $e) {
            $errors = $e->errors();
        }
        $cfg = SettingRepository::ints();

        if (
            !isset($errors['urgency']) && $in['urgency'] === 'critical'
            && RequestRepository::countOpenCriticalFor($user['id']) >= $cfg['max_open_critical']
        ) {
            $errors['urgency'] = "You can have at most {$cfg['max_open_critical']} open critical requests at a time.";
        }

        if ($errors !== []) {
            $this->renderCreate($hospital, $errors, $in);
        }

        $requestId = RequestRepository::create($user['id'], $in, $cfg['initial_pool_size']);
        AuditService::log('request_created', 'blood_request', $requestId, null, 'open', $user['id']);

        $notified = MatchingService::notifyPool($requestId);
        Session::flash('success', "Request created. $notified matching donor(s) have been notified.");
        $this->redirect('hospital/ranked?id=' . $requestId);
    }

    public function ranked(): void
    {
        $user = $this->requireRole('hospital');
        $this->profileOrAbort($user['id']);

        $request = RequestRepository::findForHospital((int) $this->get('id', 10), $user['id']);

        if ($request === null) {
            $this->abort(404);
        }

        $matches = MatchRepository::forRequestRanked((int) $request['id']);

        foreach ($matches as &$m) {
            $m['contact_visible'] = in_array($m['status'], ['accepted', 'donated'], true);
            if ($m['contact_visible']) {
                AuditService::log(
                    'contact_revealed',
                    'request_match',
                    (int) $m['id'],
                    null,
                    'phone shown',
                    $user['id']
                );
            } else {
                $m['phone'] = maskPhone($m['phone']);
            }
        }
        unset($m);

        $this->render('hospital/ranked', [
            'pageTitle'  => 'Ranked Donors',
            'activePage' => 'hospital-ranked',
            'request'    => $request,
            'matches'    => $matches,
            'remaining'  => BloodRequest::remaining($request),
        ]);
    }

    public function recordDonation(): void
    {
        $user = $this->requireRole('hospital');
        $this->requireCsrf();

        $requestId = (int) ($_POST['request_id'] ?? 0);
        $matchId   = (int) ($_POST['match_id'] ?? 0);
        $units     = (int) ($_POST['units'] ?? 1);

        if (!in_array($units, [1, 2], true)) {
            Session::flash('error', 'Units per donation must be 1 or 2.');
        } else {
            $result = AllocationService::recordDonation($user['id'], $matchId, $units);
            Session::flash($result === 'recorded' ? 'success' : 'error', AllocationService::messageFor($result));
        }

        $this->redirect('hospital/ranked?id=' . $requestId);
    }

    public function closeRequest(): void
    {
        $user = $this->requireRole('hospital');
        $this->requireCsrf();

        $requestId = (int) ($_POST['request_id'] ?? 0);
        $action    = (string) ($_POST['action'] ?? '');
        $result    = AllocationService::closeRequest($user['id'], $requestId, $action);
        $message   = AllocationService::messageFor($result);

        if (!in_array($result, ['fulfilled', 'cancelled'], true)) {
            $this->respondError($message, 'hospital');
        }

        if (($_POST['context'] ?? '') === 'ranked') {
            $request = RequestRepository::findForHospital($requestId, $user['id']);
            $this->respondOk(
                $message,
                'hospital/ranked?id=' . $requestId,
                'request-header',
                'hospital/partials/request_header',
                [
                    'request'   => $request,
                    'remaining' => BloodRequest::remaining($request),
                ]
            );
        }

        $this->respondOk($message, 'hospital', 'request-row-' . $requestId, 'hospital/partials/request_row', [
            'r' => RequestRepository::dashboardRow($requestId, $user['id']),
        ]);
    }

    public function inventory(): void
    {
        $user = $this->requireRole('hospital');
        $this->profileOrAbort($user['id']);

        $this->render('hospital/inventory', [
            'pageTitle'  => 'Blood Inventory',
            'activePage' => 'hospital-inventory',
            'stock'      => HospitalRepository::inventory($user['id']),
        ]);
    }

    public function saveInventory(): void
    {
        $user = $this->requireRole('hospital');
        $this->requireCsrf();

        $values = (array) ($_POST['units'] ?? []);
        $valid  = CompatibilityService::groupCodes();

        foreach ($values as $group => $units) {
            if (!in_array((string) $group, $valid, true)) {
                continue;
            }
            $units = (string) $units;
            if ($units === '' || !ctype_digit($units) || (int) $units > 9999) {
                Session::flash('error', 'Units must be whole numbers between 0 and 9999.');
                $this->redirect('hospital/inventory');
            }
            HospitalRepository::setInventory($user['id'], (string) $group, (int) $units);
        }

        AuditService::log('inventory_updated', 'hospital', $user['id'], null, 'updated', $user['id']);
        Session::flash('success', 'Inventory updated.');
        $this->redirect('hospital/inventory');
    }

    public function donations(): void
    {
        $user = $this->requireRole('hospital');
        $this->profileOrAbort($user['id']);

        $rows  = HospitalRepository::donations($user['id']);
        $total = array_sum(array_column($rows, 'units'));

        $this->render('hospital/donations', [
            'pageTitle'  => 'Donations',
            'activePage' => 'hospital-donations',
            'donations'  => $rows,
            'totalUnits' => $total,
        ]);
    }

    private function profileOrAbort(int $userId): array
    {
        $profile = HospitalRepository::findProfile($userId);

        if ($profile === null) {
            $this->abort(403);
        }

        return $profile;
    }

    private function renderCreate(array $hospital, array $errors, array $old): void
    {
        $this->render('hospital/create_request', [
            'pageTitle'  => 'New Blood Request',
            'activePage' => 'hospital-new',
            'hospital'   => $hospital,
            'canPost'    => Hospital::canPost($hospital),
            'errors'     => $errors,
            'old'        => $old,
            'groups'     => CompatibilityService::groupCodes(),
        ]);
        exit;
    }
}