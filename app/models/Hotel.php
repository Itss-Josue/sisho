<?php
// app/models/Hotel.php
class Hotel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function all() {
        $stmt = $this->pdo->query("SELECT * FROM hotels");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM hotels WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($name, $category, $description, $address, $district, $province, $department, $phone, $email, $website) {
        $stmt = $this->pdo->prepare("
            INSERT INTO hotels (name, category, description, address, district, province, department, phone, email, website)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        return $stmt->execute([$name, $category, $description, $address, $district, $province, $department, $phone, $email, $website]);
    }

    public function update($id, $name, $category, $description, $address, $district, $province, $department, $phone, $email, $website) {
        $stmt = $this->pdo->prepare("
            UPDATE hotels 
            SET name=?, category=?, description=?, address=?, district=?, province=?, department=?, phone=?, email=?, website=?
            WHERE id=?
        ");
        return $stmt->execute([$name, $category, $description, $address, $district, $province, $department, $phone, $email, $website, $id]);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM hotels WHERE id=?");
        return $stmt->execute([$id]);
    }
}
