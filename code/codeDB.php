<?php
function getclasses() {
    global $db;
    try {
        $query = "SELECT * FROM classes";
        $stmt = $db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return false;
    }
}

function signInCheck($email, $pwd) {
    global $db;
    try {
        $query = "SELECT * FROM trainees WHERE cemail = :email";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($pwd, $user['cpwd'])) {
            return $user;
        } else {
            return false;
        }
    } catch (PDOException $e) {
        return false;
    }
}

function insert($data) {
    global $db;
    try {
        $query = "INSERT INTO trainees (cname, ccontact, cadd, cemail, cpwd) 
                  VALUES (:cname, :ccontact, :cadd, :cemail, :cpwd)";
        $stmt = $db->prepare($query);

        // Secure password hashing
        $hashedPwd = password_hash($data['cpwd'], PASSWORD_BCRYPT);

        $stmt->bindParam(':cname', $data['cname']);
        $stmt->bindParam(':ccontact', $data['ccontact']);
        $stmt->bindParam(':cadd', $data['cadd']);
        $stmt->bindParam(':cemail', $data['cemail']);
        $stmt->bindParam(':cpwd', $hashedPwd);

        return $stmt->execute();
    } catch (PDOException $e) {
        return false;
    }
}
?>
