<?php
include "db.php";
try {
    $sql = "Select * from user";
    $req = $conn->query($sql);
    $users = $req->fetchAll();
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}

if (isset($_POST['register'])) {
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    try {
        $sql = "INSERT INTO user (firstname, lastname, phone, email, password) VALUES ('$firstname', '$lastname', '$phone', '$email', '$password')";
        $count = $conn->exec($sql);
        var_dump($count);
    } catch (PDOException $e) {
        echo "Connection failed: " . $e->getMessage(); //Show error message if connection fails
    }
    var_dump($conn);
}
// var_dump($users[1]);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Shop</title>
</head>
<style>
    body {
        display: flex;
        justify-content: space-around;
    }

    form {
        width: 300px;
    }

    form>div {
        display: flex;
        flex-direction: column;
        margin-bottom: 10px;
    }

    table,
    tr,
    th,
    td {
        border: 1px solid black;
        border-collapse: collapse;
    }

    th,
    td {
        padding: 5px;
    }
</style>

<body>
    <div>
        <h1>The Shop</h1>
        <form action="index.php" method="post">
            <div><label for="">Firstname</label>
                <input name="firstname" type="text">
            </div>
            <div><label for="">Lastname</label>
                <input name="lastname" type="text">
            </div>
            <div><label for="">Phone number</label>
                <input name="phone" type="tel">
            </div>
            <div><label for="">Email</label>
                <input name="email" type="email">
            </div>
            <div><label for="">Password</label>
                <input name="password" type="password">
            </div>
            <input name="register" type="submit" value="Register">
        </form>
    </div>
    <div id="table-box">
        <table>
            <tr>
                <th><a href="?sort=email">Email</a></th>
                <th><a href="?esorts=phone">Phone</a></th>
                <th>Name</th>
                <th>Password</th>
            </tr>
            <?php
            foreach ($users as $user) {
            ?>
                <tr>
                    <td><?= $user['email'] ?></td>
                    <td><?php echo $user['phone'] ?></td>
                    <td><?php echo $user['firstname'] . " " . $user['lastname'] ?></td>
                    <td><?php echo $user['password'] ?></td>
                </tr>
                <?php
            }
                ?>

        </table>
    </div>
</body>
<style>
    #table-box {
        padding-top: 50px;
    }
</style>

</html>