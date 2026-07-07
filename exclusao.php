<?php

require 'config.php';

$id = (int) $_GET['id'];

$stmt = $conexao->prepare('DELETE FROM produtos WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();

$stmt->close();

header('Location: index.php');
exit;

?>