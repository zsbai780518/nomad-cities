<?php
require_once __DIR__ . '/../models/City.php';
require_once __DIR__ . '/../models/Rating.php';
require_once __DIR__ . '/../core/Auth.php';

/**
 * City Controller
 */
class CityController
{
    public function show(array $params): void
    {
        $cityModel = new City();
        $ratingModel = new Rating();
        $cityId = (int) ($params['id'] ?? 0);

        $city = $cityModel->getById($cityId);
        if (!$city) {
            http_response_code(404);
            echo '<h1>城市未找到</h1><a href="/">返回首页</a>';
            return;
        }

        $similar = $cityModel->getSimilar($cityId, 4);
        $ratings = $ratingModel->getByCity($cityId, 10);
        $avgRating = $ratingModel->getCityAvg($cityId);
        $userRating = null;

        if (Auth::check()) {
            $userRating = $ratingModel->getByUserAndCity(Auth::id(), $cityId);
        }

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/cities/show.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function submitRating(): void
    {
        if (!Auth::check()) {
            header('Location: /login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit;
        }

        $cityId = (int) ($_POST['city_id'] ?? 0);
        $ratingModel = new Rating();

        $data = [
            'overall_rating'  => (int) ($_POST['overall_rating'] ?? 0),
            'cost_rating'     => (int) ($_POST['cost_rating'] ?? 0),
            'safety_rating'   => (int) ($_POST['safety_rating'] ?? 0),
            'internet_rating' => (int) ($_POST['internet_rating'] ?? 0),
            'comment'         => htmlspecialchars($_POST['comment'] ?? '', ENT_QUOTES, 'UTF-8'),
        ];

        $ratingModel->upsert(Auth::id(), $cityId, $data);
        header("Location: /city/$cityId");
        exit;
    }
}
