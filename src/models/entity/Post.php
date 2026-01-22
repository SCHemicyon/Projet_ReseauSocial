<?php
    class Post extends PostRepository{
        private $id;
        private $id_user;
        private $title;
        private $content;

        public function __construct($id, $id_user, $title, $content){
            $this->setId($id);
            $this->setId_user($id_user);
            $this->setTitle($title);
            $this->setContent($content);
        }

        public function getId(){
            return $this->id;
        }

        public function setId($id){
            $this->id = $id;
        }

        public function getId_user(){
            return $this->id_user;
        }

        public function setId_user($id_user){
            $this->id_user = $id_user;
        }

        public function getTitle(){
            return $this->title;
        }

        public function setTitle($title){
            $this->title = $title;
        }

        public function getContent(){
            return $this->content;
        }

        public function setContent($content){
            $this->content = $content;
        }

    }
?>