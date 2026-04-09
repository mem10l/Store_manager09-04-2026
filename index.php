<?php
$host = "172.22.128.1";
$user = "store_manager07042026";
$pass = "potato";
$db   = "store_2026_07_04";

require_once 'db_setup.php';
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$result = $conn->query("
    SELECT c.*, o.order_id, o.date, o.status, o.comment, o.delivery_date
    FROM `customers` c
    LEFT JOIN `orders` o ON c.customer_id = o.customer_id
    ORDER BY c.surname, c.name, o.date
");
function groupCustomersWithOrders(mysqli_result $result): array {
    $customers = [];
    while ($row = $result->fetch_assoc()) {
        $cid = $row['customer_id'];
        if (!isset($customers[$cid])) {
            $customers[$cid] = [
                'name'       => $row['name'],
                'surname'    => $row['surname'],
                'email'      => $row['email'],
                'points'     => $row['points'],
                'orders'     => []
            ];
        }
        if ($row['order_id']) {
            $customers[$cid]['orders'][] = [
                'order_id'      => $row['order_id'],
                'date'          => $row['date'],
                'status'        => $row['status'],
                'comment'       => $row['comment'],
                'delivery_date' => $row['delivery_date']
            ];
        }
    }
    return $customers;
}
$customers = groupCustomersWithOrders($result);
$conn->close();

// Build rows
$rows = "";
foreach ($customers as $c) {
    $orderRows = "";
    if (empty($c['orders'])) {
        $orderRows = "<p><i>No orders.</i></p>";
    } else {
        $cells = "";
        foreach ($c['orders'] as $o) {
            $cells .= "
                <tr>
                    <td>{$o['order_id']}</td>
                    <td>{$o['date']}</td>
                    <td>{$o['status']}</td>
                    <td>{$o['comment']}</td>
                    <td>{$o['delivery_date']}</td>
                </tr>";
        }
        $orderRows = "
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Comment</th>
                        <th>Delivery date</th>
                    </tr>
                </thead>
                <tbody>$cells</tbody>
            </table>";
    }

    $rows .= "
        <h3>{$c['name']} {$c['surname']} — {$c['email']} | Points: {$c['points']}</h3>
        $orderRows
        <hr>";
}

?>

<!DOCTYPE html>
<html lang='lv'>
<head>
    <meta charset='UTF-8'>
    <title>Client list</title>
    <style>
        table { border-collapse: collapse; width: 100%; margin-bottom: 10px; }
        th, td { border: 1px solid #ccc; padding: 6px 10px; text-align: left; }
        hr { margin: 20px 0; border: none; border-top: 1px solid #ccc; }
    </style>
</head>
<body>
    <h2>Client list</h2>
    <?= $rows ?>
</body>
</html>