
<?php

class Database {

    private $host = "localhost";
    private $db_name = "gestion_absences";
    private $username = "root";
    private $password = "";
    private $pdo;

    public function __construct() {

        $dsn = "mysql:host=$this->host;dbname=$this->db_name;charset=utf8mb4";

        $this->pdo = new PDO($dsn, $this->username, $this->password);
    }

    public function selectAll($sql, $params = []) {

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function selectOne($sql, $params = []) {

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function executeQuery($sql, $params = []) {

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute($params);
    }
    
    public function count($sql, $params = []) {
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchColumn();
}  
}

?>
