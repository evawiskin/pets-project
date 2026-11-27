<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add a Pet:</title>
</head>
<body>
    <?php
    $servername = "localhost";
    $username = "root";
    $password = "";

    //Create connection
    $conn = new mysqli($servername, $username, $password, "pets");

    //Check connection
    if ($conn->connect_error) {
        die("An <strong>error</strong> has occurred in adding 
        your pet to the database!" . $conn->connect_error);
    }
    echo "Your pet has been <strong>successfully</strong> added to the database!!";

    //new is the table name - not the database name
    $query = "INSERT INTO new (name, age, type) VALUES (?,?,?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sss", $_POST['name'], $_POST['age'], $_POST['type']);

    //string is the format that the data is submitted as to the database
    $stmt->execute();

    ?>
</body>
</html>