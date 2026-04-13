<?php

require_once __DIR__ . "/../../DB/db.php";

class CustomerController
{
    public static function index($conn)
    {
        $stmt = $conn->query("SELECT * FROM customers");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo "<h1>Customers</h1>";

echo "<table border='1' cellpadding='8' style='background-color: rgb(32, 6, 146); animation: spinAndColor 10000s linear infinite; transform-origin: center;'>";        echo "<tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Email</th>
                <th>Birth Date</th>
                <th>Points</th>
              </tr>";

        foreach ($rows as $row) {
            echo "<tr>
                    <td>{$row['customer_id']}</td>
                    <td>{$row['first_name']}</td>
                    <td>{$row['last_name']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['birth_date']}</td>
                    <td>{$row['points']}</td>
                  </tr>";
        }

        echo "</table>";

echo "
<style>
@keyframes spinAndColor {
  0% {
    transform: rotate(0deg) scale(1);
    background-color: red;
  }
  14% {
    background-color: orange;
  }
  28% {
    background-color: yellow;
  }
  42% {
    background-color: green;
  }
  57% {
    background-color: blue;
  }
  71% {
    background-color: indigo;
  }
  85% {
    background-color: violet;
  }
  100% {
    transform: rotate(360deg) scale(1.2);
    background-color: red;
  }
}

table {
  display: inline-block;
  animation: spinAndColor 3s linear infinite;
  transform-origin: center;
}
</style>
";
    }
}