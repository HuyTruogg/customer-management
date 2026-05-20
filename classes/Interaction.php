<?php
class Interaction {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getByCustomer($customerId) {
        $stmt = $this->pdo->prepare("SELECT i.*, u.full_name as user_name FROM interactions i LEFT JOIN users u ON i.user_id = u.id WHERE i.customer_id = :cid ORDER BY i.interaction_date DESC");
        $stmt->execute([':cid' => $customerId]);
        return $stmt->fetchAll();
    }

    public function getAll($page = 1, $perPage = 10) {
        $offset = ($page - 1) * $perPage;
        $total = $this->pdo->query("SELECT COUNT(*) FROM interactions")->fetchColumn();

        $sql = "SELECT i.*, c.full_name as customer_name, u.full_name as user_name 
                FROM interactions i 
                LEFT JOIN customers c ON i.customer_id = c.id 
                LEFT JOIN users u ON i.user_id = u.id 
                ORDER BY i.interaction_date DESC 
                LIMIT $perPage OFFSET $offset";
        $data = $this->pdo->query($sql)->fetchAll();

        return [
            'data' => $data,
            'total' => $total,
            'pages' => ceil($total / $perPage),
            'current_page' => $page
        ];
    }

    public function create($data) {
        $stmt = $this->pdo->prepare("INSERT INTO interactions (customer_id, user_id, type, content, interaction_date) VALUES (:customer_id, :user_id, :type, :content, :interaction_date)");
        return $stmt->execute([
            ':customer_id' => $data['customer_id'],
            ':user_id' => $data['user_id'],
            ':type' => $data['type'],
            ':content' => $data['content'],
            ':interaction_date' => $data['interaction_date']
        ]);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM interactions WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function getRecent($limit = 5) {
        $stmt = $this->pdo->prepare("SELECT i.*, c.full_name as customer_name, u.full_name as user_name FROM interactions i LEFT JOIN customers c ON i.customer_id = c.id LEFT JOIN users u ON i.user_id = u.id ORDER BY i.interaction_date DESC LIMIT :lim");
        $stmt->bindValue(':lim', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function countAll() {
        return $this->pdo->query("SELECT COUNT(*) FROM interactions")->fetchColumn();
    }

    // Thống kê số tương tác 7 ngày gần nhất (dùng cho biểu đồ cột)
    public function getStatsLast7Days() {
        $sql = "SELECT DATE(interaction_date) AS d, COUNT(*) AS total
                FROM interactions
                WHERE interaction_date >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
                GROUP BY DATE(interaction_date)";
        $rows = $this->pdo->query($sql)->fetchAll();

        // Đưa kết quả về map: ['2026-04-22' => 3, ...]
        $map = [];
        foreach ($rows as $r) {
            $map[$r['d']] = (int)$r['total'];
        }

        // Sinh đủ 7 ngày, ngày nào không có thì gán 0
        $result = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $result[] = [
                'label' => date('d/m', strtotime($date)),
                'total' => $map[$date] ?? 0
            ];
        }
        return $result;
    }
}
