<?php 
    include 'database.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <h2>Welcome to Facebook</h2>
        username: <br>
        <input type="text" name="username"><br>
        password: <br>
        <input type="password" name="password"><br><br>
        <input type="submit" name="submit" value="Register">
    </form>
</body>
</html>

<?php
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = filter_input(INPUT_POST, "username", FILTER_SANITIZE_SPECIAL_CHARS);
    $password = filter_input(INPUT_POST, "password", FILTER_UNSAFE_RAW);

    if(empty($username)){
        echo "Please enter a username";
    } elseif(empty($password)){
        echo "Please enter a password";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        
        // Use prepared statements to prevent SQL injection
        $sql = "INSERT INTO users (user, password) VALUES (?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        
        if($stmt){
            mysqli_stmt_bind_param($stmt, "ss", $username, $hash);
            
            try{
                mysqli_stmt_execute($stmt);
                echo "User registered successfully";
            } catch(mysqli_sql_exception $e){
                echo "That username is taken";
            }
            
            mysqli_stmt_close($stmt);
        }
    }
    
    mysqli_close($conn);
}
?>