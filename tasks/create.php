<?php 
$task_name = $description_task = $users_ids ="";
$task_nameErr = $description_taskErr = $users_idsErr ="";
function Data_correcting($word){
    $word = htmlspecialchars($word);
    $word = trim($word);
    $word = stripslashes($word);
    return $word;
}
 if (isset($_POST['submit'])){
    if(empty($_POST['task_name'])){
       $task_nameErr = "required";
     }
     else {
        $task_name = Data_correcting($_POST['task_name']);
     }
    if(empty($_POST['description_task'])){
       $description_taskErr = "required";
     }
     else {
        $description_task = Data_correcting($_POST['description_task']);
     }
    if(empty($_POST['users_ids'])){
       $users_idsErr = "required";
     }
     else {
         $users_ids = $_POST['users_ids'];
     }
     if (!empty($task_name) && !empty($description_task) && !empty($users_ids)) {
        require '../connect.php';
        $sql = "INSERT INTO tasks (task_name, description_task) VALUES ('$task_name', '$description_task')";
        
        if ($conn->query($sql) === TRUE) {
            $task_id = $conn->insert_id;
            
            // تحضير قيم المستخدمين للاستعلام
            $values = array();
            foreach($users_ids as $user_id) {
                $user_id = Data_correcting($user_id);
                $values[] = "($task_id, $user_id)";
            }
            
            // إدراج جميع العلاقات في استعلام واحد
            $sql_rel = "INSERT INTO task_user (task_id, user_id) VALUES " . implode(", ", $values);
            
            if ($conn->query($sql_rel) === TRUE) {
                echo "تم إنشاء المهمة بنجاح";
            } else {
                echo "خطأ في إضافة المستخدمين: " . $conn->error;
            }
        } else {
            echo "خطأ في إنشاء المهمة: " . $conn->error;
        }
        $conn->close();
        header("REFRESH:0 , URL = index.php");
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
     <h1>Add tasks</h1>
    <form action="" method="post">
        <label for="name">Task Name:</label>
         <input type="text" id = "name" name="task_name" placeholder="task_name">
        <p style = "color : red ; font-size : 14px ;">
            <?php 
        echo $task_nameErr;
        ?>
        </p>
        <label for="desc">Description:</label>
        <input type="text" id= "desc" name = "description_task" placeholder="description_task">
        <p style = "color : red ; font-size : 14px ;">
        <?php echo $description_taskErr ; ?>
</p>
         <?php
        require '../connect.php';
        $sql = "SELECT id , Name_user from users";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            
        ?>
          <div class='user-checkbox'>
                <input type="checkbox" 
                       name="users_ids[]" 
                       id="user_<?php echo $row['id']; ?>" 
                       value="<?php echo $row['id']; ?>">
                <label for="user_<?php echo $row['id']; ?>">
                    <?php echo $row['Name_user']; ?>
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
    
