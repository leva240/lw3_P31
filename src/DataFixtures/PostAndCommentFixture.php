<?php

namespace App\DataFixtures;

use App\Entity\Post;
use App\Entity\Comment;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class PostAndCommentFixture extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // --- Пост 1: Комментарий > 100 лайков (НЕ одобрен) ---
        $post1 = new Post();
        $post1->setTitle('Пост с популярным комментарием');
        
        $comment1 = new Comment();
        $comment1->setIsApproved(false);
        $comment1->setLikes(150);
        $post1->addComment($comment1);
        
        $manager->persist($post1);

        // --- Пост 2: Комментарий > 100 лайков (одобрен) ---
        $post2 = new Post();
        $post2->setTitle('Пост с одобренным популярным комментарием');
        
        $comment2 = new Comment();
        $comment2->setIsApproved(true);
        $comment2->setLikes(200);
        $post2->addComment($comment2);
        
        $manager->persist($post2);

        // --- Пост 3: Комментарий < 100 лайков ---
        $post3 = new Post();
        $post3->setTitle('Пост без популярных комментариев');
        
        $comment3 = new Comment();
        $comment3->setIsApproved(true);
        $comment3->setLikes(50);
        $post3->addComment($comment3);

        $manager->persist($post3);

        $comment4 = new Comment();
        $comment4->setIsApproved(false);
        $comment4->setLikes(70);
        $post3->addComment($comment4);
        
        $manager->persist($post3);

        // Сохраняем всё в базу
        $manager->flush();
    }
}
