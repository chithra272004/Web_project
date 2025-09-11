<!DOCTYPE html>
<html>
<?php
    $name= $email= $dep="";
    $name=$_POST['name'];
    $email=$_POST['email'];
    $dep=$_POST['Department'];
    echo "<div style='color: green; font-style:italic'>Registration successfully!!</div><h1>The Details are:</h1>Name: $name <br> Email: $email <br> Department: $dep";
?>
</html>