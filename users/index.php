<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/style.css">
    <title>page users</title>
</head>
<body> 
      <div class="table">
        <div class="table_header">
            <p>page users</p>
            <div><input type="text" placeholder="Search...">
            <a href="./create.php"><button class="add_new">+ Add new</button></a>
            </div>
        </div>
        <?php
    require "../connect.php";
    $sql = "SELECT * FROM users";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) { ?>
        <div class="table_section">
            <table>
                <thead>
                <tr>
                    <th>Name</th>
                    <th>Role</th>
                    <th>Action</th> 
                </tr>
            </thead>
             <?php
        while($row = $result->fetch_assoc()){
     ?>
            <tbody>
                <tr>
                    <td> <?php echo $row["Name_user"]; ?></td>
                    <td> <?php echo $row["role_user"]; ?></td>
                    <td>
                        <a href="./ud.php?box=update&id=<?php echo $row['id']; ?>"><button>Edit</button></a>
                        <a href="./ud.php?box=delete&id=<?php echo $row['id']; ?>"><button style="background : red;" >Delete</button></a>
                    </td>
                </tr>
            </tbody>
              <?php }} else{echo "No Results" ;} ?>
        </table>
        </div>
    </div>
   
</body>
</html>