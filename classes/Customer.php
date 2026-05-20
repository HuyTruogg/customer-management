<?php
class Customer {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAll($search = '', $group_id = '', $page = 1, $perPage = 5) {
        $offset = ($page - 1) * $perPage;
        $where = "WHERE 1=1";
        $params = [];

        if ($search) {
            $where .= " AND (c.full_name LIKE :search OR c.email LIKE :search2 OR c.phone LIKE :search3)";
            $params[':search'] = "%$search%";
            $params[':search2'] = "%$search%";
            $params[':search3'] = "%$search%";
        }
        if ($group_id) {
            $where .= " AND c.group_id = :group_id";
            $params[':group_id'] = $group_id;
        }

        // Đếm tổng
        $countSql = "SELECT COUNT(*) FROM customers c $where";
        $stmt = $this->pdo->prepare($countSql);
        $stmt->execute($params);
        $total = $stmt->fetchColumn();

        // Lấy dữ liệu
        $sql = "SELECT c.*, cg.name as group_name 
                FROM customers c 
                LEFT JOIN customer_groups cg ON c.group_id = cg.id 
                $where 
                ORDER BY c.created_at DESC 
                LIMIT $perPage OFFSET $offset";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        $data = $stmt->fetchAll();

        return [
            'data' => $data,
            'total' => $total,
            'pages' => ceil($total / $perPage),
            'current_page' => $page
        ];
    }

    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT c.*, cg.name as group_name FROM customers c LEFT JOIN customer_groups cg ON c.group_id = cg.id WHERE c.id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function create($data) {
        $sql = "INSERT INTO customers (full_name, email, phone, address, group_id, notes) VALUES (:full_name, :email, :phone, :address, :group_id, :notes)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':full_name' => $data['full_name'],
            ':email' => $data['email'],
            ':phone' => $data['phone'],
            ':address' => $data['address'],
            ':group_id' => $data['group_id'] ?: null,
            ':notes' => $data['notes']
        ]);
    }

    public function update($id, $data) {
        $sql = "UPDATE customers SET full_name = :full_name, email = :email, phone = :phone, address = :address, group_id = :group_id, notes = :notes WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':id' => $id,
            ':full_name' => $data['full_name'],
            ':email' => $data['email'],
            ':phone' => $data['phone'],
            ':address' => $data['address'],
            ':group_id' => $data['group_id'] ?: null,
            ':notes' => $data['notes']
        ]);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM customers WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function countAll() {
        return $this->pdo->query("SELECT COUNT(*) FROM customers")->fetchColumn();
    }

    public function countByGroup($groupId) {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM customers WHERE group_id = :gid");
        $stmt->execute([':gid' => $groupId]);
        return $stmt->fetchColumn();
    }

    public function getRecent($limit = 5) {
        $stmt = $this->pdo->prepare("SELECT c.*, cg.name as group_name FROM customers c LEFT JOIN customer_groups cg ON c.group_id = cg.id ORDER BY c.created_at DESC LIMIT :lim");
        $stmt->bindValue(':lim', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
