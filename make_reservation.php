<?php include('db.php'); ?>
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
            margin-bottom: 20px;
        }

        table {
            margin: 0 auto 20px;
            border-collapse: collapse;
            background-color: #E8EAF6;
            width: 80%;
        }

        th,
        td {
            border: 1px solid white;
            padding: 10px;
            font-size: 12px;
            width: 60px;
            height: 40px;
        }

        .blue-header {
            background-color: #3F51B5;
            color: white;
        }

        .form-container {
            display: grid;
            grid-template-columns: 140px 180px 140px 180px;
            gap: 20px 10px;
            width: 700px;
            margin: 40px auto;
            text-align: left;
            align-items: center;
        }

        input {
            background-color: #4A76C5;
            border: none;
            color: white;
            padding: 10px;
            width: 100%;
            box-sizing: border-box;
        }

        .btn-container {
            width: 700px;
            margin: 0 auto;
        }

        .btn-next {
            background-color: #4A76C5;
            color: white;
            padding: 10px 40px;
            border: none;
            float: right;
            cursor: pointer;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>Motel Reservation Systems</h2>
        <h3>Lee Inn and Suites, Romulus, MI</h3>
    </div>

    <table>
        <tr class="blue-header">
            <td></td>
            <td></td>
            <td>105</td>
            <td>107<br>QQ</td>
            <td></td>
            <td>111<br>K</td>
            <td>113<br>QQ</td>
            <td>115<br>QQ</td>
            <td>117<br>K</td>
            <td>119<br>QQ</td>
            <td>121<br>QQ</td>
            <td>123<br>QQ</td>
            <td>125<br>Q</td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td>112<br>K</td>
            <td>114<br>K</td>
            <td>116<br>Q</td>
            <td>118<br>K</td>
            <td>120<br>K</td>
            <td>122<br>QQ</td>
            <td>124<br>Q</td>
        </tr>
        <tr style="background-color: #D1D9FF;">
            <td>201<br>Q</td>
            <td>203<br>QQ</td>
            <td>205<br>QQ</td>
            <td>207<br>QQ</td>
            <td>209<br>QQ</td>
            <td>211<br>QQ</td>
            <td>213<br>QQ</td>
            <td>215<br>QQ</td>
            <td>217<br>QQ</td>
            <td>219<br>QQ</td>
            <td>221<br>QQ</td>
            <td>223<br>QQ</td>
            <td>225<br>Q</td>
        </tr>
        <tr>
            <td></td>
            <td>202<br>QQ</td>
            <td>204<br>K</td>
            <td>206<br>K</td>
            <td>208<br>K</td>
            <td>210<br>K</td>
            <td>212<br>K</td>
            <td>214<br>K</td>
            <td>216<br>K</td>
            <td>218<br>K</td>
            <td>220<br>K</td>
            <td>222<br>Q</td>
            <td>224<br>Q</td>
        </tr>
    </table>

    <form action="process_reservation.php" method="POST">
        <div class="form-container">
            <!-- Row 1 -->
            <label>Room Type (QQ, Q, K)</label>
            <input type="text" name="room_type">

            <label style="padding-left: 20px;">Check in Date</label>
            <input type="text" name="check_in" placeholder="YYYY-MM-DD">

            <!-- Row 2 -->
            <label>Room Number</label>
            <input type="text" name="room_number">

            <label style="padding-left: 20px;">Check out Date</label>
            <input type="text" name="check_out" placeholder="YYYY-MM-DD">
        </div>

        <div class="btn-container">
            <button type="submit" class="btn-next">Next</button>
        </div>
    </form>
</body>

</html>