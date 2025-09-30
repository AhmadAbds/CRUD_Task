<?php
if (isset($_GET['box'])) {
    if ($_GET['box'] == 'update') {
        $id = intval($_GET['id']);
        require '../connect.php';
        $sql = "SELECT tasks.id, tasks.task_name, tasks.description_task, users.Name_user ,
    GROUP_CONCAT(users.Name_user SEPARATOR ', ') as assigned_users
        FROM tasks
        INNER JOIN task_user ON tasks.id = task_user.task_id
        INNER JOIN users ON task_user.user_id = users.id
         WHERE tasks.id = '$id'
        GROUP BY tasks.id";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();
        $task_name = $description_task = $users_ids ="";
$task_nameErr = $description_taskErr = $users_idsErr ="";
function Data_correcting($word){
    $word = htmlspecialchars($word);
    $word = trim($word);
    $word = stripslashes($word);
    return $word;
}
if (isset($_POST['submit'])) {
    if (empty($_POST['task_name'])) {
        $task_nameErr ="required";
    }
    else{
        $task_name= Data_correcting($_POST['task_name']);
    }
    if (empty($_POST['description_task'])) {
        $description_taskErr ="required";
    }
    else{
        $description_task= Data_correcting($_POST['description_task']);
    }
    if (empty($_POST['users_ids'])) {
        $users_idsErr ="required";
    }
    else{
        $users_ids = $_POST['users_ids'];
    }
    if (!empty($users_ids) && !empty($task_name) && !empty($description_task)) {
        require '../connect.php';
        
         $sql = "UPDATE tasks SET 
                        task_name = '$task_name', 
                        description_task = '$description_task'
                        WHERE id = '$id'";
                
                if ($conn->query($sql)) {
                    $conn->query("DELETE FROM task_user WHERE task_id = $id");
                    $values = array();
                    foreach($users_ids as $user_id) {
                        $user_id = intval($user_id);
                        $values[] = "($id, $user_id)";
                    }
                    if (!empty($values)) {
                        $insert_sql = "INSERT INTO task_user (task_id, user_id) VALUES ".implode(',', $values);
                        $conn->query($insert_sql);
                    }
                    
                    echo "successfully updated";}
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
        form { display: flex; flex-direction: column; gap: 5px; }
        input { padding: 8px; border: 1px solid #ddd; border-radius: 4px;  }
        button[name ="submit"] { padding: 10px; background-color: #4CAF50; color: white; border: none; cursor: pointer;  }
        button:hover { background-color: #45a049; }
        button[name ="back"] {padding: 8px; background-color: #29cf; color: white; border: none; cursor: pointer;border-radius: 7px;font-size : 12px}
    </style>
</head>
<body>
   <div class="father">
    <a href="./index.php"><button name="back">Back</button></a>
     <h1>Update tasks</h1>
    <form action="" method="post">
        <label for="name">Task Name:</label>
         <input type="text" name="task_name" id= "name" placeholder="task_name" value = '<?php echo $row['task_name'] ;?>' >
        <p style = "color : red ; font-size : 14px ;">
            <?php 
        echo $task_nameErr;
        ?>
        </p>
        <label for="desc">Description:</label>
         <input type="text" name = "description_task" placeholder="description_task" value = '<?php echo $row['description_task']   ;?>'>
       <p style = "color : red ; font-size : 14px ;">
        <?php echo $description_taskErr ; ?>
</p>
         <?php
        require '../connect.php';
        $sql = "SELECT id , Name_user from users";
        $result2 = $conn->query($sql);
        if ($result2->num_rows > 0) {
            $assigned_ids = isset($row['assigned_user_ids']) ? explode(',', $row['assigned_user_ids']) : array();
              while ($row2 = $result2->fetch_assoc()) {
                $checked = in_array($row2['id'], $assigned_ids) ? 'checked' : '';
        ?>
         <div class='user-checkbox'>
                <input type="checkbox" 
                       name="users_ids[]" 
                       id="user_<?php echo $row2['id']; ?>" 
                       value="<?php echo $row2['id']; ?>">
                <label for="user_<?php echo $row2['id']; ?>">
                    <?php echo $row2['Name_user']; ?>
                </label>
            </div>
      <?php }
      echo $users_idsErr;
            }
      ?>
      
        <button type="submit" name = "submit">Submit</button>
    </form>
   </div>
</body>
</html>
    


<!-- end -->
<?php 
    }elseif($_GET['box']=='delete'){
    $id = intval($_GET['id']);
    require '../connect.php';
    $sql= "DELETE FROM task_user where task_id = '$id' ";
    if ($conn->query($sql)===true) {
         $sql = "DELETE FROM tasks WHERE id = '$id'";
        echo "successfully delete";
    }
    else{
        echo"error delete";
    }
    $conn->close();
    header("REFRESH:0 , URL = index.php");
 }
}
