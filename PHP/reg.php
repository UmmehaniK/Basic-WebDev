<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="reg.php" method="post">
        <input type="text" name="fn"><br><br>
        <input type="text" name="sn"><br><br>
        <input type="text" name="id"><br><br>
        <input type="password" name="pass"><br><br>
        <button>Submit</button>
    </form>

    <?php

    $fn=$_POST['fn'];
    $sn=$_POST['sn'];
    $id=$_POST['id'];
    $pass=$_POST['pass'];

    $file=fopen("pass.csv","w");
    fwrite($file,$id);
    fwrite($file,"\n");
    fwrite($file,$pass);
    fclose($file);
    
    ?>


</body>
</html>