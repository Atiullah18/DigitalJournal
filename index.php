<!DOCTYPE html>
<html>
<head>
<title>Digital Journal App</title>

<style>

body{
    margin:0;
    font-family:Arial,sans-serif;
    background:linear-gradient(135deg,#667eea,#764ba2);
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.container{
    width:1100px;
    background:white;
    padding:40px;
    border-radius:20px;
    box-shadow:0 15px 35px rgba(0,0,0,0.2);
    text-align:center;
}

.title{
    font-size:55px;
    color:#222;
    margin-bottom:30px;
}

.top-buttons{
    display:flex;
    justify-content:center;
    gap:20px;
    margin-bottom:30px;
}

.top-btn{
    text-decoration:none;
    background:#4f46e5;
    color:white;
    padding:18px 35px;
    border-radius:12px;
    font-size:22px;
    font-weight:bold;
    transition:.3s;
}

.top-btn:hover{
    transform:translateY(-5px);
    background:#3730a3;
}

.stats{
    display:flex;
    justify-content:center;
    gap:20px;
    margin:30px 0;
}

.stat-card{
    width:220px;
    background:#f8f9ff;
    padding:20px;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
    transition:.3s;
}

.stat-card:hover{
    transform:translateY(-5px);
}

.stat-card h3{
    color:#4f46e5;
    margin:10px 0;
}

.stat-card p{
    color:#666;
}

.cards{
    display:flex;
    justify-content:center;
    gap:30px;
    margin-top:30px;
}

.card{
    width:380px;
    padding:30px;
    border-radius:18px;
    background:#f8f9ff;
    border:1px solid #ddd;
    transition:.3s;
}

.card:hover{
    transform:translateY(-8px);
}

.green{
    background:#f5fff7;
}

.card-icon{
    font-size:80px;
}

.card h2{
    color:#4f46e5;
    font-size:36px;
}

.green h2{
    color:#16a34a;
}

.card p{
    color:#555;
    font-size:20px;
    line-height:1.7;
}

.card-btn{
    display:inline-block;
    margin-top:20px;
    text-decoration:none;
    background:#4f46e5;
    color:white;
    padding:14px 30px;
    border-radius:10px;
    font-size:18px;
    font-weight:bold;
}

.green .card-btn{
    background:#16a34a;
}

hr{
    border:none;
    height:1px;
    background:#ddd;
    margin:30px 0;
}

</style>
</head>

<body>

<div class="container">

<h1 class="title">
📖 Digital Journal App
</h1>

<div class="top-buttons">

<a href="add_entry.php" class="top-btn">
✍️ Add Entry
</a>

<a href="view_entries.php" class="top-btn">
📚 View Entries
</a>

</div>

<hr>

<div class="stats">

<a href="view_entries.php" class="stat-card-link">
<div class="stat-card">
📚
<h3>Total Entries</h3>
<p>Store all your journals safely.</p>
</div>
</a>

<a href="view_entries.php" class="stat-card-link">
<div class="stat-card">
😊
<h3>Mood Tracker</h3>
<p>Track your emotions daily.</p>
</div>
</a>

<a href="add_entry.php" class="stat-card-link">
<div class="stat-card">
🗓️
<h3>Daily Writing</h3>
<p>Build a journaling habit.</p>
</div>
</a>

</div>

<hr>

<div class="cards">

<div class="card">

<div class="card-icon">
✍️
</div>

<h2>Add Entry</h2>

<p>
Write your daily thoughts, memories and experiences in your personal digital journal.
</p>

<a href="add_entry.php" class="card-btn">
Create Entry
</a>

</div>

<div class="card green">

<div class="card-icon">
📚
</div>

<h2>View Entries</h2>

<p>
Read, edit and manage all your journal entries in one secure place.
</p>

<a href="view_entries.php" class="card-btn">
View Journal
</a>

</div>

</div>

</div>

</body>
</html>