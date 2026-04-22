<?php
 
$dbname = 'oficina' ;    
$host = 'localhost' ;    
$dbuser =  'root';    
$dbpass = '';    
 
try{
    $db = new PDO("mysql:dbname=" .$dbname.";host=".$host.";port=3306", $dbuser, $dbpass);
} catch(PDOException $e){
    echo "Erro na Conexão" . $e->getMessage();
    exit();
}
 
 
define('BASE URL', 'http://localhost/exercicio_dupla/')
 
?>