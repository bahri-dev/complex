<?php

    namespace Library;

    if ( ! defined('CORRECT_PATH')) exit();

/**********************************************************************************************
 *
 *      Database Handler
 *
 *      Database connection
 *
**********************************************************************************************/


use \PDO;
use \Config;
use Library\Log as Log;


/*
 *      Database Class
 */
class Database {

    private $pdo,                           // PDO instance
            $hostname,                      // host name
            $port,                          // port
            $username,                      // username
            $password,                      // password
            $database,                      // database
            $options;                       // options array

    private static $instance;               // THE only instance of the class
 
    
    public function __construct()
    {
        // init variables
        $this->pdo = null;
        $this->port = null;
        $this->options = [
            PDO::ATTR_CASE => PDO::CASE_NATURAL,
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_ORACLE_NULLS => PDO::NULL_NATURAL,
            PDO::ATTR_STRINGIFY_FETCHES => false,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        // connect
        $this->connect();
    }

    /**
     *      get instance
     *      @return     Database
     *      @example    Database::getInstance()
     */
    public static function getInstance()
    {
        if ( !isset(self::$instance))
        {
            self::$instance = new self;
        }
       
        return self::$instance;
    }

    /**
     *      connect to mysql
     */
    private function connect()
    {
        // get parameters from config
        $this->hostname = Config::getConfig('SQL_HOST');
        $this->username = Config::getConfig('SQL_USER');
        $this->password = Config::getConfig('SQL_PASSWORD');
        $this->database = Config::getConfig('SQL_DB');

        // check port
        if(is_null($this->port)) $dsn = "mysql:host=".$this->hostname.";dbname=".$this->database.";charset=".CHARSET;
        else $dsn = "mysql:host=".$this->hostname.";dbname=".$this->database.";port=".$this->port.";charset=".CHARSET;

        // check options
        if(is_null($this->options)) $this->pdo = new PDO($dsn, $this->username, $this->password);
        else $this->pdo = new PDO($dsn, $this->username, $this->password, $this->options);
        Log::addLog("mysql connected.");
    }

    /**
     *      disconnect
     */
    public function disconnect()
    {
        $this->pdo = null;
        Log::addLog("mysql disconnected.");
    }

    /**
     *      query
     *      @param  string  $qry
     *      @return bool
     */
    public function query($qry)
    {
        $stmt = $this->pdo->prepare($qry);
        Log::addLog($qry);
        return $stmt->execute();
    }

    /**
     *      query using array params
     *      @param  string  $qry
     *      @param  array   $qryArray
     *      @return bool
     *      @example queryArray("SELECT * FROM `table` WHERE `field1` LIKE ? AND `field2` > ?", [$value1, $value2])
     */
    public function queryArray($qry, $qryArray)
    {
        $stmt = $this->pdo->prepare($qry);
        $result = $stmt->execute($qryArray);
        Log::addLog($qry);
        Log::addLog($qryArray);
        return $result;
    }

    /**
     *      get where query
     *      @param  string  $table
     *      @param  string  $where
     *      @param  array   $join
     *      @param  array   $keys
     *      @return string
     */
    private function getWhereQuery($table, $where=null, $join=null, $keys=null)
    {
        if (is_null($keys)) $keys = "*";
        $qry = "SELECT " . $keys . " FROM `" . $table . "` ";
        
        if (!is_null($join) && !empty($join)) {
            $qry = "SELECT " . $keys . " FROM `" . $table . "` AS t LEFT JOIN " . implode(" LEFT JOIN ", $join);
        }

        if (!is_null($where)) $qry .= " WHERE " . $where;
        
        return $qry;
    }

    /**
     *      select rows
     *      @param  string  $table
     *      @param  string  $where
     *      @param  array   $join
     *      @param  array   $keys
     *      @return array
     */
    public function select($table, $where=null, $join=null, $keys=null)
    {
        $qry = $this->getWhereQuery($table, $where, $join, $keys);

        $stmt = $this->pdo->query($qry);
        Log::addLog($qry);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     *      select rows using array params
     *      @param  string  $table
     *      @param  string  $where
     *      @param  array   $whereArray
     *      @param  array   $join
     *      @param  array   $keys
     *      @return array
     *      @example selectArray("table", "`field1` > ? OR `field2` <= ?", [$value1, $value2], )
     */
    public function selectArray($table, $where=null, $whereArray=[], $join=null, $keys=null)
    {
        $qry = $this->getWhereQuery($table, $where, $join, $keys);

        $stmt = $this->pdo->prepare($qry);
        $stmt->execute($whereArray);
        Log::addLog($qry);
        Log::addLog($whereArray);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     *      insert a row
     *      @param  string  $table
     *      @param  string  $set
     *      @return int
     */
    public function insert($table, $set)
    {
        $qry = "INSERT INTO `" . $table . "` SET " . $set;
        $this->pdo->exec($qry);
        Log::addLog($qry);
        return $this->pdo->lastInsertId();
    }

    /**
     *      insert a row using array params
     *      @param  string  $table
     *      @param  array   $setArray
     *      @return int
     *      @example insertArray("table", [$field1 => $value2, $field2 => $value2])
     */
    public function insertArray($table, $setArray)
    {
        $qry = "INSERT INTO `" . $table . "` (" . implode(", ", array_keys($setArray)) 
            . ") VALUES (" . implode(", ", array_fill(0, count($setArray), "?")) . ")";
        $stmt = $this->pdo->prepare($qry);
        $stmt->execute(array_values($setArray));
        Log::addLog($qry);
        Log::addLog($setArray);
        return $this->pdo->lastInsertId();
    }

    /**
     *      update rows
     *      @param  string  $table
     *      @param  string  $set
     *      @param  string  $where
     *      @return int
     */
    public function update($table, $set, $where=null)
    {
        $qry = "UPDATE `" . $table . "` SET " . $set . " ";
        if (!is_null($where)) $qry .= " WHERE " . $where;
        Log::addLog($qry);
        return $this->pdo->exec($qry);
    }

    /**
     *      update rows using array params
     *      @param  string  $table
     *      @param  array   $setArray
     *      @param  string  $where
     *      @param  array   $whereArray
     *      @return int
     *      @example updateArray("table", [$field1 => $value2, $field2 => $value2], "`field3` > ?", [$value3])
     */
    public function updateArray($table, $setArray, $where=null, $whereArray=[])
    {
        $qry = "UPDATE `" . $table . "` SET " 
            . implode(", ", array_map(function($s){ return $s . " = ?"; }, array_keys($setArray))) . " ";
        if (!is_null($where)) $qry .= " WHERE " . $where;
        $params = array_merge(array_values($setArray), array_values($whereArray));
        $stmt = $this->pdo->prepare($qry);
        Log::addLog($qry);
        Log::addLog($params);
        return $stmt->execute($params);
    }

    /**
     *      delete rows
     *      @param  string  $table
     *      @param  string  $where
     *      @return int
     */
    public function delete($table, $where=null)
    {
        $qry = "DELETE FROM `" . $table . "` ";
        if (!is_null($where)) $qry .= " WHERE " . $where;
        Log::addLog($qry);
        return $this->pdo->exec($qry);
    }

    /**
     *      delete rows using array params
     *      @param  string  $table
     *      @param  array  $whereArray
     *      @return int
     *      @example deleteArray("table", "`field1` != ? AND `field2` = ?", [$value1, $value2])
     */
    public function deleteArray($table, $where=null, $whereArray=null)
    {
        $qry = "DELETE FROM `" . $table . "` ";
        if (!is_null($where)) $qry .= " WHERE " . $where;
        $stmt = $this->pdo->prepare($qry);
        Log::addLog($qry);
        Log::addLog($whereArray);
        return $stmt->execute($whereArray);
    }

    /**
     *      create a table
     *      @param  string  $table
     *      @param  string  $set
     *      @return int
     */
    public function create($table, $set)
    {
        $sql = "CREATE TABLE `" . $table . "`( " . $set . " )";
        Log::addLog($qry);
        return $this->pdo->exec($qry);
    }
    
}