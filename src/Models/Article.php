<?php

namespace Pluralis\Website\Models;

use Pluralis\Website\Helpers\Database;
use PDO;

class Article
{
    private $id;
    private $title;
    private $content;
    private $excerpt;
    private $created_at;

    // Getters
    public function getId() {
        return $this->id;
    }

    public function getTitle() {
        return $this->title;
    }

    public function getContent() {
        return $this->content;
    }

    public function getExcerpt() {
        return $this->excerpt;
    }

    public function getCreatedAt() {
        return $this->created_at;
    }

    // Setters
    public function setId($id) {
        $this->id = $id;
    }

    public function setTitle($title) {
        $this->title = $title;
    }

    public function setContent($content) {
        $this->content = $content;
    }

    public function setExcerpt($excerpt) {
        $this->excerpt = $excerpt;
    }

    public function setCreatedAt($created_at) {
        $this->created_at = $created_at;
    }

    // Método que retorna todos los artículos
    public static function all()
    {
        $db = Database::getInstance();
        $stmt = $db->query("SELECT * FROM articles ORDER BY created_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
