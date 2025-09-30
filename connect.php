<?php
$servername = "localhost";
$username = "root";
$password = "";
// $conn = new mysqli($servername , $username , $password);

/* $sql = "CREATE DATABASE crud_users_tasks";
if ($conn->query($sql) === true) {
   echo "successfully";
} 
else {
    echo "faild";
} */
$conn = new mysqli($servername , $username , $password ,"crud_users_tasks");
/* 
$sql = "CREATE TABLE users(
id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY ,
Name_user VARCHAR(30) NOT NULL ,
role_user VARCHAR(50) NOT NULL 
);";

if ($conn->query($sql) === true) {
   echo "successfully";
} 
else {
    echo "faild";
} 
 */

/* $sql = "CREATE TABLE tasks(
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    task_name VARCHAR(30) NOT NULL,
    description_task VARCHAR(400) NOT NULL
);";
if ($conn->query($sql) === true) {
   echo "successfully";
} 
else {
    echo "faild";
}  */
 /*  $sql = "CREATE TABLE task_user (
    task_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (task_id, user_id),
    FOREIGN KEY (task_id) REFERENCES tasks(id),
    FOREIGN KEY (user_id) REFERENCES users(id)
);";
if ($conn->query($sql) === true) {
   echo "successfully";
} 
else {
    echo "faild";
}   */



// new : 
/* $sql = "CREATE TABLE task_user (
    task_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (task_id, user_id),
    FOREIGN KEY (task_id) REFERENCES tasks(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
)";
if ($conn->query($sql) === true) {
   echo "successfully";
} 
else {
    echo "faild";
} 
 */




 
 