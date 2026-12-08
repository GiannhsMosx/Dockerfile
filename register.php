<?php
$databaseUrl = getenv('DATABSE_URL');

if(!$databaseUrl){
    die("den brethike DATABASE_URL")
}

$db-parse_url($databaseUrl);
$dsn="pgsql:host"=".$db['host'].";port=" . ($$db['port'] ?? 5432"; dbname=".ltrim($db['path'], '/').";";


try{
$pdo = new PDO($dsn, db['user'],db['pass'[, [PDO:ATTR_ERROMODE] => PDO:ERROMODE_EXCEMPTION]);

$pdo -> exec("CREATE TABLE IF NOT EXISTS
                users1{
                id SERIAL PRIMARY KEY,
                username1 VARCHAR(100) NOT NULL,
                email1 VARCHAR(100) NOT NULL,
                password1 VARCHAR(100) NOT NULL,
                created_at TIMESTAMP DEFAULTS
                CURRENT_TIMESTAMP
                }  ")

catch(PDOException $e){
die("sfalma sindesis" .$e->getMessage());
}

if($_SERVER['REQUEST_METHOD']==='POST'){

$username1= trim($_POST['username1']??);
$email1= trim($_POST['email1']??);
$password= trim($_POST['password1']??);
}

if(empty($username1) || empty($email1) || empty($password1){
die("parakalo simplirose ola ta pedia")
}

try {
$stmt = $pdo -> prepare("INSERT INTO users1 (username1,email1,password1) VALUES (:username1,:email1,:password1)");

$stmt -> execute([
    'username1' => $username1,
    'email1' => $email1,
    'password1 => $password1
    ]);
}

header("Location: index.html?signup=success");
exit();

catch(PDOException $e){
if($e->getCode === '23505')

echo = "iparxei idi" <a href="index.html"</a>;
}
else "sfalma:" .$e->getMessage());

}
?>
