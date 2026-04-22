<?php
require_once '../chirpe/config/Database.php';
require_once '../chirpe/app/models/ChirpModel.php';

class ChirpService
{

    private Database $conn;

    public function __construct(Database $conn) {
        $this->conn = $conn;
    }

    public function createChirp(ChirpModel $chirp, string $user_id, string $body ):string{
        $pdo =  $this->conn->connect();

        try{
            $pdo->beginTransaction();
            $newChirp =  $chirp->createChirp($pdo,$user_id,$body);
            $pdo->commit();
            return "New Chirp created success";



        }catch(PDOException $e){
            $pdo->rollBack();
            return throw new Exception('failed to insert a new chirp'. $e->getMessage());
        }catch(ValidationException $v){
            throw new ValidationException('Esto es una falla de validacion');
        }
    }
}
