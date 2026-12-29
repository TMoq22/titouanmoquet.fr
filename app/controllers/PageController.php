<?php

class PageController
{
    public function __construct(private PDO $pdo)
    {
    }

    public function home(): void
    {
        render('home', 'home', ['title' => 'Titouan Moquet | Étudiant & Développeur Full-Stack Junior (Bretagne)']);
    }

    public function about(): void
    {
        render('pages', 'about', ['title' => 'À Propos']);
    }

    public function legal(): void
    {
        render('pages', 'legal', ['title' => 'Mentions légales']);
    }

    public function error(): void
    {
        render('errors', '404', ['title' => 'Page introuvable']);
    }
}