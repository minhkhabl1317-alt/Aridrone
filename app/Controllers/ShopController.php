<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Models\Product;

final class ShopController extends Controller
{
    public function index(): void
    {
        $model = trim((string) ($_GET['model'] ?? ''));
        Auth::start();
        $category = trim((string) ($_GET['category'] ?? ''));
        $diagnosis = $_SESSION['diagnosis_result'] ?? null;
        $recommended = ($_GET['recommended'] ?? '') === '1';
        $recommendedCategory = $recommended && is_array($diagnosis) ? (string) ($diagnosis['categorySlug'] ?? '') : '';
        $products = $recommendedCategory !== '' ? Product::active($model, '', $recommendedCategory) : Product::active($model, $category);
        $this->render('shop', ['pageTitle' => 'Phụ kiện & shop', 'products' => $products, 'categories' => Product::categories(), 'selectedModel' => $model, 'selectedCategory' => $category, 'diagnosisResult' => $diagnosis, 'recommended' => $recommended]);
    }

    public function detail(): void
    {
        $product = Product::find((int) ($_GET['id'] ?? 0));
        if (!$product || ($product['status'] ?? '') !== 'ACTIVE') {
            http_response_code(404);
            $this->render('errors/404', ['pageTitle' => 'Không tìm thấy sản phẩm']);
            return;
        }

        $this->render('product', ['pageTitle' => $product['name'], 'product' => $product, 'requiresConsultation' => Product::requiresConsultation($product)]);
    }
}
