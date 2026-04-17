<?php
require_once __DIR__ . '/../models/City.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Database.php';

/**
 * Admin Controller
 */
class AdminController
{
    public function __construct()
    {
        Auth::requireAdmin();
    }

    /**
     * Dashboard
     */
    public function dashboard(): void
    {
        $db = new Database();

        $stats = [
            'total_cities' => $db->queryOne('SELECT COUNT(*) as count FROM cities')['count'],
            'total_users'  => $db->queryOne('SELECT COUNT(*) as count FROM users WHERE role = "user"')['count'],
            'total_ratings' => $db->queryOne('SELECT COUNT(*) as count FROM user_ratings')['count'],
            'cities_by_continent' => $db->query('SELECT continent, COUNT(*) as count FROM cities GROUP BY continent'),
        ];

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/admin/dashboard.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    /**
     * 城市管理列表
     */
    public function cityList(): void
    {
        $cityModel = new City();
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $result = $cityModel->adminList($page, 20);

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/admin/cities/index.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    /**
     * 新增城市页面
     */
    public function cityCreateForm(): void
    {
        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/admin/cities/create.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    /**
     * 处理新增城市
     */
    public function cityCreate(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit;
        }

        $cityModel = new City();
        $data = [
            'name_zh'      => htmlspecialchars($_POST['name_zh'] ?? '', ENT_QUOTES, 'UTF-8'),
            'name_en'      => htmlspecialchars($_POST['name_en'] ?? '', ENT_QUOTES, 'UTF-8'),
            'country'      => htmlspecialchars($_POST['country'] ?? '', ENT_QUOTES, 'UTF-8'),
            'country_code' => strtoupper(substr($_POST['country_code'] ?? '', 0, 2)),
            'continent'    => $_POST['continent'] ?? 'Asia',
            'summary'      => htmlspecialchars($_POST['summary'] ?? '', ENT_QUOTES, 'UTF-8'),
            'overall_score' => floatval($_POST['overall_score'] ?? 0),
            'status'       => (int) ($_POST['status'] ?? 1),
        ];

        $cityId = $cityModel->create($data);

        // 插入指标数据
        $db = new Database();
        $metricsData = [
            'city_id'            => $cityId,
            'cost_of_living'     => floatval($_POST['cost_of_living'] ?? 0),
            'internet_speed'     => floatval($_POST['internet_speed'] ?? 0),
            'safety_score'       => floatval($_POST['safety_score'] ?? 0),
            'air_quality'        => floatval($_POST['air_quality'] ?? 0),
            'temperature_avg'    => floatval($_POST['temperature_avg'] ?? 0),
            'humidity'           => intval($_POST['humidity'] ?? 0),
            'nightlife'          => floatval($_POST['nightlife'] ?? 0),
            'walkability'        => floatval($_POST['walkability'] ?? 0),
            'english_proficiency' => floatval($_POST['english_proficiency'] ?? 0),
        ];

        $columns = implode(', ', array_keys($metricsData));
        $placeholders = implode(', ', array_fill(0, count($metricsData), '?'));
        $db->execute("INSERT INTO city_metrics ($columns) VALUES ($placeholders)", array_values($metricsData));

        header('Location: /admin/cities');
        exit;
    }

    /**
     * 编辑城市页面
     */
    public function cityEditForm(array $params): void
    {
        $cityModel = new City();
        $city = $cityModel->getById((int) $params['id']);
        if (!$city) {
            http_response_code(404);
            echo '<h1>城市未找到</h1>';
            return;
        }

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/admin/cities/edit.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    /**
     * 处理更新城市
     */
    public function cityUpdate(array $params): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit;
        }

        $cityId = (int) $params['id'];
        $cityModel = new City();

        $data = [
            'name_zh'      => htmlspecialchars($_POST['name_zh'] ?? '', ENT_QUOTES, 'UTF-8'),
            'name_en'      => htmlspecialchars($_POST['name_en'] ?? '', ENT_QUOTES, 'UTF-8'),
            'country'      => htmlspecialchars($_POST['country'] ?? '', ENT_QUOTES, 'UTF-8'),
            'summary'      => htmlspecialchars($_POST['summary'] ?? '', ENT_QUOTES, 'UTF-8'),
            'overall_score' => floatval($_POST['overall_score'] ?? 0),
            'status'       => (int) ($_POST['status'] ?? 1),
        ];

        $cityModel->update($cityId, $data);
        header('Location: /admin/cities');
        exit;
    }

    /**
     * 删除城市
     */
    public function cityDelete(array $params): void
    {
        $cityModel = new City();
        $cityModel->delete((int) $params['id']);
        header('Location: /admin/cities');
        exit;
    }

    /**
     * 用户管理
     */
    public function userList(): void
    {
        $db = new Database();
        $users = $db->query('SELECT id, username, email, role, status, created_at, last_login FROM users ORDER BY created_at DESC');

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/admin/users/index.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    /**
     * 封禁/解封用户
     */
    public function userToggle(array $params): void
    {
        $db = new Database();
        $userId = (int) $params['id'];
        $db->execute('UPDATE users SET status = IF(status = 1, 0, 1) WHERE id = ?', [$userId]);
        header('Location: /admin/users');
        exit;
    }
}
