<?php
require_once __DIR__ . '/../core/Database.php';

/**
 * Rating Model
 */
class Rating
{
    private Database $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    /**
     * 获取城市的用户评分列表
     */
    public function getByCity(int $cityId, int $limit = 10): array
    {
        $sql = 'SELECT r.*, u.username, u.avatar
                FROM user_ratings r
                JOIN users u ON r.user_id = u.id
                WHERE r.city_id = ?
                ORDER BY r.created_at DESC
                LIMIT ?';
        return $this->db->query($sql, [$cityId, $limit]);
    }

    /**
     * 获取用户对某城市的评分
     */
    public function getByUserAndCity(int $userId, int $cityId): ?array
    {
        return $this->db->queryOne(
            'SELECT * FROM user_ratings WHERE user_id = ? AND city_id = ?',
            [$userId, $cityId]
        );
    }

    /**
     * 提交或更新评分
     */
    public function upsert(int $userId, int $cityId, array $data): bool
    {
        $existing = $this->getByUserAndCity($userId, $cityId);

        if ($existing) {
            $set = implode(' = ?, ', array_keys($data)) . ' = ?';
            $sql = "UPDATE user_ratings SET $set WHERE user_id = ? AND city_id = ?";
            $params = array_values($data);
            $params[] = $userId;
            $params[] = $cityId;
        } else {
            $columns = implode(', ', array_merge(['user_id', 'city_id'], array_keys($data)));
            $placeholders = implode(', ', array_fill(0, count($data) + 2, '?'));
            $sql = "INSERT INTO user_ratings ($columns) VALUES ($placeholders)";
            $params = [$userId, $cityId, ...array_values($data)];
        }

        return $this->db->execute($sql, $params) > 0;
    }

    /**
     * 获取城市平均评分
     */
    public function getCityAvg(int $cityId): ?array
    {
        return $this->db->queryOne(
            'SELECT AVG(overall_rating) as avg_rating,
                    AVG(cost_rating) as avg_cost,
                    AVG(safety_rating) as avg_safety,
                    AVG(internet_rating) as avg_internet,
                    COUNT(*) as total_reviews
             FROM user_ratings WHERE city_id = ?',
            [$cityId]
        );
    }

    /**
     * 统计用户已评分城市数量
     */
    public function countByUser(int $userId): int
    {
        $result = $this->db->queryOne(
            'SELECT COUNT(*) as count FROM user_ratings WHERE user_id = ?',
            [$userId]
        );
        return (int) ($result['count'] ?? 0);
    }
}
