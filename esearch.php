<!DOCTYPE html>
<html>
<head>
    <title>Search Exhibition</title>
    <style>
        body {
            background-color: lavender;
            font-family: "Verdana", sans-serif;
        }
        h1 {
            text-align: center;
            border: 9px solid grey;
            padding: 10px;
        }
        table {
            border-collapse: collapse;
            width: 60%;
            margin: 30px auto;
        }
        th, td {
            text-align: center;
            padding: 10px;
            border-radius: 8px;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        th {
            background-color: mediumslateblue;
            color: white;
        }
        input[type="text"] {
            width: 200px;
            padding: 10px;
            font-size: 18px;
            border: 2px solid #ccc;
            border-radius: 8px;
            transition: width 0.4s ease-in-out;
        }
        input[type="text"]:focus {
            width: 60%;
        }
        .btn {
            background-color: forestgreen;
            color: white;
            padding: 12px 20px;
            border-radius: 24px;
            cursor: pointer;
            font-weight: bold;
            box-shadow: 0px 4px 0px green;
            transition: all .2s ease-in-out;
        }
        .btn:hover {
            opacity: 1;
        }
        .message {
            background-color: lightcyan;
            padding: 15px;
            border-radius: 8px;
            width: 50%;
            margin: 20px auto;
            text-align: center;
            font-size: 20px;
            color: black;
        }
    </style>
</head>
<body>
    <h1>SEARCH FROM EXHIBITION TABLE</h1>
    <form action="" method="POST" style="text-align: center;">
        <label for="E_ID">Enter Exhibition ID:</label>
        <input type="text" name="E_ID" required>
        <br><br>
        <button type="submit" class="btn">SEARCH</button>
    </form>

<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "art_haven";

$con = new mysqli($host, $user, $password, $dbname);

if ($con->connect_error) {
    die("<div class='message'>Connection failed: " . $con->connect_error . "</div>");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $n1 = trim($_POST['E_ID']);

    if (empty($n1)) {
        echo "<div class='message'>Please enter an Exhibition ID.</div>";
    } else {
        $stmt = $con->prepare("SELECT * FROM exhibition WHERE eid = ?");
        $stmt->bind_param("s", $n1);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            echo "<div class='message'>Search Successful!</div>";
            echo "<table><tr><th>E_ID</th><th>G_ID</th><th>Start Date</th><th>End Date</th></tr>";
            while ($row = $result->fetch_assoc()) {
                echo "<tr><td>{$row['eid']}</td><td>{$row['gid']}</td><td>{$row['startdate']}</td><td>{$row['enddate']}</td></tr>";
            }
            echo "</table>";
        } else {
            echo "<div class='message'>Oops! No record found. Please enter a valid Exhibition ID.</div>";
        }
        $stmt->close();
    }
}

$con->close();
?>
</body>
</html>
