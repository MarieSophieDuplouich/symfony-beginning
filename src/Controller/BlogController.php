<?php // src/Controller/BlogController.php
namespace App\Controller;

// ...
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class BlogController extends AbstractController
{
    #[Route('/', name: 'blog_index')]
    public function index(): Response
    {
        
        return $this->render('blog/index.html.twig', [
            'posts' => [
                ['title' => 'My first post', 'slug' => 'my-first-post'],
                ['title' => 'Another post', 'slug' => 'another-post'],
            ],
        ]);
    }

    #[Route('/article/{slug}', name: 'blog_post')]
    public function show(string $slug): Response
    {
            // ...
            return $this->render('blog/show.html.twig', [
                'slug' => $slug,
            ]);
    }
}
