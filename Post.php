<?php
require_once __DIR__ . '/BaseModel.php';

class Post extends BaseModel
{
    public function all(): array
    {
        $sql = 'SELECT posts.*, users.name AS author FROM posts LEFT JOIN users ON posts.user_id = users.id ORDER BY posts.id DESC';
        return $this->db->query($sql)->fetchAll();
    }

    public function latest(int $limit = 3): array
    {
        $stmt = $this->db->prepare('SELECT posts.*, users.name AS author FROM posts LEFT JOIN users ON posts.user_id = users.id ORDER BY posts.id DESC LIMIT :limit');
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function create(int $userId, string $title, string $content): bool
    {
        $stmt = $this->db->prepare('INSERT INTO posts (user_id, title, content) VALUES (:user_id, :title, :content)');
        return $stmt->execute([
            'user_id' => $userId,
            'title' => $title,
            'content' => $content,
        ]);
    }
}
