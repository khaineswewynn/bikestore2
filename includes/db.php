<?php
class Connection{
static $host="localhost";
static $dbname="bike_store2";
static $username="root";
static $password="root";
static $connection=null;
public static function connect()
{
try{
    if(self::$connection==null)
    {
        self::$connection=new PDO("mysql:host=".self::$host.";port=3308;dbname=".self::$dbname,self::$username,self::$password);
        
    }
    return self::$connection;
    
}
catch(PDOException $e)
{
echo $e->getMessage();
}
}

public static function disconnect()
{
    self::$connection=null;
}
}
?>