<?php
require_once __DIR__ . '/BaseModel.php';

class Tour extends BaseModel
{
    public function all(): array
    {
        return $this->db->query('SELECT * FROM tours ORDER BY id DESC')->fetchAll();
    }

    public function featured(int $limit = 3): array
    {
        $stmt = $this->db->prepare('SELECT * FROM tours ORDER BY price ASC, id DESC LIMIT :limit');
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM tours WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $item = $stmt->fetch();
        return $item ?: null;
    }

    public function createBooking(int $userId, int $tourId, string $travelDate, int $guests, string $note = ''): bool
    {
        $stmt = $this->db->prepare('INSERT INTO bookings (user_id, tour_id, travel_date, guests, note) VALUES (:user_id, :tour_id, :travel_date, :guests, :note)');
        return $stmt->execute([
            'user_id' => $userId,
            'tour_id' => $tourId,
            'travel_date' => $travelDate,
            'guests' => $guests,
            'note' => $note,
        ]);
    }
}
