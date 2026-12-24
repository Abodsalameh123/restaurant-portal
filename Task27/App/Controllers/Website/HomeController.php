<?php

class HomeController
{
    private $sliders;
    private $MenuCart;

    public function __construct()
    {
        $this->sliders = new Sliders();
        $this->MenuCart = new MenuCart();
    }

    public function index()
    {
        $data['Sliders'] = $this->sliders->getAllsliders();
        $data['Food'] = $this->MenuCart->getAll();
        View::load('feane/index', $data);
    }
}