<?php

class contact_Details extends DB_Object
{
    protected static $db_table = "contact";
    protected static $db_table_fields = array(
      
        'name',
        'phone',
        'email',
        'message',
        
    );
  
    public $name;
    public $phone;
    public $email;
    public $message;
    

    public static function count_user() {
        global $db;
        $sql = "SELECT count(id) FROM contact";
        $result_count = $db->query($sql);
        $row = mysqli_fetch_array($result_count);
        return array_shift($row);
    }

}



?>
