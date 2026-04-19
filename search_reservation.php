<?php
include('db.php');

// Capture search term
$search_name = $_POST['last_name_search'] ?? '';
$results = null;

if (!empty($search_name)) {
    $safe_name = $conn->real_escape_string($search_name);

    $sql = "SELECT c.first_name, c.last_name, rm.room_number, rm.room_type, r.check_in, r.check_out 
            FROM Customers c
            JOIN Reservations r ON c.customer_id = r.customer_id
            JOIN Rooms rm ON r.room_id = rm.room_id
            WHERE c.last_name LIKE '%$safe_name%'
            ORDER BY r.check_in DESC";

    $results = $conn->query($sql);
}
?>

<!DOCTYPE html>
<html>

<head>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            padding-top: 50px;
        }

        .header h2,
        .header h3 {
            margin: 5px;
        }

        .search-container {
            margin-top: 40px;
        }

        .search-container p {
            font-size: 18px;
            margin-bottom: 15px;
        }

        .search-form {
            padding-left: 200px;
        }

        input[type="text"] {
            background-color: #D1D9FF;
            border: 1px solid #777;
            padding: 5px;
            width: 220px;
            height: 25px;
            font-size: 16px;
        }

        .btn-search {
            margin-top: 20px;
            padding: 8px 25px;
            background-color: #3F51B5;
            color: white;
            border: none;
            cursor: pointer;
        }

        table {
            margin: 30px auto;
            border-collapse: collapse;
            width: 80%;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: #f4f4f4;
        }

        .no-result {
            color: red;
            margin-top: 20px;
        }

        .back-link {
            display: block;
            margin-top: 30px;
            color: #3F51B5;
            text-decoration: none;
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>Motel Reservation System</h2>
        <h3>Lee Inn and Suites, Romulus, MI</h3>
    </div>

    <div class="search-container">
        <p>Find the following Reservation</p>
        <form method="POST" action="search_reservation.php" class="search-form">
            <label for="last_name_search">Last Name: </label>
            <input type="text" name="last_name_search" id="last_name_search" value="<?php echo htmlspecialchars($search_name); ?>">
            <br>
            <button type="submit" class="btn-search" style="margin-top: 15px;">
                Search
            </button>
        </form>
    </div>

    <?php if ($results): ?>
        <?php if ($results->num_rows > 0): ?>
            <table>
                <tr>
                    <th>Guest Name</th>
                    <th>Room #</th>
                    <th>Room Type</th>
                    <th>Check-in Date</th>
                    <th>Check-out Date</th>
                </tr>
                <?php while ($row = $results->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['first_name'] . " " . $row['last_name']; ?></td>
                        <td><?php echo $row['room_number']; ?></td>
                        <td><?php echo $row['room_type']; ?></td>
                        <td><?php echo $row['check_in']; ?></td>
                        <td><?php echo $row['check_out']; ?></td>
                    </tr>
                <?php endwhile; ?>
            </table>
        <?php else: ?>
            <p class="no-result">No reservations found for "<?php echo htmlspecialchars($search_name); ?>"</p>
        <?php endif; ?>
    <?php endif; ?>

    <a href="index.php" class="back-link">← Return to Main Menu</a>

</body>

</html>