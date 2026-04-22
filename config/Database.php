<?php
class Database{
    private string $host = 'localhost';
    private string $db = 'chirpe';
    private string $user;
    private string $pass;

    public function __construct(string $user, string $pass){
        $this->user = $user;
        $this->pass  = $pass;
    }   

    public function connect(){
        $dsn = "mysql:host={$this->host};dbname={$this->db};charset=utf8mb4";
        $option=[
            \PDO::ATTR_ERRMODE=>\PDO::ERRMODE_EXCEPTION,
        ];

        try{
            return new \PDO($dsn,$this->user,$this->pass,$option);

        }catch(\PDOException $e){
            throw new \Exception("No se pudo conectar a la db". $e->getMessage());
        }


    }
   
}