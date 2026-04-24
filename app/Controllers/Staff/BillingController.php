<?php

namespace App\Controllers\Staff;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Session;
use App\Core\View;
use App\Services\BillingService;

class BillingController
{
    private BillingService $billing;

    public function __construct()
    {
        $this->billing = new BillingService();
    }

    public function show(): void
    {
        Auth::requireRole('staff');

        $treatmentId = (int) ($_GET['treatment_id'] ?? 0);

        try {
            $snapshot = $this->billing->getBillingSnapshot($treatmentId);

            View::render('staff.billing.show', [
                'snapshot' => $snapshot,
                'flash_success' => Session::get('flash_success'),
                'flash_error' => Session::get('flash_error'),
            ]);
        } catch (\Throwable $e) {
            http_response_code(404);
            exit(htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
        }

        Session::remove('flash_success');
        Session::remove('flash_error');
    }

    public function recordPayment(): void
    {
        Auth::requireRole('staff');

        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            http_response_code(419);
            exit('Invalid CSRF token.');
        }

        $staffUser = Auth::user();
        $treatmentId = (int) ($_POST['treatment_id'] ?? 0);

        try {
            $result = $this->billing->recordPayment(
                $treatmentId,
                (float) ($_POST['amount_paid'] ?? 0),
                trim($_POST['payment_method'] ?? ''),
                trim($_POST['reference_number'] ?? '') ?: null,
                (int) $staffUser['user_id'],
                trim($_POST['payment_date'] ?? date('Y-m-d')),
                trim($_POST['remarks'] ?? '') ?: null,
                isset($_POST['issue_receipt']) && (string) $_POST['issue_receipt'] === '1'
            );

            $message = 'Payment recorded successfully. Status: ' . $result['payment_status'] . '.';

            if (!empty($result['receipt']['receipt_number'])) {
                $message .= ' Receipt: ' . $result['receipt']['receipt_number'];
            }

            Session::set('flash_success', $message);
        } catch (\Throwable $e) {
            Session::set('flash_error', $e->getMessage());
        }

        header('Location: /staff/billing/show?treatment_id=' . urlencode((string) $treatmentId));
        exit;
    }
}