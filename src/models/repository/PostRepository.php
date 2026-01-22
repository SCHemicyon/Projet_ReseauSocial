<?php
class PostRepository extends Db
{
    public static function request($query, $params = null)
    {
        $query = self::connect()->prepare($query);
        $query->execute($params);
        self::disconnect();
        return $query;
    }

    public static function getPosts()
    {
        return self::request("select posts.id, title, content, username from posts inner join users on posts.id_user = users.id order by id desc")->fetchAll();
    }

    public static function addPost($id_user, $title, $content)
    {
        return self::request("insert into posts (id_user, title, content) values (:id_user, :title, :content)", [":id_user" => $id_user, ":title" => $title, ":content" => $content]);
    }

    public static function deletePost($id)
    {
        return self::request("DELETE FROM posts WHERE id=:id", [":id" => $id]);
    }

    public static function modifyPost($id, $title, $content)
    {
        return self::request("update posts set content=:content, title=:title where id=:id", [":id" => $id, ":title" => $title, ":content" => $content]);
    }
    
    

}
