<?php
require_once __DIR__ . '/BaseModel.php';

class Location extends BaseModel
{
    public function all(): array
    {
        return $this->db->query('SELECT * FROM locations ORDER BY id DESC')->fetchAll();
    }

    public function featured(int $limit = 3): array
    {
        $stmt = $this->db->prepare('SELECT * FROM locations ORDER BY rating DESC, id DESC LIMIT :limit');
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM locations WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $item = $stmt->fetch();
        return $item ?: null;
    }
}
