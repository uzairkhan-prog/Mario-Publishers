<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;
use App\Models\Blog;
use App\Models\Service;

class GenerateSitemap extends Command
{
    protected $signature = 'sitemap:generate';
    protected $description = 'Generate the sitemap for the website';

    public function handle()
    {
        $sitemap = Sitemap::create()
            ->add(Url::create('/')->setPriority(1.0)->setChangeFrequency('daily'))
            ->add(Url::create('/about')->setPriority(0.8))
            ->add(Url::create('/services')->setPriority(0.9))
            ->add(Url::create('/blogs')->setPriority(0.9))
            ->add(Url::create('/portfolio')->setPriority(0.7))
            ->add(Url::create('/contact')->setPriority(0.8))
            ->add(Url::create('/privacy-policy')->setPriority(0.5))
            ->add(Url::create('/terms-conditions')->setPriority(0.5));

        // Add dynamic routes for services
        $services = Service::all();
        foreach ($services as $service) {
            $sitemap->add(
                Url::create("/service-{$service->id}")
                    ->setPriority(0.8)
                    ->setChangeFrequency('weekly')
            );
        }

        // Add dynamic routes for blogs
        $blogs = Blog::all();
        foreach ($blogs as $blog) {
            $sitemap->add(
                Url::create("/blog-{$blog->id}")
                    ->setPriority(0.7)
                    ->setChangeFrequency('weekly')
            );
        }

        // Save the sitemap
        $sitemap->writeToFile(public_path('sitemap.xml'));

        $this->info('Sitemap generated successfully!');
    }
}