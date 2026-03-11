<?php

namespace App\Command;

use App\Entity\Post;
use Doctrine\ORM\EntityManagerInterface;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'check-posts',
    description: 'Проверка методов',
)]
class CheckPostsCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $entityManager
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $posts = $this->entityManager->getRepository(Post::class)->findAll();

        foreach ($posts as $post) {
            $io->section("Пост: " . $post->getTitle());
            
            $hasPopular = $post->hasCommentWithMoreThan100Likes();
            $hasApprovedPopular = $post->hasApprovedCommentWithMoreThan100Likes();
            
            $io->text("  • Есть комментарий с >100 лайков: " . ($hasPopular ? '✅ ДА' : '❌ НЕТ'));
            $io->text("  • Есть одобренный комментарий с >100 лайков: " . ($hasApprovedPopular ? '✅ ДА' : '❌ НЕТ'));
            
            foreach ($post->getComments() as $comment) {
                $status = $comment->isApproved() ? '✓ одобрен' : '✗ не одобрен';
                $io->text("    - Комментарий: {$status}, лайков: " . $comment->getLikes());
            }
            
            $io->newLine();
        }

        return Command::SUCCESS;
    }
}
