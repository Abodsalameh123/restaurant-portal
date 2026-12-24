<?php



class AboutController
{
    public function __construct()
    {

    }

    public function index()
    {
        View::load('feane/about');
    }
}