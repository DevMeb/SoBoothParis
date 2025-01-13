<?php

namespace App\Console\Commands;

use App\Models\Article;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateArticleCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'article:create {title} {slug} {image_url}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Créer un nouvel article';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $title = $this->argument('title');
        $slug = $this->argument('slug');
        $image_url = $this->argument('image_url');

        $article = Article::create([
            'title' => $title,
            'slug' => $slug,
            'image_url' => $image_url,
            'created_at' => now()
        ]);
    
        $this->info("L'article '{$title}' has been successfully created with slug '{$slug}' and image url '{$image_url}'");
    
        return 0;
    }
}
