<?php

declare(strict_types=1);

$query = http_build_query([
    'route' => 'payos_return',
    'orderCode' => (string) ($_GET['orderCode'] ?? $_GET['id'] ?? $_GET['order_id'] ?? ''),
    'kind' => (string) ($_GET['kind'] ?? ''),
]);

header('Location: ../index.php?' . $query, true, 302);
exit;
