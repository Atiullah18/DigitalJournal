<?php

include 'config/db.php';

$id=$_GET['id'];

$data=mysqli_query(
$conn,
"SELECT * FROM journal_entries WHERE id=$id"
);

$row=mysqli_fetch_assoc($data);

if(isset($_POST['update']))
{
$title=$_POST['title'];
$mood=$_POST['mood'];
$entry_date=$_POST['entry_date'];
$journal_text=$_POST['journal_text'];

mysqli_query($conn,"
UPDATE journal_entries
SET
title='$title',
mood='$mood',
entry_date='$entry_date',
journal_text='$journal_text'
WHERE id=$id
");

header("Location:view_entries.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Entry</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

<h2>✏️ Edit Entry</h2>

<form method="POST">

<input type="text" name="title"
value="<?php echo $row['title']; ?>">

<input type="text" name="mood"
value="<?php echo $row['mood']; ?>">

<input type="date" name="entry_date"
value="<?php echo $row['entry_date']; ?>">

<textarea name="journal_text" rows="6"><?php echo $row['journal_text']; ?></textarea>

<button name="update">
✅ Update Entry
</button>

</form>

</div>

</body>
</html>