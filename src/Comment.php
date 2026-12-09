<?php 
class Comment
{
    private int $id;
    private Utilisateur $author;
    private string $content;

    public function __construct(int $id,Utilisateur $author,string $content)
    {
        $this-> id = $id;
        $this-> author = $author ;
        $this-> content = $content ;
    }
    public function getid():int
    {
        return $this-> id;
    }
    public function getAuthor(): Utilisateur
    {
        return $this ->author;
    }
    public function
    getContent(): string
    {
        return $this->content;
    }
}