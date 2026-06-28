<?php
$questions=array();
$dsn='mysql:host=localhost;dbname=gymdb';
$username='root';
$password='';
try
{
    $db=new PDO($dsn,$username,$password);
}
catch(PDOException $e)
{
 echo $e->getMessage();
}
