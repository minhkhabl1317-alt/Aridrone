<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Notification;
use App\Models\ServiceRequest;

final class NotificationController extends Controller
{
    public function index(): void
    {
        $user = Auth::user();
        if (!$user) {
            $this->redirect('login');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = (string) ($_POST['action'] ?? '');
            if ($action === 'customer_decision') {
                $requestId = (int) ($_POST['request_id'] ?? 0);
                $decision = strtoupper((string) ($_POST['decision'] ?? ''));
                $reason = trim((string) ($_POST['reject_reason'] ?? ''));
                if ($decision === 'APPROVED') {
                    ServiceRequest::handleCustomerDecision($requestId, (int) $user['id'], 'APPROVED');
                    $this->redirect('service#requests');
                } elseif ($decision === 'REJECTED') {
                    if ($reason === '') {
                        $reason = trim((string) ($_POST['custom_reason'] ?? ''));
                    }
                    ServiceRequest::handleCustomerDecision($requestId, (int) $user['id'], 'REJECTED', $reason);
                }
                $this->redirect('notifications');
            }
        }

        $notifications = Notification::forUser((int) $user['id']);
        $processedDecisions = [];
        foreach ($notifications as $notification) {
            preg_match('/#(\d+)/', (string) ($notification['title'] ?? ''), $matches);
            $requestId = isset($matches[1]) ? (int) $matches[1] : 0;
            if ($requestId > 0) {
                $processedDecisions[$requestId] = ServiceRequest::decisionStatusForCustomer($requestId, (int) $user['id']);
            }
        }

        Notification::markAllRead((int) $user['id']);
        $this->render('notifications', [
            'pageTitle' => 'Thông báo',
            'notifications' => $notifications,
            'processed_decisions' => $processedDecisions,
        ]);
    }
}
