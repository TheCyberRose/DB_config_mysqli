

الطريقه الاوله للاتصال//



<?php

$servername = "localhost";   
$username   = "root";  
$password   = "";            
$dbname     = "mysqli_db";     


$conn = mysqli_connect($servername, $username, $password, $dbname);


if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

echo "Connected successfully!";
?>


الطريقه الثانيه للاتصال//


<?php

//   ملف الاتصال بقاعدة البيانات (mysqli)


$DB_CONFIG = [
    "host"    => "localhost",   
    "user"    => "root",        
    "pass"    => "",            
    "name"    => "mysqli_db",     
    "charset" => "utf8mb4"      
];


function connectDB($cfg) {

    
    $link = mysqli_connect(
        $cfg["host"],
        $cfg["user"],
        $cfg["pass"],
        $cfg["name"]
    );

    
    if (!$link) {
        error_log("DB Connection Error: " . mysqli_connect_error());
        exit("❗ System Error: Unable to connect to database.");
    }


    mysqli_set_charset($link, $cfg["charset"]);

    return $link;
}


$conn = connectDB($DB_CONFIG);


?>