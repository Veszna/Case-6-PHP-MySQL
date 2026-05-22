<?php
declare(strict_types=1);

class Post
{
    public function __construct(private PDO $pdo)
    {
    }

    public function create(int $userId, string $book, string $review, ?string $imagePath): int
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO posts (user_id, book, review, image_path)
             VALUES (:user_id, :book, :review, :image_path)"
        );

        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':book', $book);
        $stmt->bindValue(':review', $review);
        $stmt->bindValue(':image_path', $imagePath, $imagePath === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->execute();

        return (int) $this->pdo->lastInsertId();
    }

    public function showOne(int $id): array|false
    {
        $stmt = $this->pdo->prepare(
            "SELECT posts.*, users.username
             FROM posts
             JOIN users ON posts.user_id = users.id
             WHERE posts.id = :id"
        );
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch();
    }

    public function showAll(): array
    {
        $stmt = $this->pdo->query(
            "SELECT posts.*, users.username
             FROM posts
             JOIN users ON posts.user_id = users.id
             ORDER BY posts.created_at DESC"
        );
        return $stmt->fetchAll();
    }

    public function showAllByUser(int $userId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT id, book, created_at, updated_at
             FROM posts
             WHERE user_id = :user_id
             ORDER BY created_at DESC"
        );
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

     public function showPostsByUser(int $userId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT posts.*, users.username
             FROM posts
             JOIN users ON posts.user_id = users.id
             WHERE posts.user_id = :user_id
             ORDER BY created_at DESC"
        );
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function updateOne(int $id, int $userId, string $book, string $review, ?string $imagePath): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE posts
             SET book = :book, review = :review, image_path = :image_path
             WHERE id = :id AND user_id = :user_id"
        );

        $stmt->bindValue(':book', $book);
        $stmt->bindValue(':review', $review);
        $stmt->bindValue(':image_path', $imagePath, $imagePath === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function deleteOne(int $id, int $userId): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM posts WHERE id = :id AND user_id = :user_id");
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);

        return $stmt->execute();
    }
}
