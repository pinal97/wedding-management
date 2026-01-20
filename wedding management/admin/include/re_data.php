<?php

class users_Details extends DB_Object
{
    protected static $db_table = "users";
    protected static $db_table_fields = array(
      
        'full_name',
        'email',
        'password',
        'comfirm_password',
        
    );

    public $fullName;
    public $email;
    public $password;
    public $compassword;
    

    public static function count_user() {
        global $db;
        $sql = "SELECT count(id) FROM users";
        $result_count = $db->query($sql);
        $row = mysqli_fetch_array($result_count);
        return array_shift($row);
    }

}



?>
