<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Event</title>
</head>
<body>
<h2>Add New Event</h2>

<form method="post">
    Title: <input type="text" name="title" required><br><br>
    Description: <textarea name="description"></textarea><br><br>
    Date: <input type="date" name="date" required><br><br>
    Status: 
    <select name="status">
        <option value="open">Open</option>
        <option value="closed">Closed</option>
    </select><br><br>
    <button type="submit" name="save">Save</button>
</form>

<?php
if (isset($_POST['save'])) {
    $title = $_POST['title'];
    $desc  = $_POST['description'];
    $date  = $_POST['date'];
    $status = $_POST['status'];

    $sql = "INSERT INTO events (title, description, date, status) 
            VALUES ('$title','$desc','$date','$status')";

    if ($conn->query($sql)) {
        echo "✅ Event added successfully!";
        header("refresh:1; url=index.php");
    } else {
        echo "❌ Error: " . $conn->error;
    }
}
?>
</body>
</html>