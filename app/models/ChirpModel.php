<?php

require_once '../chirpe/config/Database.php';
class ChirpModel{


    public function createChirp(PDO $pdo, string $userid, string $body){
        if(trim($body) === ''){
            throw new Exception('The chirp not allowed blank spaces');
        }

        $query=("INSERT INTO chirps (user_id,body) VALUES (:user_id,:body)");

        $stmt= $pdo->prepare($query);

        try{
            $stmt->execute([
                'user_id'=>$userid,
                'body'=>$body
            ]);

        }catch(PDOException $e){
            return throw new Exception('Failed to insert a new chirp, please try again');
        }
    }
}