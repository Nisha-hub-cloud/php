<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="POST">
        Id:
        <input type="text" name="id"><br>
        Name:
        <input type="text" name="name"><br>
        Email:
        <input type="text" name="email"><br>
        password:
        <input type="text" name="password"><br>
        cpass:
        <input type="text" name="cpass">
        <button type="sumbit">submit</button>
    </form>
</body>
</html>

<?php
include 'db.php';
if ($_SERVER['REQUEST_METHOD']==="POST") {
    $name=$_POST['name'];
    $email=$_POST['email'];
    $password=passwors_hash($_POST['password'],password_default);
    $cpass=$_POST['cpass'];
    $sql=$conn->prepare(insert into emp ($name,$email,$password,$cpass) values(?,?,?,?));
    $sql->bind_param('ssss',$name,$email,$password,$cpass);
    if ($sql->execute()) {
        echo "registred sucessuully";
        header('location:login.php');
    }
}

?>