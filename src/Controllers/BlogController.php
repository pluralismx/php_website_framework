<?php

namespace Pluralis\Website\Controllers;
use Pluralis\Website\Models\Article;
class BlogController {

    private $articles = []

    public function __construct($articles) {
        $this->articles = $articles;
    }

    public function index() {
        $articles = Article::all();
    }


}