<?php
$conn = new mysqli("localhost","root","","deshskill");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM job_applications ORDER BY applied_at DESC";
$result = $conn->query($sql);

if (!$result) {
    die("SQL Error: " . $conn->error);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Job Applications</title>
    <style>
        body { font-family: Arial; background:#f4f6f9; padding:20px; }
        h2 { margin-bottom:20px; }
        table { width:100%; border-collapse: collapse; background:white; }
        th, td { padding:10px; border:1px solid #ddd; text-align:left; }
        th { background:#2c3e50; color:white; }
        tr:nth-child(even){ background:#f2f2f2; }
    </style>
</head>
<body>

<h2>📋 Job Applications</h2>

<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Village</th>
    <th>Skill</th>
    <th>Experience</th>
    <th>Message</th>
    <th>Applied Date</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['applicant_name']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td><?php echo $row['phone']; ?></td>
    <td><?php echo $row['village']; ?></td>
    <td><?php echo $row['skill']; ?></td>
    <td><?php echo $row['experience']; ?></td>
    <td><?php echo $row['message']; ?></td>
    <td><?php echo $row['applied_at']; ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>