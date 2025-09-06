<?php
    include_once '../../blog.php';

    if($connection){
        $articles = "SELECT * FROM articles";
        $sql = mysqli_query($connection, $articles);
        if($sql){
            while($row = mysqli_fetch_assoc($sql)){
                $data[] = array(
                    "title" => $row['title'],
                    "url" => $row['url'],
                    "date" => $row['created_at']
                );
            }
        }
    }
?>