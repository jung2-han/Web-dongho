<?php
class User {
  public function __construct(private PDO $db) {}

  public function findById(int $id): ?array {
    $st = $this->db->prepare("SELECT * FROM users WHERE id=?");
    $st->execute([$id]); 
    return $st->fetch() ?: null;
  }

  public function save(array $data): int {
    try {
      $this->db->beginTransaction();

      if (!empty($data['id'])) {
        // Update existing user
        $sql = "UPDATE users SET username = ?, email = ?, role = ?";
        $params = [$data['username'], $data['email'], $data['role']];

        if (!empty($data['password'])) {
          $sql .= ", password = ?";
          $params[] = password_hash($data['password'], PASSWORD_DEFAULT);
        }

        $sql .= " WHERE id = ?";
        $params[] = $data['id'];

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $id = $data['id'];
      } else {
        // Create new user
        if (empty($data['password'])) {
          throw new Exception('Mật khẩu không được để trống');
        }

        $stmt = $this->db->prepare(
          "INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([
          $data['username'],
          $data['email'],
          password_hash($data['password'], PASSWORD_DEFAULT),
          $data['role'] ?? 'user'
        ]);
        $id = (int)$this->db->lastInsertId();
      }

      $this->db->commit();
      return $id;
    } catch (Exception $e) {
      $this->db->rollBack();
      throw $e;
    }
  }

  public function delete(int $id): bool {
    try {
      $this->db->beginTransaction();

      // Check if user has any orders
      $stmt = $this->db->prepare("SELECT COUNT(*) FROM orders WHERE user_id = ?");
      $stmt->execute([$id]);
      if ($stmt->fetchColumn() > 0) {
        throw new Exception('Không thể xóa: Người dùng có đơn hàng');
      }

      // Delete user
      $stmt = $this->db->prepare("DELETE FROM users WHERE id = ?");
      $stmt->execute([$id]);
      $success = $stmt->rowCount() > 0;

      $this->db->commit();
      return $success;
    } catch (Exception $e) {
      $this->db->rollBack();
      throw $e;
    }
  }

  public function updateRole(int $id, string $role): bool {
    try {
      if (!in_array($role, ['user', 'admin'])) {
        throw new Exception('Quyền không hợp lệ');
      }

      $stmt = $this->db->prepare("UPDATE users SET role = ? WHERE id = ?");
      $stmt->execute([$role, $id]);
      return $stmt->rowCount() > 0;
    } catch (Exception $e) {
      throw $e;
    }
  }

  public function findByUsernameOrEmail(string $u): ?array {
    $st = $this->db->prepare("SELECT * FROM users WHERE username=? OR email=? LIMIT 1");
    $st->execute([$u,$u]); return $st->fetch() ?: null;
  }

  public function create(string $username, string $email, string $password): int {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $st = $this->db->prepare("INSERT INTO users(username,email,password) VALUES(?,?,?)");
    $st->execute([$username,$email,$hash]); return (int)$this->db->lastInsertId();
  }

  public function updateProfile(int $id, array $data): void {
    $st = $this->db->prepare("UPDATE users SET full_name=?, address=?, phone=? WHERE id=?");
    $st->execute([$data['full_name']??null,$data['address']??null,$data['phone']??null,$id]);
  }
}
