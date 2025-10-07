<?php include 'db.php'; ?>

<?php
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM events WHERE id=$id");
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Event</title>
</head>
<body>
<h2>Edit Event</h2>

<form method="post">
    Title: <input type="text" name="title" value="<?= $row['title'] ?>" required><br><br>
    Description: <textarea name="description"><?= $row['description'] ?></textarea><br><br>
    Date: <input type="date" name="date" value="<?= $row['date'] ?>" required><br><br>
    Status: 
    <select name="status">
        <option value="open" <?= $row['status']=='open'?'selected':'' ?>>Open</option>
        <option value="closed" <?= $row['status']=='closed'?'selected':'' ?>>Closed</option>
    </select><br><br>
    <button type="submit" name="update">Update</button>
</form>

<?php
if (isset($_POST['update'])) {
    $title = $_POST['title'];
    $desc  = $_POST['description'];
    $date  = $_POST['date'];
    $status = $_POST['status'];

    $sql = "UPDATE events SET title='$title', description='$desc', date='$date', status='$status' WHERE id=$id";

    if ($conn->query($sql)) {
        echo "✅ Event updated successfully!";
        header("refresh:1; url=index.php");
    } else {
        echo "❌ Error: " . $conn->error;
    }
}
?>
</body>
</html>