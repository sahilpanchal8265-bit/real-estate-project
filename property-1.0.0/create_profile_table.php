<?php
 $conn = mysqli_connect("localhost","root","");

 if(!$conn)
    {
        die ("connection failed:".mysqli_connect_error());

    }
mysqli_select_db($conn,"user_system");

$sql = "CREATE TABLE IF NOT EXISTS user_profiles (profile_id INT AUTO_INCREMENT PRIMARY KEY,user_id INT NOT NULL,image VARCHAR(255) DEFAULT NULL,bio TEXT DEFAULT NULL,FOREIGN KEY (user_id)REFERENCES users(user_id)ON DELETE CASCADE ON UPDATE CASCADE)";

if(mysqli_query($conn,$sql))
    {
        echo "user profile table created successfully!";
    }
    else{
         echo "Error creating table:" .mysqli_error($conn);
    }
      mysqli_close($conn);   
?>