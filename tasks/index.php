<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Tasks</title>
    <style>
        *{
            margin: 0;
            padding : 0;
            box-sizing : border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fa;
            padding: 10px;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        
        .header h1 {
            color: #2c3e50;
            font-size : 26px ;
        }
        
      
        
        .add_new {
            background-color: #3498db;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }
        
        .add_new:hover {
            background-color: #2980b9;
        }
        
        .tasks-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }
        
        .task-card {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 20px;
            transition: transform 0.3s ease;
            
        }
        
        .task-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }
        
        .task-name {
            font-size: 1.2rem;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 10px;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }
        
    .task-description {     
    color: #7f8c8d;
    margin-bottom: 15px;
    line-height: 1.5;
    word-wrap: break-word;
    overflow-wrap: break-word; 
    white-space: normal;
        }
        
        .assigned-users {
            background-color: #f8f9fa;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 15px;
        }
        
        .users-label {
            font-size: 0.8rem;
            color: #7f8c8d;
            display: block;
            margin-bottom: 5px;
        }
        
        .users-list {
            font-weight: 500;
            color: #3498db;
        }
        
        .actions {
            display: flex;
            gap: 10px;
        }
        
        .actions button {
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 500;
        }
        
        .edit-btn {
            background-color: #2ecc71;
            color: white;
        }
        
        .edit-btn:hover {
            background-color: #27ae60;
        }
        
        .delete-btn {
            background-color: #e74c3c;
            color: white;
        }
        
        .delete-btn:hover {
            background-color: #c0392b;
        }
        
        .no-results {
            text-align: center;
            color: #7f8c8d;
            padding: 40px;
            font-size: 1.2rem;
        }
    </style>
</head>
<body> 
    <div class="header">
        <h1>Page Tasks</h1>
        <a href="./create.php"><button class="add_new">+ Add new</button></a>
    </div>
    <?php
    require "../connect.php";
    $sql = "SELECT tasks.id, tasks.task_name, tasks.description_task, users.Name_user ,
    GROUP_CONCAT(users.Name_user SEPARATOR ', ') as assigned_users
        FROM tasks
        INNER JOIN task_user ON tasks.id = task_user.task_id
        INNER JOIN users ON task_user.user_id = users.id
        GROUP BY tasks.id";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) { ?>
        <div class="tasks-container">
            <?php while($row = $result->fetch_assoc()) { ?>
                <div class="task-card">
                    <div class="task-name"><?php echo htmlspecialchars($row["task_name"]); ?></div>
                    <div class="task-description"><?php echo htmlspecialchars($row["description_task"]); ?></div>
                    
                    <div class="assigned-users">
                        <span class="users-label">Assigned to:</span>
                        <span class="users-list">
                            <?php 
                                echo htmlspecialchars($row['assigned_users']) ?>
                        </span>
                    </div>
                    
                    <div class="actions">
                        <a href="./ud.php?box=update&id=<?php echo $row['id']; ?>">
                            <button class="edit-btn">Edit</button>
                        </a>
                        <a href="./ud.php?box=delete&id=<?php echo $row['id']; ?>">
                            <button class="delete-btn">Delete</button>
                        </a>
                    </div>
                </div>
            <?php } ?>
        </div>
    <?php } else { ?>
        <div class="no-results">No Tasks Found</div>
    <?php } 
    $conn->close();
    ?>
</body>
</html>




