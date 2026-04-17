<?php
require_once __DIR__ . '/../models/City.php';

/**
 * Home Controller
 */
class HomeController
{
    public function index(): void
    {
        $cityModel = new City();

        // 获取筛选参数
        $filters = [
            'continent'   => $_GET['continent'] ?? '',
            'cost_min'    => $_GET['cost_min'] ?? '',
            'cost_max'    => $_GET['cost_max'] ?? '',
            'safety_min'  => $_GET['safety_min'] ?? '',
            'internet_min' => $_GET['internet_min'] ?? '',
            'keyword'     => $_GET['q'] ?? '',
        ];

        $page = max(1, (int) ($_GET['page'] ?? 1));
        $sortBy = $_GET['sort'] ?? 'overall_score';
        $sortDir = $_GET['dir'] ?? 'DESC';

        $result = $cityModel->getAll($filters, $page, 12, $sortBy, $sortDir);
        $continents = $cityModel->countByContinent();

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/home/index.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }
}
