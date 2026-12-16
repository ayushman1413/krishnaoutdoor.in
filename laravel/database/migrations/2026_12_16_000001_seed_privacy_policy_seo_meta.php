<?php

use App\Models\SeoMeta;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $page = config('seo_pages.view.privacy.policy');
        if (!$page) {
            return;
        }

        SeoMeta::updateOrCreate(
            ['route_name' => 'view.privacy.policy'],
            [
                'meta_title' => $page['title'],
                'meta_description' => $page['description'],
                'skip_title_template' => true,
                'robots_index' => false,
            ]
        );
    }

    public function down(): void
    {
        SeoMeta::where('route_name', 'view.privacy.policy')->delete();
    }
};
