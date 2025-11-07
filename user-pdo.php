<?php

class Userpdo {
    private $id;
    public $login;
    public $email;
    public $firstname;
    public $lastname;
    private $isConnected = false;
    private $conn;

    
    public function __construct() {
        try {
            $this->conn = new PDO("mysql:host=localhost;dbname=classes;charset=utf8", "root", "root");
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Erreur de connexion : " . $e->getMessage());
        }
    }

    
    public function register($login, $password, $email, $firstname, $lastname) {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare("INSERT INTO utilisateurs (login, password, email, firstname, lastname)
                                      VALUES (:login, :password, :email, :firstname, :lastname)");
        $stmt->execute([
            ':login' => $login,
            ':password' => $passwordHash,
            ':email' => $email,
            ':firstname' => $firstname,
            ':lastname' => $lastname
        ]);

        $this->login = $login;
        $this->email = $email;
        $this->firstname = $firstname;
        $this->lastname = $lastname;

        $this->id = $this->conn->lastInsertId();

        return [
            'id' => $this->id,
            'login' => $this->login,
            'email' => $this->email,
            'firstname' => $this->firstname,
            'lastname' => $this->lastname
        ];
    }

    
    public function connect($login, $password) {
        $stmt = $this->conn->prepare("SELECT * FROM utilisateurs WHERE login = :login");
        $stmt->execute([':login' => $login]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $this->id = $user['id'];
            $this->login = $user['login'];
            $this->email = $user['email'];
            $this->firstname = $user['firstname'];
            $this->lastname = $user['lastname'];
            $this->isConnected = true;
            return true;
        } else {
            return false;
        }
    }

    
    public function disconnect() {
        $this->id = null;
        $this->login = null;
        $this->email = null;
        $this->firstname = null;
        $this->lastname = null;
        $this->isConnected = false;
    }

    
    public function delete() {
        if ($this->isConnected && $this->id) {
            $stmt = $this->conn->prepare("DELETE FROM utilisateurs WHERE id = :id");
            $stmt->execute([':id' => $this->id]);
            $this->disconnect();
        }
    }

    
    public function update($login, $password, $email, $firstname, $lastname) {
        if (!$this->isConnected) return false;

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare("UPDATE utilisateurs 
                                      SET login=:login, password=:password, email=:email, firstname=:firstname, lastname=:lastname 
                                      WHERE id=:id");
        $stmt->execute([
            ':login' => $login,
            ':password' => $passwordHash,
            ':email' => $email,
            ':firstname' => $firstname,
            ':lastname' => $lastname,
            ':id' => $this->id
        ]);

    
        $this->login = $login;
        $this->email = $email;
        $this->firstname = $firstname;
        $this->lastname = $lastname;

        return true;
    }

    
    public function isConnected() {
        return $this->isConnected;
    }

    
    public function getAllInfos() {
        if (!$this->isConnected) return null;
        return [
            'id' => $this->id,
            'login' => $this->login,
            'email' => $this->email,
            'firstname' => $this->firstname,
            'lastname' => $this->lastname
        ];
    }

    
    public function getLogin() {
        return $this->login;
    }

    public function getEmail() {
        return $this->email;
    }

    public function getFirstname() {
        return $this->firstname;
    }

    public function getLastname() {
        return $this->lastname;
    }
}
?>
