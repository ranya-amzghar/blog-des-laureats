<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            [
                'title' => 'Réussir son premier test technique Laravel',
                'slug' => 'reussir-test-technique-laravel',
                'excerpt' => 'Conseils pour réussir un test technique.',
                'content' => 'Apprenez à expliquer vos choix techniques et à écrire un code clair.',
                'author_name' => 'Sara Benjelloun',
                'reading_time' => 5,
                'is_published' => true,
                'published_at' => now()->subDays(2),
            ],
            [
                'title' => 'Architecture MVC et Service sous Laravel',
                'slug' => 'architecture-mvc-service-laravel',
                'excerpt' => 'Comprendre la séparation des responsabilités.',
                'content' => 'Le contrôleur reçoit la requête, le Service gère la logique métier.',
                'author_name' => 'Yassine Chami',
                'reading_time' => 6,
                'is_published' => true,
                'published_at' => now()->subDays(5),
            ],
            [
                'title' => 'Préparer son stage de fin de formation',
                'slug' => 'preparer-stage-fin-formation',
                'excerpt' => 'Les conseils pour décrocher un stage.',
                'content' => 'Préparez votre CV, votre portfolio et vos projets GitHub.',
                'author_name' => 'Amina El Idrissi',
                'reading_time' => 4,
                'is_published' => true,
                'published_at' => now()->subDays(8),
            ],
            [
                'title' => 'Pourquoi MySQL est important',
                'slug' => 'importance-mysql-projets-web',
                'excerpt' => 'Découvrir le rôle de MySQL dans les projets web.',
                'content' => 'MySQL permet de stocker et organiser les données de manière structurée.',
                'author_name' => 'Omar Tazi',
                'reading_time' => 4,
                'is_published' => true,
                'published_at' => now()->subDays(12),
            ],
            [
                'title' => 'Créer une interface avec Tailwind CSS',
                'slug' => 'interface-tailwind-css',
                'excerpt' => 'Créer une interface claire et responsive.',
                'content' => 'Tailwind CSS facilite la création de composants et de pages modernes.',
                'author_name' => 'Salma Berrada',
                'reading_time' => 3,
                'is_published' => true,
                'published_at' => now()->subDays(15),
            ],
            [
                'title' => 'Brouillon : Découvrir Nginx',
                'slug' => 'brouillon-decouvrir-nginx',
                'excerpt' => 'Article en cours de rédaction.',
                'content' => 'Ce contenu est un brouillon non publié.',
                'author_name' => 'Sara Benjelloun',
                'reading_time' => 2,
                'is_published' => false,
                'published_at' => null,
            ],
        ];

        foreach ($articles as $article) {
            Article::query()->updateOrCreate(
                ['slug' => $article['slug']],
                $article
            );
        }
    }
}