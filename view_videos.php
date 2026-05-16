<?php
$conn = new mysqli("localhost","root","","deshskill");

if($conn->connect_error){
    die("Connection Failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM videos ORDER BY uploaded_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Uploaded Skills</title>

<style>
body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:linear-gradient(to right,#f1f8e9,#e8f5e9);
    padding:30px;
}

h2{
    text-align:center;
    color:#2e7d32;
    margin-bottom:30px;
}

.container{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(320px,1fr));
    gap:25px;
}

.card{
    background:white;
    padding:15px;
    border-radius:12px;
    box-shadow:0 6px 15px rgba(0,0,0,0.1);
}

.card h3{
    margin:5px 0;
    color:#2e7d32;
}

.card p{
    margin:4px 0;
    font-size:14px;
    color:#555;
}

video{
    width:100%;
    border-radius:10px;
    margin-top:10px;
}

.back-btn{
    display:block;
    width:200px;
    margin:20px auto;
    text-align:center;
    padding:10px;
    background:#1976d2;
    color:white;
    text-decoration:none;
    border-radius:8px;
}

.back-btn:hover{
    background:#0d47a1;
}
</style>
</head>

<body>

<h2>Uploaded Skill Videos</h2>

<a href="upload_video.php" class="back-btn">Upload New Video</a>

<div class="container">

<?php
if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
?>

    <div class="card">
        <h3><?php echo htmlspecialchars($row['user_name']); ?></h3>
        <p><strong>Skill:</strong> <?php echo htmlspecialchars($row['skill']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($row['email']); ?></p>
        <p><strong>Phone:</strong> <?php echo htmlspecialchars($row['phone']); ?></p>
        <p><strong>Uploaded:</strong> <?php echo $row['uploaded_at']; ?></p>

        <video controls>
            <source src="<?php echo $row['video_path']; ?>" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    </div>

<?php
    }
}else{
    echo "<p>No videos uploaded yet.</p>";
}
?>

</div>

</body>
</html>
