<?php
$host = "172.22.128.1";
$user = "store_manager07042026";
$pass = "potato";
$db   = "store_2026_07_04";

require_once 'db_setup.php'; 

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$result = $conn->query("SELECT * FROM `customers` ORDER BY `surname`, `name`");
?>
<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <title>Client list</title>
</head>
<body>
    <h2>Client list</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Surname</th>
                <th>E-mail</th>
                <th>Birth date</th>
                <th>Points</th>
            </tr>
        </thead>
        <tbody>
            <?php
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                        <td>{$row['customer_id']}</td>
                        <td>{$row['name']}</td>
                        <td>{$row['surname']}</td>
                        <td>{$row['email']}</td>
                        <td>{$row['birth_date']}</td>
                        <td>{$row['points']}</td>
                    </tr>";
                }
            ?>
        </tbody>
    </table>
</body>
</html>
<?php $conn->close(); ?>