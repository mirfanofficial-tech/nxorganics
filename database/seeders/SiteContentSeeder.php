<?php
namespace Database\Seeders;

use App\Models\Blog;
use App\Models\Category;
use App\Models\Faq;
use App\Models\HomeSlider;
use App\Models\Testimonial;
use App\Models\Page;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SiteContentSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'site_name' => 'NX Organics',
            'tagline' => 'Pure Herbal Products',
            'topbar_text' => 'Cash on Delivery | Pure Herbal Products | Free Shipping | Secure Payment',
            'phone' => '+92 300 0000000',
            'email' => 'info@nxorganics.com',
            'whatsapp' => '923000000000',
            'address' => 'Pakistan',
            'footer_about' => 'NX Organics brings you pure herbal products for natural everyday care. Quality, purity, and trust in every product.',
            'shipping_cost' => '200',
            'free_shipping_over' => '3000',
            'meta_description' => 'NX Organics offers pure herbal products for natural everyday care. Cash on delivery available across Pakistan.',
        ];
        foreach ($settings as $k=>$v) { Setting::set($k,$v); }

        $cats = [
            ['name'=>'Hair Care','description'=>'Herbal hair care products for healthy, strong hair.'],
            ['name'=>'Skin Care','description'=>'Natural skin care for a healthy glow.'],
            ['name'=>'Wellness','description'=>'Herbal wellness products for everyday life.'],
        ];
        foreach ($cats as $i=>$c) {
            Category::updateOrCreate(['slug'=>Str::slug($c['name'])], ['name'=>$c['name'],'description'=>$c['description'],'is_active'=>true,'sort_order'=>$i]);
        }

        $hair = Category::where('slug','hair-care')->first();
        $skin = Category::where('slug','skin-care')->first();
        $well = Category::where('slug','wellness')->first();

        $products = [
            ['category_id'=>$hair?->id,'name'=>'Herbal Hair Oil','price'=>1499,'sale_price'=>1299,'stock'=>50,'is_featured'=>true,'short_description'=>'Nourishing herbal oil for stronger, healthier hair.','description'=>'<p>NX Organics Herbal Hair Oil is made with natural ingredients to nourish your scalp, reduce hair fall, and promote healthy hair growth.</p>','ingredients'=>'<p>Natural herbal oils and extracts.</p>','how_to_use'=>'<p>Apply to scalp and hair, massage gently, leave for 1-2 hours or overnight, then wash.</p>'],
            ['category_id'=>$skin?->id,'name'=>'Herbal Face Wash','price'=>899,'sale_price'=>749,'stock'=>60,'is_featured'=>true,'short_description'=>'Gentle herbal face wash for fresh, clean skin.','description'=>'<p>A gentle herbal face wash that cleanses impurities while keeping your skin soft and refreshed.</p>','ingredients'=>'<p>Natural herbal extracts.</p>','how_to_use'=>'<p>Apply on wet face, massage gently, and rinse with water.</p>'],
            ['category_id'=>$well?->id,'name'=>'Organic Herbal Powder','price'=>1199,'sale_price'=>null,'stock'=>40,'is_featured'=>true,'short_description'=>'Pure herbal powder for daily wellness.','description'=>'<p>NX Organics Herbal Powder is made from carefully selected natural ingredients for everyday wellness.</p>','ingredients'=>'<p>Pure herbal ingredients.</p>','how_to_use'=>'<p>Use as directed on the package or as advised by your consultant.</p>'],
            ['category_id'=>$hair?->id,'name'=>'Herbal Shampoo','price'=>999,'sale_price'=>849,'stock'=>45,'is_featured'=>false,'short_description'=>'Mild herbal shampoo for everyday hair care.','description'=>'<p>A mild herbal shampoo that cleanses hair gently while maintaining natural moisture.</p>','ingredients'=>'<p>Herbal extracts and natural cleansers.</p>','how_to_use'=>'<p>Apply to wet hair, lather, and rinse thoroughly.</p>'],
        ];
        foreach ($products as $p) {
            $p['slug'] = Str::slug($p['name']);
            $p['is_active'] = true;
            Product::updateOrCreate(['slug'=>$p['slug']], $p);
        }

        $pages = [
            ['title'=>'About Us','slug'=>'about-us','content'=>'<h2>About NX Organics</h2><p>NX Organics is dedicated to providing pure herbal products for natural everyday care. We believe in the power of nature and carefully craft products that are safe, effective, and trustworthy.</p><p>Our mission is to make herbal care accessible to every home in Pakistan with quality products and reliable Cash on Delivery service.</p>'],
            ['title'=>'Shipping Policy','slug'=>'shipping-policy','content'=>'<h2>Shipping Policy</h2><p>We deliver across Pakistan. Orders are typically processed within 1-2 business days and delivered within 3-7 business days depending on your location.</p><p>Free shipping may apply on orders above the configured amount. Cash on Delivery is available.</p>'],
            ['title'=>'Privacy Policy','slug'=>'privacy-policy','content'=>'<h2>Privacy Policy</h2><p>NX Organics respects your privacy. We collect customer information only to process orders, provide support, and improve our services. We do not sell your personal information.</p>'],
            ['title'=>'Terms and Conditions','slug'=>'terms-and-conditions','content'=>'<h2>Terms & Conditions</h2><p>By using this website and placing orders, you agree to our terms. Product images are for illustration; actual packaging may vary. Prices and availability are subject to change.</p>'],
        ];
        foreach ($pages as $pg) { $pg['is_published']=true; Page::updateOrCreate(['slug'=>$pg['slug']], $pg); }

        $u = fn ($id, $w = 1000) => "https://images.unsplash.com/{$id}?w={$w}&q=80&auto=format&fit=crop";

        if (HomeSlider::count() === 0) {
            foreach ([
                ['Pure Herbal Beauty, Naturally Yours', 'Premium herbal care for healthy hair, glowing skin and everyday wellness.', $u('photo-1608248543803-ba4f8c70ae0b'), 'Shop Now', '/shop'],
                ['Nourish Your Hair Naturally', 'Discover our herbal hair oils and shampoos made with nature-inspired ingredients.', $u('photo-1526947425960-945c6e72858f'), 'Shop Hair Care', '/shop?category=hair-care'],
                ['Glow With Gentle Skin Care', 'Chemical-free herbal skin care for the whole family.', $u('photo-1556228578-0d85b1a4d571'), 'Shop Skin Care', '/shop?category=skin-care'],
            ] as $i => [$t, $st, $img, $bt, $bl]) {
                HomeSlider::create(['title' => $t, 'subtitle' => $st, 'image' => $img, 'button_text' => $bt, 'button_link' => $bl, 'is_active' => true, 'sort_order' => $i]);
            }
        }

        if (Testimonial::count() === 0) {
            foreach ([
                ['Ayesha K.', 'Lahore', 'I love the herbal hair oil! My hair feels so much healthier and softer. The quality is amazing and delivery was quick.'],
                ['Sara M.', 'Karachi', 'Finally found natural products I can trust for my family. The packaging was beautiful and the results are genuinely good.'],
                ['Fatima R.', 'Islamabad', 'NX Organics products feel premium and natural. Cash on delivery made it so easy to order. Highly recommended!'],
            ] as $i => [$n, $c, $m]) {
                Testimonial::create(['name' => $n, 'location' => $c, 'message' => $m, 'rating' => 5, 'is_active' => true, 'sort_order' => $i]);
            }
        }

        if (Blog::count() === 0) {
            foreach ([
                ['The Benefits of Herbal Hair Oil for Stronger Hair', 'Discover how natural herbal oils can nourish your scalp, reduce breakage, and bring life back to your hair.', $u('photo-1522337360788-8b13dee7a37e', 800)],
                ['A Simple Natural Skincare Routine for Glowing Skin', 'Learn how to build a gentle, effective skincare routine using nature-inspired products for everyday radiance.', $u('photo-1596755389378-c31d21fd1273', 800)],
                ['Why Herbal Wellness Matters in Everyday Life', 'Explore the role of herbal products in supporting a balanced, healthy lifestyle for you and your family.', $u('photo-1540420773420-3366772f4999', 800)],
            ] as $i => [$t, $e, $img]) {
                Blog::create(['title' => $t, 'slug' => Str::slug($t), 'excerpt' => $e, 'image' => $img, 'content' => "<p>{$e}</p><p>Edit this article from the admin panel under Content → Blogs.</p>", 'is_published' => true, 'sort_order' => $i]);
            }
        }

        if (Faq::count() === 0) {
            foreach ([
                ['Do you offer Cash on Delivery?', 'Yes, Cash on Delivery is available nationwide.'],
                ['How long does delivery take?', 'Orders are processed within 1-2 business days and delivered within 3-5 working days.'],
                ['Are your products 100% natural?', 'Our products are made with carefully selected herbal ingredients. See each product page for its ingredient list.'],
            ] as $i => [$q, $a]) {
                Faq::create(['question' => $q, 'answer' => $a, 'is_active' => true, 'sort_order' => $i]);
            }
        }
    }
}
