<?php

namespace DonorNexa\Controllers;

use DonorNexa\Core\Auth;
use DonorNexa\Core\Csrf;
use DonorNexa\Core\Session;
use DonorNexa\Repositories\UserRepository;
use DonorNexa\Traits\JsonResponse;
use DonorNexa\Traits\SanitizesInput;

abstract class BaseController
{
    use SanitizesInput;
    use JsonResponse;

    protected function render(string $view, array $data = []): void
    {
        $viewFile = BASE_PATH . '/templates/' . $view . '.php';

        if (!is_file($viewFile)) {
            throw new \RuntimeException("View not found: $view");
        }

        $data['pageTitle']  = $data['pageTitle'] ?? APP_NAME;
        $data['activePage'] = $data['activePage'] ?? '';
        $data['scripts']    = $data['scripts'] ?? ['js/app.js', 'js/countdown.js', 'js/validation.js'];

        extract($data, EXTR_SKIP);

        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        require BASE_PATH . '/templates/layout.php';
    }

    protected function partial(string $view, array $data = []): string
    {
        $file = BASE_PATH . '/templates/' . $view . '.php';

        if (!is_file($file)) {
            throw new \RuntimeException("Partial not found: $view");
        }

        extract($data, EXTR_SKIP);
        ob_start();
        require $file;

        return (string) ob_get_clean();
    }

    protected function respondOk(
        string $message,
        string $redirect,
        ?string $rowId = null,
        ?string $partial = null,
        array $data = []
    ): void {
        if ($this->isAjax()) {
            $payload = ['ok' => true, 'message' => $message];
            if ($rowId !== null && $partial !== null) {
                $payload['row_id'] = $rowId;
                $payload['html']   = $this->partial($partial, $data);
            }
            $this->json($payload);
        }

        Session::flash('success', $message);
        $this->redirect($redirect);
    }

    protected function respondError(string $message, string $redirect, int $status = 422): void
    {
        if ($this->isAjax()) {
            $this->json(['ok' => false, 'message' => $message], $status);
        }

        Session::flash('error', $message);
        $this->redirect($redirect);
    }

    protected function redirect(string $path): void
    {
        header('Location: ' . url($path));
        exit;
    }

    protected function abort(int $code): void
    {
        http_response_code($code);
        require BASE_PATH . '/templates/errors/' . $code . '.php';
        exit;
    }

    protected function isPost(): bool
    {
        return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
    }

    protected function requireCsrf(): void
    {
        if (empty($_POST) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
            $this->abort(413);
        }

        if (!Csrf::validateRequest()) {
            if ($this->isAjax()) {
                $this->json(['ok' => false, 'message' => 'Your session expired. Refresh the page and try again.'], 403);
            }
            $this->abort(403);
        }
    }

    protected function requireRole(string $role): array
    {
        $user = Auth::user();

        if ($user === null) {
            $this->abort(401);
        }

        $status = UserRepository::statusOf((int) $user['id']);

        if ($status === null || $status === 'blocked') {
            Auth::logout();
            Session::flash('error', 'Your account is not active. Please contact the administrator.');
            $this->redirect('login');
        }

        if ($user['role'] !== $role || ($status === 'pending' && $role !== 'hospital')) {
            $this->abort(403);
        }

        return ['id' => (int) $user['id'], 'role' => $role, 'status' => (string) $status];
    }
}