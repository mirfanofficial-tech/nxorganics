<?php
namespace App\Support;

/**
 * Every editable piece of storefront content, with its default value.
 * Admin overrides are stored in the `settings` table; array defaults are stored as JSON.
 */
class SiteDefaults
{
    public static function all(): array
    {
        $u = fn (string $id, int $w = 900) => "https://images.unsplash.com/{$id}?w={$w}&q=80&auto=format&fit=crop";

        return [
            // Brand & contact
            'site_name' => 'NX Organics',
            'site_tagline' => 'Pure Herbal Care',
            'site_logo' => '',
            'footer_logo' => '',
            'site_favicon' => '',
            'admin_logo' => '',
            'phone' => '+92 300 0000000',
            'email' => 'info@nxorganics.com',
            'whatsapp' => '923000000000',
            'address' => 'Pakistan',
            'facebook' => '',
            'instagram' => 'https://instagram.com',
            'instagram_handle' => '@nxorganics',
            'free_shipping_over' => '3000',
            'shipping_cost' => '200',
            'announcement_text' => '',
            'announcement_items' => [['text' => 'Cash on Delivery'], ['text' => 'Easy Returns']],
            'pay_jazzcash' => [], 'pay_easypaisa' => [], 'pay_card' => [], 'pay_manual' => [], 'pay_cod' => [],
            'show_payment_methods' => 'yes',
            'payment_title' => 'We accept',
            'payment_note' => '',
            'payment_methods' => [
                ['name' => 'Cash on Delivery', 'logo' => null],
                ['name' => 'Visa', 'logo' => null],
                ['name' => 'Mastercard', 'logo' => null],
                ['name' => 'JazzCash', 'logo' => null],
                ['name' => 'Easypaisa', 'logo' => null],
                ['name' => 'Bank Transfer', 'logo' => null],
            ],
            'footer_about' => 'NX Organics brings you pure herbal products for natural everyday care. Thoughtfully crafted with nature-inspired ingredients for you and your family.',
            'meta_description' => 'Pure herbal products for natural everyday care.',
            'theme_mode' => 'light',

            // Email (order notifications)
            'mail_mailer' => 'env',
            'mail_host' => '',
            'mail_port' => '587',
            'mail_encryption' => 'tls',
            'mail_username' => '',
            'mail_from_address' => '',
            'mail_from_name' => '',
            'mail_notify_customer' => 'yes',
            'mail_notify_admin' => 'yes',
            'admin_notify_email' => '',
            'mail_customer_subject' => 'Your order {order_number} is confirmed - {site_name}',
            'mail_customer_intro' => 'Thank you for shopping with us! We have received your order and will contact you shortly to confirm it.',
            'mail_status_notify' => ['confirmed', 'shipped', 'delivered', 'cancelled'],
            'mail_status_subject' => 'Order {order_number}: {status} - {site_name}',
            'mail_msg_pending' => 'Your order is received and waiting to be confirmed.',
            'mail_msg_confirmed' => 'Good news! Your order has been confirmed and is being prepared.',
            'mail_msg_packed' => 'Your order has been packed and is ready to be handed to the courier.',
            'mail_msg_shipped' => 'Your order is on its way! Please keep your phone nearby and cash ready for the delivery.',
            'mail_msg_delivered' => 'Your order has been delivered. Thank you for shopping with us - we hope you love it!',
            'mail_msg_cancelled' => 'Your order has been cancelled. If you did not ask for this, please contact us.',
            'mail_admin_subject' => 'New order {order_number} - Rs. {total}',
            'mail_footer_note' => 'Need help? Just reply to this email or contact us on WhatsApp.',

            // Shop page
            'shop_eyebrow' => 'NX Organics Collection',
            'shop_title' => 'Shop Herbal Care',
            'shop_subtitle' => 'Discover pure, nature-inspired products crafted for healthy hair, glowing skin, and everyday wellness.',
            'shop_badge_text' => '100% Natural & Herbal',
            'shop_help_title' => 'Need help choosing?',
            'shop_help_text' => 'We offer Cash on Delivery across Pakistan.',
            'shop_per_page' => '12',
            'shop_empty_text' => 'Try a different search or browse all products.',

            // Hero (used when no HomeSlider rows are active)
            'hero_eyebrow' => "Nature's Care, Made Pure.",
            'hero_title' => 'Pure Herbal Beauty,',
            'hero_title_accent' => 'Naturally Yours',
            'hero_subtitle' => 'Experience the goodness of nature with NX Organics. Premium herbal products crafted for healthy hair, glowing skin, and everyday wellness — made with care for you and your family.',
            'hero_primary_text' => 'Shop Now',
            'hero_primary_link' => '/shop',
            'hero_secondary_text' => 'Explore Best Sellers',
            'hero_secondary_link' => '#best-sellers',
            'hero_image' => $u('photo-1608248543803-ba4f8c70ae0b', 1000),
            'hero_badge_title' => 'Pure Herbal',
            'hero_badge_text' => 'Nature-inspired care',
            'hero_rating_text' => 'Trusted by happy customers',
            'hero_trust' => [['text' => '100% Natural'], ['text' => 'Chemical-Free'], ['text' => 'Cash on Delivery']],
            'hero_stats' => [
                ['value' => '100%', 'label' => 'Herbal Care'],
                ['value' => 'Premium', 'label' => 'Quality'],
                ['value' => 'Pakistan', 'label' => 'Fast Delivery'],
            ],

            'trust_strip' => [
                ['text' => 'Premium Herbal Ingredients'], ['text' => 'Made for Everyday Use'],
                ['text' => 'Cash on Delivery Nationwide'], ['text' => 'Friendly Customer Support'],
            ],

            'categories_eyebrow' => 'Browse Collection',
            'categories_title' => 'Shop by Category',
            'categories_subtitle' => 'Find the perfect natural care for every need',

            'benefits_eyebrow' => 'The NX Organics Promise',
            'benefits_title' => 'Why Choose NX Organics?',
            'benefits_subtitle' => 'Pure, honest, and crafted with care for you and your family',
            'benefits' => [
                ['icon' => 'leaf', 'title' => '100% Natural Ingredients', 'desc' => 'Made with carefully selected herbal and natural ingredients you can trust.'],
                ['icon' => 'shield', 'title' => 'Chemical-Free Formulas', 'desc' => 'Gentle formulas free from harsh chemicals, made for everyday use.'],
                ['icon' => 'badge', 'title' => 'Trusted Quality', 'desc' => 'Quality products crafted with care to deliver real natural goodness.'],
                ['icon' => 'truck', 'title' => 'Fast & Reliable Shipping', 'desc' => 'Quick delivery across Pakistan, right to your doorstep.'],
                ['icon' => 'support', 'title' => 'Dedicated Support', 'desc' => 'Our friendly team is here to help you with every order.'],
            ],

            'bestsellers_eyebrow' => 'Customer Favorites',
            'bestsellers_title' => 'Our Best Sellers',
            'bestsellers_subtitle' => 'Discover the products our customers love the most',

            'promo_eyebrow' => 'For Every Home',
            'promo_title' => 'Pure Herbal Goodness for Your Family',
            'promo_text' => "Natural care for every member of your family. From nourishing hair oils to gentle skincare, NX Organics brings nature's best to your daily routine.",
            'promo_button_text' => 'Explore Collection',
            'promo_button_link' => '/shop',
            'promo_image_1' => $u('photo-1556228720-195a672e8a03', 700),
            'promo_image_2' => $u('photo-1608571423902-eed4a5ad8108', 500),

            'collections_eyebrow' => 'Curated For You',
            'collections_title' => 'Featured Collections',
            'collections' => [
                ['title' => 'Hair Care Collection', 'desc' => 'Nourish, strengthen, and revive your hair naturally.', 'image' => $u('photo-1526947425960-945c6e72858f'), 'link' => '/shop?category=hair-care'],
                ['title' => 'Skin Care Collection', 'desc' => 'Gentle herbal care for a healthy, natural glow.', 'image' => $u('photo-1556228578-0d85b1a4d571'), 'link' => '/shop?category=skin-care'],
                ['title' => 'Herbal Wellness Collection', 'desc' => 'Pure herbal goodness for your everyday wellness.', 'image' => $u('photo-1515377905703-c4788e51af15'), 'link' => '/shop?category=wellness'],
            ],

            'concern_eyebrow' => 'Natural solutions',
            'concern_title' => 'Shop by',
            'concern_title_accent' => 'Concern',
            'concern_subtitle' => 'Tell us what you need and we will match the right herbal care.',
            'concern_button_text' => 'Shop all',
            'concern_button_link' => '/shop',
            'concerns' => [
                ['title' => 'Hair Fall', 'keyword' => 'hair', 'desc' => 'Strengthen roots and reduce hair fall naturally.', 'image' => $u('photo-1526947425960-945c6e72858f', 700), 'link' => ''],
                ['title' => 'Dandruff', 'keyword' => 'scalp', 'desc' => 'Soothe an itchy, flaky scalp with herbal care.', 'image' => $u('photo-1527799820374-dcf8d9d4a388', 700), 'link' => ''],
                ['title' => 'Glow', 'keyword' => 'glow', 'desc' => 'Bring back a fresh, radiant natural glow.', 'image' => $u('photo-1556228578-0d85b1a4d571', 700), 'link' => ''],
                ['title' => 'Dry Skin', 'keyword' => 'moistur', 'desc' => 'Deep, gentle hydration for soft skin.', 'image' => $u('photo-1556228720-195a672e8a03', 700), 'link' => ''],
                ['title' => 'Acne', 'keyword' => 'acne', 'desc' => 'Calm breakouts and clear skin the herbal way.', 'image' => $u('photo-1570172619644-dfd03ed5d881', 700), 'link' => ''],
                ['title' => 'Immunity', 'keyword' => 'immun', 'desc' => 'Everyday herbal support for your defences.', 'image' => $u('photo-1515377905703-c4788e51af15', 700), 'link' => ''],
                ['title' => 'Digestion', 'keyword' => 'digest', 'desc' => 'Gentle herbal comfort for a happy stomach.', 'image' => $u('photo-1600334089648-b0d9d3028eb2', 700), 'link' => ''],
                ['title' => 'Relax', 'keyword' => 'relax', 'desc' => 'Unwind and sleep better with calming herbs.', 'image' => $u('photo-1608571423902-eed4a5ad8108', 700), 'link' => ''],
            ],

            'promise_eyebrow' => 'The NX Organics Difference',
            'promise_title' => 'Natural care that feels',
            'promise_title_accent' => 'premium',
            'promise_text' => 'We believe self-care should be pure, gentle, and effective. Every NX Organics product is made with nature-inspired ingredients to bring you honest herbal care you can trust — for your hair, your skin, and your family.',
            'promise_points' => [
                ['text' => 'Thoughtfully selected herbal ingredients'],
                ['text' => 'Gentle, chemical-free everyday formulas'],
                ['text' => 'Quality you can see, feel, and trust'],
            ],

            'testimonials_eyebrow' => 'Testimonials',
            'testimonials_title' => 'What Our Customers Say',
            'testimonials_subtitle' => 'Real experiences from people who chose natural care',

            'blog_eyebrow' => 'Our Journal',
            'blog_title' => 'Latest from the Blog',
            'blog_subtitle' => 'Tips and stories for natural living',

            'newsletter_eyebrow' => 'Join Our Community',
            'newsletter_title' => 'Stay Connected with Nature',
            'newsletter_text' => 'Subscribe for new products, special offers, and natural wellness tips from NX Organics.',

            'cta_eyebrow' => 'Ready to Glow Naturally?',
            'cta_title' => 'Make Herbal Care Part of Your Routine',
            'cta_text' => 'Shop NX Organics and bring home pure, nature-inspired products your family will love.',
            'cta_primary_text' => 'Shop Now',
            'cta_whatsapp_text' => 'Order on WhatsApp',

            // Home page section switches ('yes' = shown, 'no' = hidden)
            'show_hero' => 'yes',
            'show_trust' => 'yes',
            'show_categories' => 'yes',
            'show_why' => 'yes',
            'show_bundles' => 'yes',
            'show_bestsellers' => 'yes',
            'show_promo' => 'yes',
            'show_collections' => 'yes',
            'show_concern' => 'yes',
            'show_promise' => 'yes',
            'show_testimonials' => 'yes',
            'show_blog' => 'yes',
            'show_newsletter' => 'yes',
            'show_consult' => 'yes',
            'show_instagram' => 'yes',

            // Doctor consultation section (replaces the old final call to action)
            'consult_title' => 'Book a consultation',
            'consult_subtitle' => 'Talk to Dr. Hafiz Muhammad Sohaib about your health and wellness questions.',
            'doctor_photo' => '',
            'doctor_name' => 'Dr. Hafiz Muhammad Sohaib',
            'doctor_specialty' => 'Homeopathy',
            'doctor_qualification' => 'BHMS, M.Phil Biochemistry',
            'consult_mode_title' => 'Video Consultation',
            'consult_mode_text' => 'Message us on WhatsApp to confirm your time',
            'consult_profile_show' => 'yes',
            'consult_profile_text' => 'View Profile',
            'consult_profile_link' => '/contact',
            'consult_book_text' => 'Book Appointment',
            'consult_book_link' => '',
            'consult_advice_title' => 'Ready to order, or need advice?',
            'consult_advice_text' => 'Shop our nature-inspired products, or talk to Dr. Sohaib. For appointments, WhatsApp or call us at {phone}.',
            'consult_hours' => '9AM–6PM (Mon–Fri)',
            'consult_whatsapp_text' => 'WhatsApp',
            'consult_call_text' => 'Call us',
            'consult_shop_text' => 'Shop products',

            'instagram_title' => 'Follow Us on Instagram',
            'instagram_subtitle' => 'Join our natural beauty community',
            'instagram_images' => array_map(fn ($id) => ['image' => $u($id, 500)], [
                'photo-1608248543803-ba4f8c70ae0b', 'photo-1556228578-0d85b1a4d571', 'photo-1526947425960-945c6e72858f',
                'photo-1471193945509-9ad0617afabf', 'photo-1556228720-195a672e8a03', 'photo-1608571423902-eed4a5ad8108',
            ]),
        ];
    }

    /** Keys whose value is structured (stored as JSON). */
    public static function arrayKeys(): array
    {
        return array_keys(array_filter(self::all(), 'is_array'));
    }
}
