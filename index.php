<?php
$host = "172.22.128.1";
$user = "store_manager07042026";
$pass = "potato";
$db   = "store_2026_07_04";

require_once 'db_setup.php';
function connectToDatabase(string $host, string $user, string $pass, string $db): mysqli {
    $conn = new mysqli($host, $user, $pass, $db);
    if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);
    return $conn;
}

function fetchCustomerOrders(mysqli $conn): mysqli_result {
    return $conn->query("
        SELECT c.*, o.*
        FROM `customers` c
        LEFT JOIN `orders` o ON c.customer_id = o.customer_id
        ORDER BY c.surname, c.name, o.date
    ");
}
function transformToHierarchical(mysqli_result $result): array {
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
function renderOrdersTable(array $orders): string {
    if (empty($orders)) return "<p><i>No orders.</i></p>";
    $cells = "";
        foreach ($orders as $o) {
        $cells .= "
            <tr>
                <td>{$o['order_id']}</td>
                <td>{$o['date']}</td>
                <td>{$o['status']}</td>
                <td>{$o['comment']}</td>
                <td>{$o['delivery_date']}</td>
            </tr>";
    }
    return "
        <table>
            <thead>
                <tr>
                    <th>ID</th><th>Date</th><th>Status</th><th>Comment</th><th>Delivery date</th>
                </tr>
            </thead>
            <tbody>$cells</tbody>
        </table>";
}

function renderHTML(array $customers): string {
    $rows = "";
    foreach ($customers as $c) {
        $rows .= "
            <h3>{$c['name']} {$c['surname']} — {$c['email']} | Points: {$c['points']}</h3>
            " . renderOrdersTable($c['orders']);
    }
    return $rows;
}

// Main
$conn      = connectToDatabase($host, $user, $pass, $db);
$customers = transformToHierarchical(fetchCustomerOrders($conn));
$conn->close();
?>

<!DOCTYPE html>
<html lang='lv'>
<head>
    <meta charset='UTF-8'>
    <title>Client list</title>
    <style>
        table { border-collapse: collapse; width: 100%; margin-bottom: 10px; }
        th, td { border: 1px solid #000000; padding: 6px 10px; text-align: left; }
    </style>
</head>
<body>
    <h2>Client list</h2>
    <?= renderHTML($customers) ?>
</body>
</html>