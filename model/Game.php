<?php
require_once __DIR__ . '/../config/Koneksi.php';

class Game extends Koneksi {
    private $conn;

    public function __construct() {
        parent::__construct();
        $this->conn = $this->getConnection();
    }

    // Mengambil semua game untuk halaman utama
    public function getAllGames() {
        $sql = "SELECT * FROM games ORDER BY id_game DESC";
        return $this->conn->query($sql);
    }

    // Mengambil detail 1 game berdasarkan ID
    public function getGameById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM games WHERE id_game = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Mencari game berdasarkan judul atau genre
    public function searchGames($keyword) {
        $like = "%" . $keyword . "%";
        $stmt = $this->conn->prepare("SELECT * FROM games WHERE judul LIKE ? OR genre LIKE ? OR developer LIKE ?");
        $stmt->bind_param("sss", $like, $like, $like);
        $stmt->execute();
        return $stmt->get_result();
    }

    // Menghitung total artikel game (untuk ikon dokumen di header)
    public function countGames() {
        $res = $this->conn->query("SELECT COUNT(*) AS total FROM games");
        return $res->fetch_assoc()['total'];
    }
}