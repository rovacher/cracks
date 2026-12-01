<?php

/**
 * Description of Auth
 *
 * @author 
 */
class Auth {
    use tSingleton;
    const COOKIENAME = 'authbypass';
    
    protected function __construct(){
        session_start();
        if(isset($_COOKIE[self::COOKIENAME])) {
            $this->log($_COOKIE[self::COOKIENAME]);
        }
    }
    
    public function subscribe($login, $pwd) {
        global $db;
        $q = 'insert into users values(null, "'.addslashes($login).'", "'.md5($pwd).'", 0)';
        $db->query($q);
    }
    
    public function tryLog($login, $pwd): bool {
        global $db;
        $q = 'select * from users where login="'.$login.'" and pwd="'.md5($pwd).'"';
        $found = null;
        $ls = $db->query($q, PDO::FETCH_ASSOC);
        if(!empty($ls)) {
            foreach($ls as $l) { $found = $l; }
        }
        if($found) {
            $this->log($found['id']);
            return true;
        } else {
            return false;
        }
    }
    
    public function log($id) {
        $_SESSION['userid'] = $id;
    }
    
    public function logoff() {
        $_SESSION['userid'] = null;
    }
    
    public function isLogged() {
        return !empty($_SESSION['userid']);
    }
    
    public function getSid() {
        return session_id();
    }
    
    public function isAdmin() {
        global $db;
        if (empty($_SESSION['userid'])) {
            return false;
        }
        $stmt = $db->prepare('SELECT isadmin FROM users WHERE id = :id');
        $stmt->execute([':id' => $_SESSION['userid']]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return !empty($row['isadmin']);
    }

    public function generateResetToken($login) {
        global $db;
        $token = bin2hex(random_bytes(32));
        $expires = time() + 3600; // valable 1h

        $stmt = $db->prepare(
            'UPDATE users SET reset_token = :token, reset_expires = :expires WHERE login = :login'
        );
        $stmt->execute([
            ':token'   => $token,
            ':expires' => $expires,
            ':login'   => $login,
        ]);

        $stmt2 = $db->prepare('SELECT id, reset_token FROM users WHERE login = :login');
        $stmt2->execute([':login' => $login]);
        return $stmt2->fetch(PDO::FETCH_ASSOC);
    }

    public function resetPwd($id, $token, $newPwd) {
        global $db;

        $now = time();
        $stmt = $db->prepare(
            'SELECT id FROM users WHERE id = :id AND reset_token = :token AND reset_expires > :now'
        );
        $stmt->execute([
            ':id'    => $id,
            ':token' => $token,
            ':now'   => $now,
        ]);
        $found = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$found) {
            return false; 
        }

        $stmt2 = $db->prepare(
            'UPDATE users SET pwd = :pwd, reset_token = NULL, reset_expires = NULL WHERE id = :id'
        );
        $stmt2->execute([
            ':pwd' => md5($newPwd),
            ':id'  => $id,
        ]);
        return true;
    }
}
