<?php

class Bookings extends Model
{
    private $table = "bookings";
    private $connection;

    public function __construct()
    {
        $this->connection = $this->connect();
    }

    // Get all bookings
    public function getAll()
    {
        return $this->connection->get($this->table);
    }

    // Get booking by ID
    public function getById($id)
    {
        return $this->connection->where('id', $id)->getOne($this->table);
    }

    // Get bookings by user ID
    public function getByUserId($userId)
    {
        return $this->connection
            ->where('user_id', $userId)
            ->get($this->table);
    }

    // Insert new booking
    public function insert($data)
    {
        return $this->connection->insert($this->table, $data);
    }

    // Update booking
    public function update($id, $data)
    {
        return $this->connection
            ->where('id', $id)
            ->update($this->table, $data);
    }

    // Delete booking
    public function delete($id)
    {
        return $this->connection
            ->where('id', $id)
            ->delete($this->table);
    }
}
