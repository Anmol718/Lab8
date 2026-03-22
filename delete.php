<?php
require_once './db/conn.php';

$id = (int) $_GET['id'];
if ($id > 0) {
    $conn->query("DELETE FROM client_info WHERE client_id = $id");
}

header("Location: index.php");
exit;
?>
