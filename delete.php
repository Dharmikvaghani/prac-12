<?php include 'db.php'; ?>

<?php
$id = $_GET['id'];
$sql = "DELETE FROM events WHERE id=$id";

if ($conn->query($sql)) {
    echo "✅ Event deleted!";
    header("refresh:1; url=index.php");
} else {
    echo "❌ Error: " . $conn->error;
}
?>