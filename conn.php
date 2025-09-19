<?php

        class Database2
    {
        private static $dbName ='school'; // nom de la base de donnee
        private static $dbHost = '127.0.0.1'; 
        private static $dbUsername = 'root';
        private static $dbUserPassword = '';
        
        private static $cont  = null;
        
        public function __construct() {
            die('Init function is not allowed');
        }
        
        public static function connect()
        {
            // One connection through whole application
            if ( null == self::$cont )
            {     
            try
            {
                self::$cont =  new PDO( "mysql:host=".self::$dbHost.";"."dbname=".self::$dbName.'; charset=utf8', self::$dbUsername, self::$dbUserPassword); 
            }
            catch(PDOException $e)
            {
                die($e->getMessage()); 
            }
            }
            return self::$cont;
        }
        
        public static function disconnect()
        {
            self::$cont = null;
        }
    }

    ?>