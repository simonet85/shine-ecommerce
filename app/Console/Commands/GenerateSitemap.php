<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\File;

class GenerateSitemap extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sitemap:generate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate XML sitemap for better SEO indexing';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Generating XML sitemap...');

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        // Static pages
        $staticPages = [
            '/' => '1.0',
            '/shop' => '0.9',
            '/about' => '0.7',
            '/contact' => '0.7',
            '/categories' => '0.8',
            '/privacy-policy' => '0.5',
            '/terms-conditions' => '0.5',
            '/shipping-returns' => '0.6',
        ];

        foreach ($staticPages as $url => $priority) {
            $xml .= $this->generateUrlElement($url, $priority, 'daily');
        }

        // Categories
        $categories = Category::all();
        foreach ($categories as $category) {
            $xml .= $this->generateUrlElement(
                route('category.show', $category->slug),
                '0.8',
                'weekly',
                $category->updated_at
            );
        }

        // Products
        $products = Product::where('active', true)->get();
        foreach ($products as $product) {
            $xml .= $this->generateUrlElement(
                route('product.show', $product->slug),
                '0.9',
                'weekly',
                $product->updated_at
            );
        }

        $xml .= '</urlset>';

        // Save sitemap
        $sitemapPath = public_path('sitemap.xml');
        File::put($sitemapPath, $xml);

        $this->info('Sitemap generated successfully!');
        $this->info('URLs included: ' . (count($staticPages) + $categories->count() + $products->count()));
        $this->info('Sitemap location: ' . $sitemapPath);
        $this->info('Sitemap URL: ' . url('sitemap.xml'));

        return Command::SUCCESS;
    }

    /**
     * Generate a URL element for the sitemap.
     */
    private function generateUrlElement(string $url, string $priority, string $changefreq, $lastmod = null): string
    {
        $xml = '  <url>' . "\n";
        $xml .= '    <loc>' . $url . '</loc>' . "\n";
        
        if ($lastmod) {
            $xml .= '    <lastmod>' . $lastmod->toISOString() . '</lastmod>' . "\n";
        } else {
            $xml .= '    <lastmod>' . now()->toISOString() . '</lastmod>' . "\n";
        }
        
        $xml .= '    <changefreq>' . $changefreq . '</changefreq>' . "\n";
        $xml .= '    <priority>' . $priority . '</priority>' . "\n";
        $xml .= '  </url>' . "\n";

        return $xml;
    }
}
