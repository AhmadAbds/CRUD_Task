<?php
if (isset($_GET['box'])) {
    if ($_GET['box'] == 'update') {
        $id = intval($_GET['id']);
        require '../connect.php';
        $sql = "SELECT * FROM users WHERE id = '$id' ";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();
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
        $sql = "UPDATE users SET Name_user = '$Name_user' , role_user = '$role_user' where id = '$id' ";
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
 <!DOCTYPE html>
  <html lang="en">
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>update users</title>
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
     <h1>update users</h1>
    <form action="" method="post">
        <label for="name">Name:</label>
        <input type="text" name="Name_user" id= "name" value = "<?php echo $row['Name_user'] ; ?>" />
         <p class="error"><?php echo($ErrorName_user);  ?></p>
        <label for="role">Role:</label>
          <input type="text" id="role" name="role_user" value = "<?php echo $row['role_user'] ; ?>">
        <p class="error"><?php echo($Errorrole_user);  ?></p>
        <button type="submit" name = "submit">Submit</button>
    </form>
   </div>
</body>
</html>
    
<?php
 }elseif($_GET['box']=='delete'){
    $id = intval($_GET['id']);
    require '../connect.php';
    $sql= "DELETE FROM task_user WHERE user_id = '$id' ";
    if ($conn->query($sql)===true) {
        $sql_delete_user = "DELETE FROM users WHERE id = '$id'";
       if ($conn->query($sql_delete_user) === true) {
            echo "successfully delete";
        } else {
            echo "error deleting user";
        }
    }
    else{
        echo"error delete";
    }
    $conn->close();
    header("REFRESH:0 , URL = index.php");
 }
}


// وجدت مقالا يستخدم هذه الطريقة (توصيات للأمان) هل تنصحني باستخدامها؟؟؟
/* } elseif($_GET['box']=='delete'){
    $id = intval($_GET['id']);
    require '../connect.php';
    
    // بدء المعاملة
    $conn->begin_transaction();
    
    try {
        // حذف العلاقات أولاً
        $conn->query("DELETE FROM task_user WHERE user_id = '$id'");
        // ثم حذف المستخدم
        $conn->query("DELETE FROM users WHERE id = '$id'");
        
        // تأكيد المعاملة
        $conn->commit();
        echo "successfully delete";
    } catch (Exception $e) {
        // التراجع في حالة خطأ
        $conn->rollback();
        echo "error deleting: " . $e->getMessage();
    }
    
    $conn->close();
    header("REFRESH:0 , URL = index.php");
} */