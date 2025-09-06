<?php

namespace Pluralis\Website\Controllers;

class PageController {
    public function home() {
        require_once '../src/views/home.php';
    }

    public function services() {
        require_once '../src/views/services.php';
    }

    public function about() {
        require_once '../src/views/dental-house-tijuana.php';
    }

    public function contact() {
        require_once '../src/views/contact.php';
    }

}
