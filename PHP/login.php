<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="login.php" method="post">
        <input type="text" name="id"><br><br>
        <input type="password" name="pass"><br><br>
        <button>Login</button>
    </form>
    <?php

    $id = $_POST['id'];
    $pass = $_POST['pass'];
    
    $file=fopen("pass.csv","r");
    $repass=fread($file,filesize('pass.csv'));
    fclose($file);

    if($repass==$pass)
    {
        echo "login successfully";
    }
    else
    {
        echo "incorect password";
    }

?>

</body>
</html>


