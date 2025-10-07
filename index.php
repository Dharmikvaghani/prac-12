<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Event Manager</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Event List</h2>
<a href="create.php">➕ Add New Event</a>
<br><br>

<?php
$result = $conn->query("SELECT * FROM events ORDER BY date DESC");

if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='10'>
          <tr><th>ID</th><th>Title</th><th>Date</th><th>Status</th><th>Actions</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['title']}</td>
                <td>{$row['date']}</td>
                <td>{$row['status']}</td>
                <td>
                    <a href='update.php?id={$row['id']}'>✏️ Edit</a> | 
                    <a href='delete.php?id={$row['id']}'>❌ Delete</a>
                </td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "No events found!";
}
?>
</body>
</html>