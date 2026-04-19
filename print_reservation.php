<?php include('db.php'); ?>
    <form method="GET">
        Enter Date (YYYY-MM-DD): <input type="text" name="date" value="2026-04-18">
        <button type="submit">View List</button>
    </form>
<?php
if (isset($_GET['date'])) {
    $date = $_GET['date'];
    $res = $conn->query("SELECT Customers.first_name, Customers.last_name FROM Reservations 
                         JOIN Customers ON Reservations.customer_id = Customers.customer_id 
                         WHERE Reservations.check_in = '$date'");
    echo "<h3>Reservations for $date to Check in:</h3>";
    while ($row = $res->fetch_assoc())
        echo $row['first_name'] . " " . $row['last_name'] . " (Confirmed)<br>";
}?>
<div style="margin-top: 40px; padding-bottom: 40px;">
    <a href="index.php" style="color: #3F51B5; text-decoration: none; font-weight: bold; font-size: 18px;">
        &larr; Return to Main Menu
    </a>
</div>
