<?php

namespace App\Entity;

use App\Repository\PostRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection; 
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PostRepository::class)]
class Post
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $title = null;

    /**
     * @var Collection<int, Comment>
     */
    #[ORM\OneToMany(targetEntity: Comment::class, mappedBy: 'post', cascade: ['persist', 'remove'], orphanRemoval: true)]
    private Collection $comments; // <-- Объявление

    public function __construct()
    {
        // <-- Инициализацию нужно продублировать здесь для новых объектов
        $this->comments = new ArrayCollection();
    }


    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): static
    {
        $this->title = $title;

        return $this;
    }

    /**
     * @return Collection<int, Comment>
     */
    public function getComments(): Collection
    {
        return $this->comments;
    }

    // ✅ ДОБАВИТЬ ЭТОТ МЕТОД
    public function addComment(Comment $comment): static
    {
        if (!$this->comments->contains($comment)) {
            $this->comments->add($comment);
            $comment->setPost($this);
        }

        return $this;
    }

    // ✅ И ЭТОТ МЕТОД (желательно)
    public function removeComment(Comment $comment): static
    {
        if ($this->comments->removeElement($comment)) {
            // устанавливаем null для связи, если orphanRemoval = false
            if ($comment->getPost() === $this) {
                $comment->setPost(null);
            }
        }

        return $this;
    }

    // ✅ Методы из Варианта 3
    public function hasCommentWithMoreThan100Likes(): bool
    {
        foreach ($this->comments as $comment) {
            if ($comment->getLikes() > 100) {
                return true;
            }
        }
        return false;
    }

    public function hasApprovedCommentWithMoreThan100Likes(): bool
    {
        foreach ($this->comments as $comment) {
            if ($comment->isApproved() && $comment->getLikes() > 100) {
                return true;
            }
        }
        return false;
    }
}
