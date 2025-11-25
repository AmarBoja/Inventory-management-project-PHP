<?php
require 'db.php';
$id = $_GET['id'];
$conn->query("DELETE FROM equipment WHERE id=$id");
header("Location: index.php");
exit;
