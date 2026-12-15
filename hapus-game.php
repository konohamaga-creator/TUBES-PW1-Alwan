<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

require_once('model/Game.php');
$id = $_GET['id'];
$game = new Game();

$result = $game->delete($id);
if ($result) {
    $pesan = 'deleted';
} else {
    $pesan = 'gagal';
}
header('location: artikel-game.php?pesan=' . $pesan);
exit;
?>