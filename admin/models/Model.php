<?php
/**
 * Base Model Sınıfı - Tüm Model'ler bundan kalıtım alır
 * CRUD operasyonlarını içerir
 */

class Model
{
    protected $conn;
    protected $table;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    /**
     * Tüm kayıtları getir
     */
    public function getAll($limit = null, $offset = 0, $orderBy = 'id DESC')
    {
        $sql = "SELECT * FROM {$this->table} ORDER BY {$orderBy}";
        
        if ($limit) {
            $sql .= " LIMIT {$offset}, {$limit}";
        }

        $result = $this->conn->query($sql);
        
        if (!$result) {
            return ['error' => $this->conn->error];
        }

        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }

        return $data;
    }

    /**
     * Toplam kayıt sayısını getir
     */
    public function count($where = null)
    {
        $sql = "SELECT COUNT(*) as total FROM {$this->table}";
        
        if ($where) {
            $sql .= " WHERE {$where}";
        }

        $result = $this->conn->query($sql);
        
        if (!$result) {
            return 0;
        }

        $row = $result->fetch_assoc();
        return $row['total'];
    }

    /**
     * ID'ye göre kayıt getir
     */
    public function getById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            return null;
        }

        return $result->fetch_assoc();
    }

    /**
     * Koşula göre kayıt getir
     */
    public function getWhere($where, $limit = null, $offset = 0, $orderBy = 'id DESC')
    {
        $sql = "SELECT * FROM {$this->table} WHERE {$where} ORDER BY {$orderBy}";
        
        if ($limit) {
            $sql .= " LIMIT {$offset}, {$limit}";
        }

        $result = $this->conn->query($sql);
        
        if (!$result) {
            return ['error' => $this->conn->error];
        }

        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }

        return $data;
    }

    /**
     * Kayıt ekle
     */
    public function create($data)
    {
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        $values = array_values($data);

        $sql = "INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})";
        
        $stmt = $this->conn->prepare($sql);
        
        if (!$stmt) {
            return ['success' => false, 'error' => $this->conn->error];
        }

        $types = $this->getTypes($data);
        $stmt->bind_param($types, ...$values);

        if ($stmt->execute()) {
            return ['success' => true, 'id' => $this->conn->insert_id];
        } else {
            return ['success' => false, 'error' => $stmt->error];
        }
    }

    /**
     * Kayıt güncelle
     */
    public function update($id, $data)
    {
        if (empty($data)) {
            return ['success' => false, 'error' => 'Güncellenecek veri yok'];
        }

        $set = [];
        foreach ($data as $key => $value) {
            $set[] = "{$key} = ?";
        }

        $values = array_values($data);
        $values[] = $id;

        $sql = "UPDATE {$this->table} SET " . implode(', ', $set) . " WHERE id = ?";
        
        $stmt = $this->conn->prepare($sql);
        
        if (!$stmt) {
            return ['success' => false, 'error' => $this->conn->error];
        }

        $types = $this->getTypes($data) . 'i';
        $stmt->bind_param($types, ...$values);

        if ($stmt->execute()) {
            return ['success' => true];
        } else {
            return ['success' => false, 'error' => $stmt->error];
        }
    }

    /**
     * Kayıt sil
     */
    public function delete($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            return ['success' => true];
        } else {
            return ['success' => false, 'error' => $stmt->error];
        }
    }

    /**
     * Veri türlerini belirle
     */
    protected function getTypes($data)
    {
        $types = '';
        foreach ($data as $value) {
            if (is_int($value)) {
                $types .= 'i';
            } elseif (is_float($value)) {
                $types .= 'd';
            } else {
                $types .= 's';
            }
        }
        return $types;
    }

    /**
     * Belirli bir alanı güncelle
     */
    public function updateField($id, $field, $value)
    {
        $stmt = $this->conn->prepare("UPDATE {$this->table} SET {$field} = ? WHERE id = ?");
        
        if (is_int($value)) {
            $stmt->bind_param("ii", $value, $id);
        } else {
            $stmt->bind_param("si", $value, $id);
        }

        if ($stmt->execute()) {
            return ['success' => true];
        } else {
            return ['success' => false, 'error' => $stmt->error];
        }
    }

    /**
     * Arama yap
     */
    public function search($searchTerm, $searchColumns, $limit = null, $offset = 0)
    {
        $where = [];
        foreach ($searchColumns as $column) {
            $where[] = "{$column} LIKE '%{$this->conn->real_escape_string($searchTerm)}%'";
        }

        $whereClause = implode(' OR ', $where);
        
        return $this->getWhere($whereClause, $limit, $offset);
    }
}
?>
