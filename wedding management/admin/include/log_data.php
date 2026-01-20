<?php

class login_Details extends DB_Object
{
    protected static $db_table = "ulogin";
    protected static $db_table_fields = array(
      
        'name',
        'email',
        'password'
        
    );

    public $name;
    public $email;
    public $password;
    

    public static function count_user() {
        global $db;
        $sql = "SELECT count(id) FROM ulogin";
        $result_count = $db->query($sql);
        $row = mysqli_fetch_array($result_count);
        return array_shift($row);
    }

    
    public static function get_user_by_email($email) {
        $db = new mysqli('localhost', 'root', '', 'dbwedding');
        
        $email = $db->real_escape_string($email);
        $query = "SELECT * FROM users WHERE email = '$email' LIMIT 1";
        $result = $db->query($query);

        if ($result && $result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return false;
    }

}



?>
