<?php

include "db.php";

$conn = connect();

$result = $conn->query($sql);

if (!$result) {
    die("Error retrieving pets: " . $conn->error);
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Display Registered Pets</title>
    <link rel="stylesheet" type="text/css" href="display-all-pets.css">
</head>

<body>

    <?php include "menu.php"; ?>

    <h1>Registered Pets:</h1>

    <table>

        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Age</th>
            <th>Type</th>
            <th>#</th>
            <th>#</th>
            <th>#</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()): ?>

            <tr>

                <td><?= $row['id'] ?></td>

                <td><?= htmlspecialchars($row['name']) ?></td>

                <td><?= htmlspecialchars($row['age']) ?></td>

                <td><?= htmlspecialchars($row['type']) ?></td>

                <td>
                    <a href="edit.php?id=<?= $row['id'] ?>">
                        Edit
                    </a>
                </td>

                <td>
                    <a href="delete.php?id=<?= $row['id'] ?>">
                        Delete
                    </a>
                </td>

            </tr>

        <?php endwhile; ?>

    </table>

    <?php if (isset($_GET["msg"]) && $_GET["msg"] == "success"): ?>

        <div class="success">
            Pet successfully deleted.
        </div>

    <?php elseif (isset($_GET["msg"]) && $_GET["msg"] == "notfound"): ?>

        <div class="success">
            Pet could not be found. It may have already been deleted.
        </div>

    <?php endif; ?>

</body>
</html>

<?php

$result->free();
$conn->close();

?>

$total_pages = mysqli->query(SELECT * FROM 'new')->fetch_row()[0];

$page = isset($_GET['page']) && is_numeric($_GET['page']) ? $_GET['page'] : 1;

$num_results_on_page = 20;

if ($stmt = $mysqli->prepare('SELECT * FROM new ORDER BY name LIMIT ?,?'))
    $calc_page = ($page - 1) * $num_results_on_page;
$stmt->bind_param('ii', $calc_page, $num_results_on_page);
$stmt->execute();

$result = $stmt->get_result();
$stmt->close();