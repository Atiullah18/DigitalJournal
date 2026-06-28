<?php
include 'config/db.php';

if(isset($_POST['submit']))
{
    $title = $_POST['title'];
    $mood = $_POST['mood'];
    $entry_date = $_POST['entry_date'];
    $journal_text = $_POST['journal_text'];

    mysqli_query($conn,"
    INSERT INTO journal_entries
    (title,mood,entry_date,journal_text)
    VALUES
    ('$title','$mood','$entry_date','$journal_text')
    ");

    echo "<script>alert('Journal Entry Saved Successfully!');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Add Entry</title>

<link rel="stylesheet" href="css/style.css">

<style>

.quote{
    background:#eef2ff;
    padding:15px;
    border-radius:10px;
    margin-bottom:20px;
    color:#4f46e5;
    font-weight:bold;
    text-align:center;
}

select{
    width:100%;
    padding:15px;
    border:1px solid #ccc;
    border-radius:10px;
    margin-bottom:20px;
    font-size:16px;
}

#count{
    text-align:right;
    color:#666;
    margin-top:5px;
    margin-bottom:15px;
}

</style>

</head>

<body>

<div class="container">

<h2>📖 Write Your Daily Journal</h2>

<div class="quote">
✨ Every day is a new page in your story.
</div>

<form method="POST">

<select name="title" required>

<option value="">
📖 Select Journal Type
</option>

<option>🏫 Study Notes</option>
<option>💻 Learning PHP</option>
<option>📚 Daily Learning</option>
<option>🎯 Goal Progress</option>
<option>😊 Personal Thoughts</option>
<option>🏆 Achievement</option>
<option>💼 Work Update</option>
<option>✈️ Travel Memory</option>
<option>❤️ Special Moment</option>
<option>📝 Daily Journal</option>

</select>

<select name="mood" required>

<option value="">
😊 Select Mood
</option>

<option>😊 Happy</option>
<option>😢 Sad</option>
<option>🤩 Excited</option>
<option>😡 Angry</option>
<option>😴 Tired</option>
<option>😌 Relaxed</option>

</select>

<input
type="date"
name="entry_date"
required
>

<textarea
id="journalText"
name="journal_text"
rows="6"
placeholder="Write your thoughts..."
required
></textarea>

<p id="count">0 Characters</p>

<button type="submit" name="submit">
💾 Save Entry
</button>

</form>

<br>

<center>

<a href="index.php" class="home-btn">
🏠 Home
</a>

</center>

</div>

<script>

const text = document.getElementById("journalText");
const count = document.getElementById("count");

text.addEventListener("input", function(){

count.innerHTML =
text.value.length + " Characters";

});

</script>

</body>
</html>