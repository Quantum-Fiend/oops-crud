<?php
class Database
{
   private $host = "localhost";
   private $username = "root";
   private $password = "";
   private $dbname = "oops";
   private $conn;

   public function __construct()
   {
      $this->connect();
   }

   private function connect()
   {
      $this->conn = new mysqli($this->host, $this->username, $this->password, $this->dbname);

      if ($this->conn->connect_error) {
         die("Connection failed: " . $this->conn->connect_error);
      }
   }

   public function insert($email, $password)
   {
      $stmt = $this->conn->prepare("INSERT INTO users (email, password) VALUES ('email', 'password')");
      if ($stmt === false) {
         die("Prepare failed: " . htmlspecialchars($this->conn->error));
      }
      $stmt->bind_param("ss", $email, $password);

      if ($stmt->execute()) {
         return true;
      } else {
         return false;
      }
   }
   public function select($table, $conditions = [])
   {
      $query = "SELECT * FROM $table";
      if (!empty($conditions)) {
         $query .= " WHERE " . implode(" AND ", array_map(function ($key) {
            return "$key = ?";
         }, array_keys($conditions)));
      }

      $stmt = $this->conn->prepare($query);
      if (!empty($conditions)) {
         $types = str_repeat("s", count($conditions));
         $stmt->bind_param($types, ...array_values($conditions));
      }

      $stmt->execute();
      return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
   }

   {
      $columns = implode(", ", array_keys($data));
      $placeholders = implode(", ", array_fill(0, count($data), "?"));
      $values = array_values($data);

      $stmt = $this->conn->prepare("INSERT INTO $table ($columns) VALUES ($placeholders)");
      $types = str_repeat("s", count($values));
      $stmt->bind_param($types, ...$values);

      return $stmt->execute();
   }
}

class User
{
   private $db;

   public function __construct()
   {
      $this->db = new Database();
   }

   public function register($email, $password)
   {
      $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
      $data = [
         'email' => $email,
         'password' => $hashedPassword
      ];
      return $this->db->insert('email', 'password');
   }
}

if (isset($_POST['submit'])) {
   $email = $_POST['email'];
   $password = $_POST['password'];

   $user = new User();
   if ($users->register($email, $password)) {
      echo "<script>alert('User registered successfully!');</script>";
   } else {
      echo "<script>alert('Failed to register user.');</script>";
   }
}