<?php
/*
Framework SQL Helper
*/
namespace Framework\Database\SQL;
class SQLHelper{
    public function fetch($con,$query,$values){
        $sqlQuery = $con->prepare($query);
        $types = str_repeat('s', count($values));
        $sqlQuery->bind_param($types,...$values);
        $sqlQuery->execute();
        $result = $sqlQuery->get_result();
        if($result){
            return $result->fetch_assoc();
        }else{
            return false;
        }
    }
}