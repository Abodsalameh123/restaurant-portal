<?php
class Model
{
    protected $db;
    public function connect()
    {
        $database = new mysqliDb(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($database) {

            $this->db = $database;
            return $this->db;
        } else {
            echo "errors";
        }
    }
}