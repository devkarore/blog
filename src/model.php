<?php

function getPosts() {
    $database = GET_DATABASE();
    $posts = $database->execute_query(
        "SELECT id, title, content, 
        DATE_FORMAT(creation_date, '%d/%m/%Y à %Hh%imin%ss') AS french_creation_date 
        FROM posts 
        ORDER BY creation_date 
        DESC LIMIT 0, 5"
    )->fetch_all(MYSQLI_ASSOC);
    return $posts;
}

function getCommentsPost(int $id_du_post){
    $database = GET_DATABASE();
    $comments = $database->execute_query("SELECT id, author, comment, DATE_FORMAT(comment_date, '%d/%m/%Y à %Hh%imin%ss') AS french_comment_date 
        FROM comments 
        WHERE post_id = ? ", array($id_du_post));
        return $comments;
}


function insertComment(array $data){
    $database = GET_DATABASE();
    $database->execute_query("INSERT INTO comments (post_id, author, comment, comment_date) VALUES (?, \"TotoTest\", ?, ?)", array(
        $data['id_post'],
        $data['comment'],
        date('Y-m-d H:i:s')
    ));

}

function insertPost(array $data){
    $database = GET_DATABASE();
    $database->execute_query("INSERT INTO posts (title, content, creation_date) VALUES (?, ?, ?)", array(
        $data['title'],
        $data['content'],
        date('Y-m-d H:i:s')
    ));

}