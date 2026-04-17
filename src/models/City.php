<?php
require_once __DIR__ . '/../core/Database.php';

/**
 * City Model
 */
class City
{
    private Database $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    /**
     * 获取所有城市（可筛选、排序、分页）
     */
    public function getAll(array $filters = [], int $page = 1, int $perPage = 12, string $sortBy = 'overall_score', string $sortDir = 'DESC'): array
    {
        $sql = 'SELECT c.*, cm.* FROM cities c LEFT JOIN city_metrics cm ON c.id = cm.city_id WHERE c.status = 1';
        $params = [];

        // 大陆筛选
        if (!empty($filters['continent'])) {
            $sql .= ' AND c.continent = ?';
            $params[] = $filters['continent'];
        }

        // 生活成本范围
        if (!empty($filters['cost_min'])) {
            $sql .= ' AND cm.cost_of_living >= ?';
            $params[] = $filters['cost_min'];
        }
        if (!empty($filters['cost_max'])) {
            $sql .= ' AND cm.cost_of_living <= ?';
            $params[] = $filters['cost_max'];
        }

        // 安全分数最低要求
        if (!empty($filters['safety_min'])) {
            $sql .= ' AND cm.safety_score >= ?';
            $params[] = $filters['safety_min'];
        }

        // 网速最低要求
        if (!empty($filters['internet_min'])) {
            $sql .= ' AND cm.internet_speed >= ?';
            $params[] = $filters['internet_min'];
        }

        // 搜索关键词
        if (!empty($filters['keyword'])) {
            $sql .= ' AND (c.name_zh LIKE ? OR c.name_en LIKE ? OR c.country LIKE ?)';
            $kw = '%' . $filters['keyword'] . '%';
            $params[] = $kw;
            $params[] = $kw;
            $params[] = $kw;
        }

        // 排序
        $allowedSort = ['overall_score', 'cost_of_living', 'internet_speed', 'safety_score'];
        if (!in_array($sortBy, $allowedSort)) $sortBy = 'overall_score';
        $sortDir = strtoupper($sortDir) === 'ASC' ? 'ASC' : 'DESC';
        $sql .= " ORDER BY $sortBy $sortDir";

        return $this->db->paginate($sql, $params, $page, $perPage);
    }

    /**
     * 获取城市详情（含指标）
     */
    public function getById(int $id): ?array
    {
        $sql = 'SELECT c.*, cm.* FROM cities c LEFT JOIN city_metrics cm ON c.id = cm.city_id WHERE c.id = ? AND c.status = 1';
        return $this->db->queryOne($sql, [$id]);
    }

    /**
     * 获取相似城市
     */
    public function getSimilar(int $cityId, int $limit = 4): array
    {
        $sql = 'SELECT c.*, cm.* FROM cities c
                LEFT JOIN city_metrics cm ON c.id = cm.city_id
                WHERE c.id != ? AND c.continent = (SELECT continent FROM cities WHERE id = ?)
                AND c.status = 1
                ORDER BY c.overall_score DESC
                LIMIT ?';
        return $this->db->query($sql, [$cityId, $cityId, $limit]);
    }

    /**
     * 统计各大洲城市数量
     */
    public function countByContinent(): array
    {
        return $this->db->query('SELECT continent, COUNT(*) as count FROM cities WHERE status = 1 GROUP BY continent');
    }

    /**
     * 创建城市（后台管理）
     */
    public function create(array $data): string
    {
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        $sql = "INSERT INTO cities ($columns) VALUES ($placeholders)";
        $this->db->execute($sql, array_values($data));
        return $this->db->lastInsertId();
    }

    /**
     * 更新城市
     */
    public function update(int $id, array $data): int
    {
        $set = implode(' = ?, ', array_keys($data)) . ' = ?';
        $sql = "UPDATE cities SET $set WHERE id = ?";
        $params = array_values($data);
        $params[] = $id;
        return $this->db->execute($sql, $params);
    }

    /**
     * 删除城市
     */
    public function delete(int $id): int
    {
        return $this->db->execute('DELETE FROM cities WHERE id = ?', [$id]);
    }

    /**
     * 后台管理列表（含状态）
     */
    public function adminList(int $page = 1, int $perPage = 20): array
    {
        $sql = 'SELECT c.*, cm.* FROM cities c LEFT JOIN city_metrics cm ON c.id = cm.city_id ORDER BY c.created_at DESC';
        return $this->db->paginate($sql, [], $page, $perPage);
    }
}
