<!-- <?php
// aurora-beauty/models/Database.php
// class Database {
//     private $conn;

//     public function __construct() {
//         $this->conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
//         if ($this->conn->connect_error) {
//             error_log('Database connection failed: ' . $this->conn->connect_error, 3, $_SERVER['DOCUMENT_ROOT'] . '/aurora-beauty/logs/errors.log');
//             header('Content-Type: application/json');
//             echo json_encode(['success' => false, 'errors' => ['Database connection failed. Please try again later.']]);
//             exit;
//         }
//         $this->conn->set_charset('utf8mb4');
//     }

//     public function getConnection() {
//         return $this->conn;
//     }
// }
// ?> -->
