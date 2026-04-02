<?php
require_once __DIR__ . '/BaseModel.php';

class Hotel extends BaseModel
{
    public function all(): array
    {
        return $this->db->query('SELECT * FROM hotels ORDER BY rating DESC, id DESC')->fetchAll();
    }

    public function featured(int $limit = 3): array
    {
        $stmt = $this->db->prepare('SELECT * FROM hotels ORDER BY rating DESC, id DESC LIMIT :limit');
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
