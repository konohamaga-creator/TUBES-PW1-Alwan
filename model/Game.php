<?php
require_once __DIR__ . '/../config/Koneksi.php';

class Game extends Koneksi {
    private $conn;

    public function __construct() {
        parent::__construct();
        $this->conn = $this->getConnection();
    }

    // Mengambil semua game untuk halaman utama & tabel admin
    public function getAllGames() {
        $sql = "SELECT * FROM games ORDER BY id_game DESC";
        return $this->conn->query($sql);
    }

    // Mengambil detail 1 game berdasarkan ID (gaya dosen)
    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM games WHERE id_game = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Alias untuk detail.php & halaman publik yang sudah ada
    public function getGameById($id) {
        return $this->getById($id);
    }

    // Mencari game berdasarkan judul, genre, atau developer
    public function searchGames($keyword) {
        $like = "%" . $keyword . "%";
        $stmt = $this->conn->prepare("SELECT * FROM games WHERE judul LIKE ? OR genre LIKE ? OR developer LIKE ?");
        $stmt->bind_param("sss", $like, $like, $like);
        $stmt->execute();
        return $stmt->get_result();
    }

    // Menghitung total artikel game
    public function countGames() {
        $res = $this->conn->query("SELECT COUNT(*) AS total FROM games");
        return $res->fetch_assoc()['total'];
    }

    // Tambah artikel game baru (Insert)
    public function insert($judul, $genre, $developer, $negara, $tahun_rilis, $deskripsi, $gambar) {
        $stmt = $this->conn->prepare("INSERT INTO games (judul, genre, developer, negara, tahun_rilis, deskripsi, gambar) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssss", $judul, $genre, $developer, $negara, $tahun_rilis, $deskripsi, $gambar);
        return $stmt->execute();
    }

    // Edit artikel game (Update)
    public function update($id, $judul, $genre, $developer, $negara, $tahun_rilis, $deskripsi, $gambar) {
        $stmt = $this->conn->prepare("UPDATE games SET judul = ?, genre = ?, developer = ?, negara = ?, tahun_rilis = ?, deskripsi = ?, gambar = ? WHERE id_game = ?");
        $stmt->bind_param("sssssssi", $judul, $genre, $developer, $negara, $tahun_rilis, $deskripsi, $gambar, $id);
        return $stmt->execute();
    }

    // Hapus artikel game (Delete)
    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM games WHERE id_game = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}