<?php

namespace Database\Seeders;

use App\Models\{User,Category,Product,Setting,SellerBalance,StoreLink,Order,ProductReview,PaymentLog};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Admin
        User::create([
            'name'      => 'Admin LapakDigital',
            'username'  => 'admin',
            'email'     => 'admin@lapakdigital.com',
            'password'  => Hash::make('admin123'),
            'role'      => 'admin',
            'is_active' => true,
        ]);

        // ── Sellers (semua role 'seller'; semua user di non-admin sekarang dianggap user/seller)
        $sellers = [
            [
                'name'=>'Arif Siddik Muharam','username'=>'arifsiddik','email'=>'arifsiddikmuharam@gmail.com',
                'store_name'=>'Arif Digital Store',
                'bio'=>'Content creator & digital product enthusiast. Jual ebook, template, dan tools produktivitas.',
                'whatsapp'=>'6289514392694','theme'=>'green','avatar'=>'https://i.pravatar.cc/150?img=11',
                'ig'=>'arifsiddikm', // ← IG yang asli
                'theme_settings' => [
                    'primary_color'=>'#16a34a','accent_color'=>'#22c55e','text_color'=>'#111827',
                    'font_family'=>'DM Sans','bg_type'=>'gradient',
                    'bg_color'=>'#f0fdf4','bg_color_2'=>'#dcfce7','bg_opacity'=>0.5,
                    'card_style'=>'rounded','button_style'=>'rounded',
                ],
            ],
            [
                'name'=>'Budi Kreator','username'=>'budikreator','email'=>'seller2@lapakdigital.com',
                'store_name'=>'Budi Dev Shop',
                'bio'=>'Web developer & UI/UX designer. Spesialis template dan source code premium.',
                'whatsapp'=>'6281234567890','theme'=>'blue','avatar'=>'https://i.pravatar.cc/150?img=12',
                'ig'=>'budikreator',
                'theme_settings' => [
                    'primary_color'=>'#2563eb','accent_color'=>'#3b82f6','text_color'=>'#0f172a',
                    'font_family'=>'Inter','bg_type'=>'flat',
                    'bg_color'=>'#eff6ff','card_style'=>'rounded','button_style'=>'rounded',
                ],
            ],
            [
                'name'=>'Sinta Creative','username'=>'sintacreative','email'=>'seller3@lapakdigital.com',
                'store_name'=>'Sinta Creative Studio',
                'bio'=>'Desainer grafis profesional. Preset Lightroom, template Canva, dan asset desain.',
                'whatsapp'=>'6285678901234','theme'=>'purple','avatar'=>'https://i.pravatar.cc/150?img=20',
                'ig'=>'sintacreative',
                'theme_settings' => [
                    'primary_color'=>'#a855f7','accent_color'=>'#c084fc','text_color'=>'#1f2937',
                    'font_family'=>'Plus Jakarta Sans','bg_type'=>'gradient',
                    'bg_color'=>'#faf5ff','bg_color_2'=>'#f3e8ff',
                    'card_style'=>'shadow','button_style'=>'pill',
                ],
            ],
            [
                'name'=>'Rizky Edutech','username'=>'rizkyedutech','email'=>'seller4@lapakdigital.com',
                'store_name'=>'Rizky EduTech',
                'bio'=>'Educator & content creator. Kursus digital marketing, SEO, dan bisnis online.',
                'whatsapp'=>'628567890123','theme'=>'orange','avatar'=>'https://i.pravatar.cc/150?img=15',
                'ig'=>'rizkyedutech',
                'theme_settings' => [
                    'primary_color'=>'#ea580c','accent_color'=>'#f97316','text_color'=>'#111827',
                    'font_family'=>'Poppins','bg_type'=>'flat',
                    'bg_color'=>'#fff7ed','card_style'=>'rounded','button_style'=>'rounded',
                ],
            ],
        ];

        $sellerModels = [];
        foreach ($sellers as $sd) {
            $s = User::create([
                'name'              => $sd['name'],
                'username'          => $sd['username'],
                'email'             => $sd['email'],
                'password'          => Hash::make('seller123'),
                'role'              => 'seller',
                'phone'             => $sd['whatsapp'],
                'whatsapp'          => $sd['whatsapp'],
                'avatar'            => $sd['avatar'],
                'bio'               => $sd['bio'],
                'store_name'        => $sd['store_name'],
                'store_description' => $sd['bio'],
                'store_theme'       => $sd['theme'],
                'theme_settings'    => $sd['theme_settings'],
                'is_active'         => true,
                'store_is_open'     => true,
                'social_links'      => [
                    'instagram' => $sd['ig'],
                    'website'   => 'https://'.$sd['username'].'.com',
                ],
            ]);
            SellerBalance::create(['user_id' => $s->id]);
            $sellerModels[] = $s;
        }
        [$s1,$s2,$s3,$s4] = $sellerModels;

        // ── Store Links
        $linksData = [
            $s1->id => [
                ['title'=>'Chat WhatsApp Saya','url'=>'6289514392694','icon'=>null,'type'=>'whatsapp','sort_order'=>0],
                ['title'=>'Instagram @arifsiddikm','url'=>'https://instagram.com/arifsiddikm','icon'=>null,'type'=>'instagram','sort_order'=>1],
                ['title'=>'YouTube Channel','url'=>'https://youtube.com/@arifsiddikm','icon'=>null,'type'=>'youtube','sort_order'=>2],
                ['title'=>'Website Portfolio','url'=>'https://arifsiddikm.com','icon'=>null,'type'=>'website','sort_order'=>3],
            ],
            $s2->id => [
                ['title'=>'Portofolio Design','url'=>'https://instagram.com/budikreator','icon'=>null,'type'=>'instagram','sort_order'=>0],
                ['title'=>'GitHub Projects','url'=>'https://github.com/budikreator','icon'=>null,'type'=>'link','sort_order'=>1],
                ['title'=>'Shopee Store','url'=>'https://shopee.co.id/budikreator','icon'=>null,'type'=>'shopee','sort_order'=>2],
            ],
            $s3->id => [
                ['title'=>'Instagram Portfolio','url'=>'https://instagram.com/sintacreative','icon'=>null,'type'=>'instagram','sort_order'=>0],
                ['title'=>'TikTok @sintacreative','url'=>'https://tiktok.com/@sintacreative','icon'=>null,'type'=>'tiktok','sort_order'=>1],
            ],
            $s4->id => [
                ['title'=>'Chat Konsultasi','url'=>'628567890123','icon'=>null,'type'=>'whatsapp','sort_order'=>0],
                ['title'=>'YouTube Tutorial','url'=>'https://youtube.com/@rizkyedutech','icon'=>null,'type'=>'youtube','sort_order'=>1],
                ['title'=>'Telegram Channel','url'=>'https://t.me/rizkyedutech','icon'=>null,'type'=>'telegram','sort_order'=>2],
            ],
        ];
        foreach ($linksData as $uid => $links) {
            foreach ($links as $l) StoreLink::create(array_merge($l,['user_id'=>$uid,'is_active'=>true]));
        }

        // ── Buyers (role='buyer' — tetap dianggap user biasa, isSeller() & isBuyer() return true keduanya)
        $buyerEmails = ['buyer@lapakdigital.com','rudi@gmail.com','anisa@gmail.com','dewi@gmail.com','bagus@gmail.com'];
        $buyers = [];
        foreach ($buyerEmails as $i => $email) {
            $name = ['Buyer Demo','Rudi Hartono','Anisa Putri','Dewi Rahayu','Bagus Santoso'][$i];
            $b = User::create([
                'name'      => $name,
                'username'  => Str::slug($name).rand(10,99),
                'email'     => $email,
                'password'  => Hash::make('buyer123'),
                'role'      => 'buyer',
                'is_active' => true,
            ]);
            // Buatin balance juga supaya user bisa buka lapak kapan aja
            SellerBalance::firstOrCreate(['user_id' => $b->id]);
            $buyers[] = $b;
        }

        // ── Categories
        $cats = [
            ['name'=>'Ebook','slug'=>'ebook','icon'=>'book-open'],
            ['name'=>'Template','slug'=>'template','icon'=>'layout-template'],
            ['name'=>'Source Code','slug'=>'source-code','icon'=>'code-2'],
            ['name'=>'Desain Grafis','slug'=>'desain-grafis','icon'=>'palette'],
            ['name'=>'Kursus Online','slug'=>'kursus-online','icon'=>'graduation-cap'],
            ['name'=>'Plugin & Tools','slug'=>'plugin-tools','icon'=>'wrench'],
            ['name'=>'Video & Audio','slug'=>'video-audio','icon'=>'video'],
            ['name'=>'Preset & Filter','slug'=>'preset-filter','icon'=>'image'],
        ];
        foreach ($cats as $i => $c) Category::create(array_merge($c,['is_active'=>true,'sort_order'=>$i]));

        $cE = Category::where('slug','ebook')->first();
        $cT = Category::where('slug','template')->first();
        $cC = Category::where('slug','source-code')->first();
        $cD = Category::where('slug','desain-grafis')->first();
        $cK = Category::where('slug','kursus-online')->first();
        $cP = Category::where('slug','preset-filter')->first();

        // ── Products (with Unsplash URLs di kolom thumbnail_url_external — sesuai schema baru)
        $products = [
            // Seller 1
            ['user_id'=>$s1->id,'category_id'=>$cE->id,'name'=>'Ebook Panduan Bisnis Online 2024','slug'=>'ebook-panduan-bisnis-online-2024','short_description'=>'Panduan lengkap 150+ halaman memulai & mengembangkan bisnis online dari nol hingga profit.','description'=>'<p>Ebook komprehensif membahas <strong>strategi bisnis online</strong>, digital marketing, dan monetisasi konten di era 2024.</p><ul><li>Strategi memilih niche bisnis yang profitable</li><li>Cara riset pasar dan kompetitor</li><li>Digital marketing dari 0 — SEO, ads, konten</li><li>Monetisasi blog, YouTube, Instagram</li><li>Studi kasus bisnis sukses Indonesia</li></ul>','price'=>99000,'discount_price'=>75000,'file_type'=>'pdf','status'=>'published','is_featured'=>true,'total_sales'=>47,'thumbnail_url_external'=>'https://images.unsplash.com/photo-1499750310107-5fef28a66643?w=800&h=450&fit=crop'],
            ['user_id'=>$s1->id,'category_id'=>$cT->id,'name'=>'Template CV Premium ATS-Friendly','slug'=>'template-cv-premium-ats-friendly','short_description'=>'10 desain CV modern, lolos ATS, siap edit di Canva & Word. Cocok semua profesi.','description'=>'<p>Paket 10 template CV premium dengan desain bersih dan profesional. <strong>Lolos sistem ATS</strong> (Applicant Tracking System).</p><ul><li>10 desain eksklusif (Canva + Word)</li><li>Panduan isi CV yang menarik HRD</li><li>Update free selamanya</li></ul>','price'=>49000,'file_type'=>'zip','status'=>'published','is_featured'=>true,'total_sales'=>123,'thumbnail_url_external'=>'https://images.unsplash.com/photo-1586281380349-632531db7ed4?w=800&h=450&fit=crop'],
            ['user_id'=>$s1->id,'category_id'=>$cK->id,'name'=>'Kursus Digital Marketing dari Nol','slug'=>'kursus-digital-marketing-dari-nol','short_description'=>'Video kursus 8+ jam digital marketing — SEO, Google Ads, Meta Ads, dan konten.','description'=>'<p>Kursus video lengkap <strong>8+ jam</strong> membahas seluruh aspek digital marketing secara praktikal.</p>','price'=>199000,'discount_price'=>149000,'file_type'=>'zip','status'=>'published','is_featured'=>false,'total_sales'=>89,'thumbnail_url_external'=>'https://images.unsplash.com/photo-1432888622747-4eb9a8efeb07?w=800&h=450&fit=crop'],

            // Seller 2
            ['user_id'=>$s2->id,'category_id'=>$cC->id,'name'=>'Source Code Landing Page Laravel + Tailwind','slug'=>'source-code-landing-page-laravel-tailwind','short_description'=>'Landing page modern Laravel 11 + Tailwind CSS. Dark mode, animasi, responsif.','description'=>'<p>Source code landing page modern dengan tech stack terkini.</p>','price'=>199000,'discount_price'=>149000,'file_type'=>'zip','status'=>'published','is_featured'=>true,'total_sales'=>38,'thumbnail_url_external'=>'https://images.unsplash.com/photo-1461749280684-dccba630e2f6?w=800&h=450&fit=crop'],
            ['user_id'=>$s2->id,'category_id'=>$cT->id,'name'=>'UI Kit Dashboard Admin React','slug'=>'ui-kit-dashboard-admin-react','short_description'=>'50+ komponen UI dashboard admin siap pakai, React + TypeScript + Tailwind.','description'=>'<p>UI Kit lengkap dengan <strong>50+ komponen</strong> dashboard admin premium.</p>','price'=>299000,'file_type'=>'zip','status'=>'published','is_featured'=>true,'total_sales'=>25,'thumbnail_url_external'=>'https://images.unsplash.com/photo-1551650975-87deedd944c3?w=800&h=450&fit=crop'],
            ['user_id'=>$s2->id,'category_id'=>$cC->id,'name'=>'REST API Boilerplate Node.js + Express','slug'=>'rest-api-boilerplate-nodejs-express','short_description'=>'Template REST API production-ready dengan auth JWT, rate limiting, logging.','description'=>'<p>Boilerplate REST API siap production.</p>','price'=>179000,'file_type'=>'zip','status'=>'published','is_featured'=>false,'total_sales'=>19,'thumbnail_url_external'=>'https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=800&h=450&fit=crop'],

            // Seller 3
            ['user_id'=>$s3->id,'category_id'=>$cP->id,'name'=>'Preset Lightroom Aesthetic VSCO Style','slug'=>'preset-lightroom-aesthetic-vsco-style','short_description'=>'50 preset Lightroom premium, aesthetic warm & cool tones.','description'=>'<p>Paket <strong>50 preset Lightroom</strong> premium dengan gaya aesthetic modern.</p>','price'=>79000,'discount_price'=>59000,'file_type'=>'zip','status'=>'published','is_featured'=>true,'total_sales'=>201,'thumbnail_url_external'=>'https://images.unsplash.com/photo-1542038784456-1ea8e935640e?w=800&h=450&fit=crop'],
            ['user_id'=>$s3->id,'category_id'=>$cD->id,'name'=>'Template Canva Feed Instagram Premium','slug'=>'template-canva-feed-instagram-premium','short_description'=>'30 template Canva feed Instagram aesthetic, siap pakai dan mudah dikustomisasi.','description'=>'<p>30 template Canva untuk feed Instagram yang aesthetic dan konsisten.</p>','price'=>59000,'file_type'=>'zip','status'=>'published','is_featured'=>false,'total_sales'=>87,'thumbnail_url_external'=>'https://images.unsplash.com/photo-1611162617474-5b21e879e113?w=800&h=450&fit=crop'],

            // Seller 4
            ['user_id'=>$s4->id,'category_id'=>$cK->id,'name'=>'Kursus SEO Lengkap untuk Pemula','slug'=>'kursus-seo-lengkap-untuk-pemula','short_description'=>'Belajar SEO dari nol hingga bisa ranking page 1 Google. 6+ jam video tutorial.','description'=>'<p>Kursus SEO komprehensif <strong>6+ jam</strong> untuk pemula hingga intermediate.</p>','price'=>249000,'discount_price'=>179000,'file_type'=>'zip','status'=>'published','is_featured'=>true,'total_sales'=>156,'thumbnail_url_external'=>'https://images.unsplash.com/photo-1562577309-4932fdd64cd1?w=800&h=450&fit=crop'],
            ['user_id'=>$s4->id,'category_id'=>$cE->id,'name'=>'Ebook Passive Income dari Internet','slug'=>'ebook-passive-income-dari-internet','short_description'=>'Strategi lengkap membangun passive income dari affiliate, AdSense, dan produk digital.','description'=>'<p>Ebook panduan membangun <strong>passive income</strong> dari internet secara konsisten.</p>','price'=>89000,'file_type'=>'pdf','status'=>'published','is_featured'=>false,'total_sales'=>73,'thumbnail_url_external'=>'https://images.unsplash.com/photo-1611974789855-9c2a0a7236a3?w=800&h=450&fit=crop'],
        ];

        $productModels = [];
        foreach ($products as $pd) {
            $p = Product::create($pd);
            $productModels[] = $p;
        }

        // ── Orders + PaymentLog
        $orderData = [
            [$buyers[0],$productModels[0],$s1,75000,'paid'],
            [$buyers[1],$productModels[1],$s1,49000,'paid'],
            [$buyers[2],$productModels[3],$s2,149000,'paid'],
            [$buyers[3],$productModels[6],$s3,59000,'paid'],
            [$buyers[4],$productModels[8],$s4,179000,'paid'],
            [$buyers[0],$productModels[2],$s1,149000,'paid'],
            [$buyers[1],$productModels[4],$s2,299000,'pending'],
            [$buyers[2],$productModels[7],$s3,59000,'paid'],
        ];

        $createdOrders = [];
        foreach ($orderData as $i => [$buyer,$product,$seller,$total,$status]) {
            $code = 'LAPAKDIGITAL'.str_pad($i+1,8,'0',STR_PAD_LEFT);
            $order = Order::create([
                'order_code'=>$code,'user_id'=>$buyer->id,'product_id'=>$product->id,
                'seller_id'=>$seller->id,'buyer_name'=>$buyer->name,'buyer_email'=>$buyer->email,
                'price'=>$total,'total'=>$total,'status'=>$status,
                'payment_method'=>$status==='paid'?'bank_transfer':null,
                'paid_at'=>$status==='paid'?now()->subDays(rand(1,30)):null,
                'download_token'=>Str::random(64),
                'download_limit'=>5,'download_count'=>rand(0,2),
                'download_expired_at'=>$status==='paid'?now()->addDays(rand(1,30)):now()->addDay(),
            ]);
            if ($status==='paid') {
                PaymentLog::create([
                    'order_id'=>$order->id,'transaction_status'=>'settlement',
                    'payment_type'=>'bank_transfer',
                    'raw_payload'=>['order_id'=>$code,'transaction_status'=>'settlement'],
                ]);
                $earn = $total * 0.8;
                $bal = SellerBalance::where('user_id',$seller->id)->first();
                if ($bal) {
                    $bal->increment('balance', $earn);
                    $bal->increment('total_earned', $earn);
                }
                $product->increment('total_sales');
            }
            $createdOrders[] = $order;
        }

        // ── Reviews
        $reviewTexts = [
            'Produk sangat bagus dan sesuai deskripsi! Worth it banget.',
            'Kualitas top, langsung bisa digunakan. Seller responsif.',
            'Recommended banget! File lengkap dan dokumentasi jelas.',
            'Mantap jiwa! Isinya detail banget, cocok untuk pemula.',
        ];
        foreach (array_slice($createdOrders,0,4) as $i => $order) {
            if ($order->status === 'paid') {
                ProductReview::create([
                    'product_id'=>$order->product_id,'user_id'=>$order->user_id,
                    'order_id'=>$order->id,'rating'=>rand(4,5),
                    'comment'=>$reviewTexts[$i],'is_approved'=>true,
                ]);
            }
        }

        // ── Settings
        foreach ([
            ['site_name','LapakDigital','general'],
            ['site_tagline','Platform Toko & Link Digital Personal','general'],
            ['site_email','hello@lapakdigital.com','general'],
            ['site_phone','6289514392694','general'],
            ['seller_commission','80','finance'],
            ['admin_commission','20','finance'],
            ['min_withdrawal','50000','finance'],
            ['maintenance_mode','0','general'],
            ['allow_registration','1','general'],
            ['max_links_per_store','20','limits'],
            ['max_products_per_store','50','limits'],
        ] as [$k,$v,$g]) {
            Setting::create(['key'=>$k,'value'=>$v,'group'=>$g]);
        }
    }
}
