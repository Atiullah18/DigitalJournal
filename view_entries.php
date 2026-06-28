<?php
include 'config/db.php';

$result = mysqli_query(
$conn,
"SELECT * FROM journal_entries ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html>
<head>

<title>View Entries</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="container">

<h2>📚 Journal Entries</h2>

<input
type="text"
id="searchInput"
placeholder="🔍 Search Journal Entries..."
style="
width:300px;
padding:12px;
border-radius:8px;
border:1px solid #ccc;
margin-bottom:20px;
"
>

<table id="journalTable">

<tr>
<th>ID</th>
<th>Title</th>
<th>Mood</th>
<th>Date</th>
<th>Entry</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['title']; ?></td>

<td>

<?php

if($row['mood']=="Happy")
{
    echo "<span style='color:green;font-weight:bold;'>😊 Happy</span>";
}
else if($row['mood']=="Sad")
{
    echo "<span style='color:red;font-weight:bold;'>😢 Sad</span>";
}
else if($row['mood']=="Excited")
{
    echo "<span style='color:blue;font-weight:bold;'>🤩 Excited</span>";
}
else
{
    echo "<span style='font-weight:bold;'>😐 ".$row['mood']."</span>";
}

?>

</td>

<td><?php echo $row['entry_date']; ?></td>

<td><?php echo $row['journal_text']; ?></td>

<td>

<a
class="edit"
href="edit_entry.php?id=<?php echo $row['id']; ?>"
>
✏️ Edit
</a>

|

<a
class="delete"
onclick="return confirm('Are you sure you want to delete this journal entry?')"
href="delete_entry.php?id=<?php echo $row['id']; ?>"
>
🗑️ Delete
</a>

</td>

</tr>

<?php } ?>

</table>

<br><br>

<center>

<a href="index.php" class="home-btn">
🏠 Home
</a>

</center>

</div>

<script>

const searchInput = document.getElementById("searchInput");

searchInput.addEventListener("keyup", function(){

let filter = searchInput.value.toLowerCase();

let rows = document.querySelectorAll("#journalTable tr");

for(let i=1;i<rows.length;i++)
{
let text = rows[i].innerText.toLowerCase();

if(text.includes(filter))
{
rows[i].style.display="";
}
else
{
rows[i].style.display="none";
}
}

});

</script>

</body>
</html>