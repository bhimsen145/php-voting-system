<?php
include 'db.php';

if (isset($_POST['candidate'])) {
    $id = $_POST['candidate'];

    $conn->query("UPDATE candidates SET votes = votes + 1 WHERE id = $id");

    echo "<script>
        alert('Vote Submitted Successfully!');
        window.location.href='index.php';
    </script>";
}
?>