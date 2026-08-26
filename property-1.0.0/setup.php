<?php
$conn = mysqli_connect("localhost","root",);
if(!$conn)
    {
    die("mysql connection failed". mysqli_connect_error());
}

$sql = "Create database if not exists user_system";

if(!mysqli_query($conn, $sql))
    {
        die("database  creation failed".mysqli_error($conn));
    }

mysqli_select_db($conn,"user_system");

$sql = "CREATE TABLE IF NOT EXISTS USER(user_id int auto_increment primary key,name varchar(100) NOT NULL,mobile varchar(15)  NOT NULL,password varchar(255) not null)";
if (!mysqli_query($conn,$sql))
    {
        die ("table creation failed:".mysqli_error($conn));

    }
    echo "Database and users table created successfully!";
?>