<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Data migration: the Meta (Facebook) Pixel base code, so it comes from SEO
 * settings like GA4/GTM do. The web layout already renders
 * seo_settings.fb_pixel_code into <head> on every public page, so once this
 * value is present the pixel is installed site-wide. Only fills rows that have
 * no pixel yet, so an admin edit in the panel is never overwritten.
 */
return new class extends Migration
{
    public function up(): void
    {
        $pixel = <<<'PIXEL'
<!-- Meta Pixel Code -->
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '1575851364008658');
fbq('track', 'PageView');
</script>
<noscript><img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id=1575851364008658&ev=PageView&noscript=1"
/></noscript>
<!-- End Meta Pixel Code -->
PIXEL;

        DB::table('seo_settings')
            ->where(fn ($query) => $query->whereNull('fb_pixel_code')->orWhere('fb_pixel_code', ''))
            ->update(['fb_pixel_code' => $pixel]);
    }

    public function down(): void
    {
        //
    }
};
