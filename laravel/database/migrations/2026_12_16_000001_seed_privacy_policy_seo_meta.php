<?php

use App\Models\SeoMeta;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        SeoMeta::updateOrCreate(
            ['route_name' => 'view.privacy.policy'],
            [
                'meta_title' => 'Privacy Policy | Krishna Outdoor',
                'meta_description' => 'Read the Krishna Outdoor privacy policy: how we collect, use and protect your information when you use our website and outdoor advertising services.',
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
