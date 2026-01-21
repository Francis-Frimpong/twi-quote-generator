<?php
require_once __DIR__ . '/../config/Database.php';

class Proverb{
    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function allProverbs()
    {
        $stmt = $this->db->prepare('SELECT proverb_twi FROM proverbs');
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}