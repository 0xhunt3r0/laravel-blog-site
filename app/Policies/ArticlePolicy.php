<?php
namespace App\Policies;
use App\Models\User;
use App\Models\Article;
class ArticlePolicy
{
    /**
     * Déterminer si l'utilisateur peut modifier l'article
     */
    public function update(User $user, Article $article)
    {
        return $user->id === $article->user_id;
    }
    /**
     * Déterminer si l'utilisateur peut supprimer l'article
     */
    public function delete(User $user, Article $article)
    {
        return $user->id === $article->user_id;
    }
}
