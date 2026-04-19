<?php
include('db.php');
$room_type = $_POST['room_type'] ?? '';
$room_number = $_POST['room_number'] ?? '';
$check_in = $_POST['check_in'] ?? '';
$check_out = $_POST['check_out'] ?? '';

$fname = $_POST['first_name'] ?? 'John';
$lname = $_POST['last_name'] ?? 'Lee';
$address = $_POST['address'] ?? '123 Main St';
$city = $_POST['city'] ?? 'Ann Arbor';
$state = $_POST['state'] ?? 'MI';

if (isset($_POST['confirm'])) {
    $sql = "INSERT INTO Customers (first_name, last_name, address, city, `state` ) VALUES ('$fname', '$lname','$address','$city','$state')";
    $success = false;
    if ($conn->query($sql) === TRUE) {
        $customer_id = $conn->insert_id;

        $sql_room = "SELECT room_id FROM Rooms WHERE room_number = '$room_number' LIMIT 1";
        $result = $conn->query($sql_room);
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $room_id = $row['room_id'];
            $sql_res = "INSERT INTO Reservations (customer_id, room_id, check_in, check_out) 
                        VALUES ($customer_id, $room_id, '$check_in', '$check_out')";

            if ($conn->query($sql_res) === TRUE) {
                $success = true;
            }
        }
    }
    $message = $success ? "Reservation and Customer Info successfully saved to database!" : "Reservation or Customer Info Failed saved to database!";
}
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
            margin-top: 30px;
        }

        .receipt-box {
            border: 2px solid #4A76C5;
            width: 400px;
            margin: 20px auto;
            padding: 20px;
            text-align: left;
            background-color: #f9f9f9;
        }

        .btn {
            background-color: #4A76C5;
            color: white;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
            margin: 10px;
        }

        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body>

    <div class="header">
        <h3>Motel Reservation Systems</h3>
        <h4>Lee Inn and Suites, Romulus, MI</h4>
    </div>

    <div class="receipt-box" id="reservation-details">
        <h3>Reservation Summary</h3>
        <hr>
        <p><strong>Name:</strong> <?php echo $fname . " " . $lname; ?></p>
        <p><strong>Customer Address:</strong> <?php echo $address . "," . $city . "," . $state; ?></p>
        <p><strong>Room:</strong> <?php echo $room_number . " " . $room_type; ?></p>
        <p><strong>Check in:</strong> <?php echo $check_in; ?></p>
        <p><strong>Check out:</strong> <?php echo $check_out; ?></p>
        <p><strong>Status:</strong> Confirmed</p>
    </div>

    <div class="no-print">
        <?php if (isset($message))
            echo "<p style='color:green'>$message</p>"; ?>

        <form method="post">
            <input type="hidden" name="first_name" value="<?php echo $fname; ?>">
            <input type="hidden" name="last_name" value="<?php echo $lname; ?>">
            <input type="hidden" name="address" value="<?php echo $address; ?>">
            <input type="hidden" name="city" value="<?php echo $city; ?>">
            <input type="hidden" name="state" value="<?php echo $state; ?>">
            <input type="hidden" name="room_number" value="<?php echo $room_number; ?>">
            <input type="hidden" name="room_type" value="<?php echo $room_type; ?>">
            <input type="hidden" name="check_in" value="<?php echo $check_in; ?>">
            <input type="hidden" name="check_out" value="<?php echo $check_out; ?>">
            <button type="submit" name="confirm" class="btn">Save to Database</button>
            <button type="button" onclick="window.print()" class="btn">Print Reservation</button>
        </form>

        <br>
        <a href="index.php">Return to Main Menu</a>
    </div>

</body>

</html>