<?php
require_once __DIR__ . '/../Models/Proverbs.php';
require_once __DIR__ . '/../Core/Response.php';

class ProverbsController
{
    private Proverb $quote;

    public function __construct()
    {
        $this->quote = new Proverb();
    }

    public function index()
    {
        $data = $this->quote->allProverbs();
        Response::json($data,200);
    }
}