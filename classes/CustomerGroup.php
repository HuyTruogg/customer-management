<?php
class CustomerGroup {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAll() {
        return $this->pdo->query("SELECT cg.*, (SELECT COUNT(*) FROM customers c WHERE c.group_id = cg.id) as customer_count FROM customer_groups cg ORDER BY cg.name")->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM customer_groups WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function create($data) {
        $stmt = $this->pdo->prepare("INSERT INTO customer_groups (name, description) VALUES (:name, :description)");
        return $stmt->execute([':name' => $data['name'], ':description' => $data['description']]);
    }

    public function update($id, $data) {
        $stmt = $this->pdo->prepare("UPDATE customer_groups SET name = :name, description = :description WHERE id = :id");
        return $stmt->execute([':id' => $id, ':name' => $data['name'], ':description' => $data['description']]);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM customer_groups WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    // Thống kê số khách hàng theo từng nhóm (dùng cho biểu đồ tròn)
    public function getStatsForChart() {
        $sql = "SELECT cg.name, COUNT(c.id) AS total
                FROM customer_groups cg
                LEFT JOIN customers c ON c.group_id = cg.id
                GROUP BY cg.id, cg.name
                ORDER BY cg.name";
        return $this->pdo->query($sql)->fetchAll();
    }
}
