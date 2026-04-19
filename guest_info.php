<?php
$room_type = $_POST['room_type'] ?? '';
$room_number = $_POST['room_number'] ?? '';
$check_in = $_POST['check_in'] ?? '';
$check_out = $_POST['check_out'] ?? '';
?>

<!DOCTYPE html>
<html>

<head>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .container {
            width: 600px;
            margin: 50px auto;
            text-align: center;
        }

        .header {
            margin-bottom: 40px;
        }

        /* Form Layout */
        .form-row {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            justify-content: flex-start;
        }

        label {
            width: 120px;
            text-align: left;
            font-weight: bold;
            padding-left: 50px;
        }

        input {
            background-color: #4A76C5;
            border: none;
            color: white;
            padding: 10px;
            width: 180px;
        }

        /* Special width for Address field */
        .address-input {
            width: 350px;
        }

        .btn-next {
            background-color: #4A76C5;
            color: white;
            padding: 10px 40px;
            border: none;
            float: right;
            margin-top: 30px;
            cursor: pointer;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="header">
            <h3>Motel Reservation Systems</h3>
            <h4>Lee Inn and Suites, Romulus, MI</h4>
        </div>

        <form action="confirmation.php" method="POST">
            <div class="form-row">
                <label>First Name</label>
                <input type="text" name="first_name" required>
            </div>

            <div class="form-row">
                <label>Last Name</label>
                <input type="text" name="last_name" required>
            </div>

            <div class="form-row">
                <label>Address</label>
                <input type="text" name="address" class="address-input">
            </div>

            <div class="form-row">
                <label>City</label>
                <input type="text" name="city">
            </div>

            <div class="form-row">
                <label>State</label>
                <input type="text" name="state">
            </div>
            <input type="hidden" name="room_number" id="hidden_room_number"
                value="<?php echo htmlspecialchars($room_number); ?>">
            <input type="hidden" name="room_type" id="hidden_room_type"
                value="<?php echo htmlspecialchars($room_type); ?>">

            <input type="hidden" name="check_in" value="<?php echo htmlspecialchars($check_in); ?>">
            <input type="hidden" name="check_out" value="<?php echo htmlspecialchars($check_out); ?>">
            <button type="submit" class="btn-next">Next</button>
        </form>
    </div>

</body>

</html>