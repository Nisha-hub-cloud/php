<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h3>Home page.</h3><?php
    $result=$conn->query('select * from emp');
    ?>
   <table>
    <tr>
        <th>id</th>
        <th>name</th>
        <th>email</th>
        <th>deit details</th>
        <th>delete details</th>
    </tr>
    <?php
    while ($row=$result->fetch_assoc()) {
?>
<tr>
    <td><?php echo $row ['srno']; ?></td>
    <td><?php echo $row ['username'] ; ?></td>
    <td><?php  echo $row ['email']; ?> </td>
    <td><button>edit</button><a href="edit.php"> <?php  header('location:edit.php'); ?><?php  echo "" ?></a></td>
    <td><button> delete</button><a href="delete.php"><?php header('location:delete.php');  ?><?php  echo "" ?></a></td>
</tr>
 <?php}?>
   </table>

   <button type="submit"><a href="register.php"></a>Add</button><br>
   <button type="button"><a href="logout.php"></a>Logout</button>

</body>
</html>

<?php
if ($_SERVER['REQUEST_METHOD']==="POST") {
    $name=$_POST['name'];
    $email=$_POST['email'];
    $sql=$conn->prepare("insert into emp (name,email,password,cpass) values(?,?,?,?)");
    $sql->bind_param('ssss',$name,$email,$password,$cpass);
    if ($sql->execute()) {
        echo "registred sucessuully";
    }
}
?>