<?php
$conn = new mysqli("localhost", "root", "", "sql_injection");
if ($conn->connect_error) {
    die("Connection failed");
}

if (isset($_POST['search'])) {
    $name = $_POST['name'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $name);
    $stmt->execute();
    $result = $stmt->get_result();
}
?>

<!DOCTYPE html>
<html>
<body>

<form method="post">
    <input type="text" name="name">
    <input type="submit" name="search" value="Search">
</form>

<?php
if (isset($result)) {
    while ($row = $result->fetch_assoc()) {
        echo $row['username'];
    }
}
?>

</body>
</html>