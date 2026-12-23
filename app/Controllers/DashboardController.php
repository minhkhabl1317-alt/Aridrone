<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;
use App\Models\Technician;
use App\Core\Auth;
use App\Models\ServiceRequest;
use App\Models\Community;

final class DashboardController extends Controller
{
    public function index(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && in_array($_POST['action'] ?? '', ['community_post', 'community_comment', 'community_like'], true)) {
            $user = Auth::user();
            if (!$user) {
                $this->redirect('login');
            }
            $action = (string) $_POST['action'];
            $result = null;
            if ($action === 'community_post') {
                $result = Community::addPost((int) $user['id'], (string) ($_POST['message'] ?? ''));
            } elseif ($action === 'community_comment') {
                $result = Community::addComment((int) ($_POST['post_id'] ?? 0), (int) $user['id'], (string) ($_POST['message'] ?? ''));
            } else {
                $postId = (int) ($_POST['post_id'] ?? 0);
                Community::like($postId, (int) $user['id']);
                $result = Community::counts($postId);
            }
            if (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest') {
                if ($result === null) {
                    http_response_code(422);
                    header('Content-Type: application/json; charset=UTF-8');
                    echo json_encode(['success' => false, 'error' => 'Nội dung không hợp lệ hoặc bài viết không còn tồn tại.'], JSON_UNESCAPED_UNICODE);
                    exit;
                }
                header('Content-Type: application/json; charset=UTF-8');
                echo json_encode([
                    'success' => true,
                    'action' => $action,
                    'message' => (string) ($_POST['message'] ?? ''),
                    'name' => (string) $user['name'],
                    'created_at' => (string) ($result['created_at'] ?? date('Y-m-d H:i:s')),
                    'post_id' => (int) ($_POST['post_id'] ?? $result['id'] ?? 0),
                    'id' => (int) ($result['id'] ?? 0),
                    'likes' => (int) ($result['likes'] ?? 0),
                    'comments' => (int) ($result['comments'] ?? 0),
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }
            $this->redirect('dashboard');
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'review') {
            $user = Auth::user();
            if (!$user) {
                $this->redirect('login');
            }
            ServiceRequest::addReviewForTechnician((int) ($_POST['technician_id'] ?? 0), (int) $user['id'], (int) ($_POST['rating'] ?? 5), (string) ($_POST['comment'] ?? ''));
            $this->redirect('dashboard');
        }
        $technicians = Technician::featured();
        foreach ($technicians as &$technician) {
            $technician['reviews'] = Technician::reviews((int) $technician['id'], 0);
        }
        $this->render('dashboard', [
            'pageTitle' => 'Trung tâm điều hành',
            'products' => Product::featured(),
            'categories' => Product::categories(),
            'technicians' => $technicians,
            'nearbyStores' => Technician::storeLocations(),
            'communityPosts' => Community::recent(),
        ]);
    }
}
