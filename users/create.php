<?php
$Name_user = "";
$ErrorName_user = "";
$role_user = "";
$Errorrole_user = "";
function Data_correcting($word){
    $word = htmlspecialchars($word);
    $word = trim($word);
    $word = stripslashes($word);
    return $word;
}
if (isset($_POST['submit'])) {
    if (empty($_POST['Name_user'])) {
        $ErrorName_user ="required";
    }
    else{
        $Name_user = Data_correcting($_POST['Name_user']);
    }
    if (empty($_POST['role_user'])) {
        $Errorrole_user ="required";
    }
    else{
        $role_user = Data_correcting($_POST['role_user']);
    }
    if (!empty($_POST['Name_user']) && !empty($_POST['role_user'])) {
        require '../connect.php';
        $sql = "INSERT INTO users VALUES(null , '$Name_user' , '$role_user')";
        if ($conn->query($sql)===true) {
            echo ("sucssfulky");
        }
        else{
            echo("faild");
        }
        $conn->close();
        header("REFRESH:0 , URL=index.php");
    }
}


?>

<!-- new -->
  <!DOCTYPE html>
  <html lang="en">
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Information Form</title>
    <style>
        .father { font-family: Arial, sans-serif;max-width : 500px; margin: 0 auto; padding: 20px; }
        form { display: flex; flex-direction: column; gap: 10px; }
        input { padding: 8px; border: 1px solid #ddd; border-radius: 4px;  }
        button[name ="submit"] { padding: 10px; background-color: #4CAF50; color: white; border: none; cursor: pointer;  }
        button:hover { background-color: #45a049; }
        button[name ="back"] {padding: 8px; background-color: #29cf; color: white; border: none; cursor: pointer;border-radius: 7px;font-size : 12px}
    </style>
</head>
<body>
   <div class="father">
    <a href="./index.php"><button name="back">Back</button></a>
     <h1>Add users</h1>
    <form action="" method="post">
        <label for="name">Name:</label>
        <input type="text" name="Name_user" id = "name" placeholder = "Enter name">
         <p class="error"><?php echo($ErrorName_user);  ?></p>
        <label for="role">Role:</label>
         <input id="role" type="text" name="role_user" placeholder = "Enter role">
        <p class="error"><?php echo($Errorrole_user);  ?></p>
        <button type="submit" name = "submit">Submit</button>
    </form>
   </div>
</body>
</html>
    
