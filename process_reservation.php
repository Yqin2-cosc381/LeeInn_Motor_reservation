<?php
include('db.php');

$room_type = $_POST['room_type'] ?? '';
$room_number = $_POST['room_number'] ?? '';
$check_in = $_POST['check_in'] ?? '';
$check_out = $_POST['check_out'] ?? '';

echo '<script>console.log(' . json_encode($room_type) . ');</script>';

$search_query = "";

if (isset($_POST['search_term']) && !empty($_POST['search_term'])) {
    $type = $conn->real_escape_string($_POST['search_term']);
    $search_query = " WHERE room_type = '$type'";

} elseif (!empty($room_type) || !empty($room_number)) {
    $type_val = $conn->real_escape_string($room_type);
    $num_val = $conn->real_escape_string($room_number);

    if (!empty($room_type) && !empty($room_number)) {
        $search_query = " WHERE room_type = '$type_val' AND room_number = '$num_val'";
    } else {
        $search_query = " WHERE room_type = '$type_val' OR room_number = '$num_val'";
    }
}

$sql = "SELECT * FROM Rooms" . $search_query . " ORDER BY price_per_night ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>

<head>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
        }

        .header {
            color: #2E7D32;
        }

        table {
            margin: 20px auto;
            border-collapse: collapse;
            width: 60%;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 10px;
        }

        th {
            background-color: #3F51B5;
            color: white;
        }

        .search-box {
            margin-bottom: 20px;
        }

        .next-btn {
            background-color: #3F51B5;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
        }

        .room-row {
            cursor: pointer;
            transition: background 0.3s;
        }

        .room-row:hover {
            background-color: #f0f0f0;
        }

        .selected-row {
            background-color: #D1D9FF !important;
            border: 2px solid #3F51B5;
        }
    </style>

    <script>
        function selectRoom(roomNum, roomType, element) {
            document.getElementById('hidden_room_number').value = roomNum;
            document.getElementById('hidden_room_type').value = roomType;

            document.querySelectorAll('.room-row').forEach(row => row.style.backgroundColor = 'white');
            element.style.backgroundColor = '#D1D9FF';

            document.getElementById('display_room').innerText = roomNum;
            document.getElementById('display_type').innerText = roomType;
        }
    </script>

</head>

<body>

    <div class="header">
        <h2>Room Processing & Search</h2>
        <p>Selected: Room <span id="display_room"><?php echo htmlspecialchars($room_number); ?></span>
            (<span id="display_type"><?php echo htmlspecialchars($room_type); ?></span>)</p>
    </div>

    <div class="search-box">
        <form method="POST" action="process_reservation.php">
            <input type="hidden" name="check_in" value="<?php echo htmlspecialchars($check_in); ?>">
            <input type="hidden" name="check_out" value="<?php echo htmlspecialchars($check_out); ?>">
            <input type="text" name="search_term" placeholder="Search Room Type (QQ, Q, K)">
            <button type="submit">Search & Sort</button>
        </form>
    </div>

    <table>
        <tr>
            <th>Room #</th>
            <th>Type</th>
            <th>Price/Night</th>
        </tr>
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr class='room-row' style='cursor:pointer;' onclick=\"selectRoom('" . $row["room_number"] . "', '" . $row["room_type"] . "', this)\">
                <td>" . $row["room_number"] . "</td>
                <td>" . $row["room_type"] . "</td>
                <td>$" . $row["price_per_night"] . "</td>
              </tr>";
            }
        }
        ?>
    </table>

    <br><br>
    <form action="guest_info.php" method="POST">
        <input type="hidden" name="room_number" id="hidden_room_number"
            value="<?php echo htmlspecialchars($room_number); ?>">
        <input type="hidden" name="room_type" id="hidden_room_type" value="<?php echo htmlspecialchars($room_type); ?>">

        <input type="hidden" name="check_in" value="<?php echo htmlspecialchars($check_in); ?>">
        <input type="hidden" name="check_out" value="<?php echo htmlspecialchars($check_out); ?>">

        <button type="submit" class="next-btn">Continue to Guest Information</button>
    </form>

</body>

</html>