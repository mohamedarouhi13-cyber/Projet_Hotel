<?php
$host = 'localhost';
$bdname = '';
$username = 'root';
$password = '1234567';

try{
    $pdo = new PDO("mysql:host=$host;bdname=$bdname;charset=utf8", $uszername, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}catch(PDOexception $e){
    die("erreur !!!! :". $e->getMessage());

}

?>

<?php
$host = 'localhost';
$bdname = '';
$username = 'root';
$password = '1234567';


try{
    $pdo = new PDO::("mysql : host=$host;bdname=$bdname; charset=utf8", $username, $password);
    $pdo -> setAttribute()
}
?>