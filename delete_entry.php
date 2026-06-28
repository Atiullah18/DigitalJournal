<?php

include 'config/db.php';

$id=$_GET['id'];

mysqli_query(
$conn,
"DELETE FROM journal_entries WHERE id=$id"
);

header("Location:view_entries.php");

?>