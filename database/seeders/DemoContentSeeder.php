<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\PortfolioCategory;
use App\Models\PortfolioProject;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoContentSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [];
        foreach ([['Web Development', 'web-development'], ['Digital Marketing', 'digital-marketing'], ['Branding', 'branding']] as $index => [$name,$slug]) {
            $categories[$slug] = PortfolioCategory::query()->updateOrCreate(['slug' => $slug], ['name' => $name, 'sort_order' => $index + 1]);
        }
        $projects = [
            ['SummitPath Adventures Booking Platform', 'summitpath-adventures-booking-platform', 'web-development', 'SummitPath Adventures', 'A responsive trekking platform that simplifies trip discovery, itinerary planning, and booking enquiries.', 'portfolio/summitpath-adventures.png', ['Laravel', 'Tailwind CSS', 'SQLite'], true],
            ['Hariyo Basket Organic Search Growth', 'hariyo-basket-organic-search-growth', 'digital-marketing', 'Hariyo Basket', 'An SEO and content growth program that connects organic products with more qualified customers.', 'portfolio/hariyo-basket-seo.png', ['SEO', 'Content Strategy', 'Analytics'], true],
            ['NiloPay Digital Brand Identity', 'nilopay-digital-brand-identity', 'branding', 'NiloPay', 'A confident digital identity and mobile experience for a modern payments platform.', 'portfolio/nilopay-brand-identity.png', ['Brand Strategy', 'UI Design', 'Campaign Creative'], true],
            ['Aangan Coffee Mobile Ordering', 'aangan-coffee-mobile-ordering', 'web-development', 'Aangan Coffee', 'A warm, mobile-first ordering experience designed for convenient local pickup and delivery.', 'portfolio/aangan-coffee-ordering.png', ['Laravel', 'Responsive Design', 'Performance'], false],
        ];
        foreach ($projects as $index => [$title,$slug,$category,$client,$summary,$coverImage,$technologies,$featured]) {
            PortfolioProject::query()->updateOrCreate(['slug' => $slug], ['portfolio_category_id' => $categories[$category]->id, 'title' => $title, 'client_name' => $client, 'summary' => $summary, 'content' => '<h2>The challenge</h2><p>The client needed a focused digital experience that could support real customer tasks without unnecessary complexity.</p><h2>The approach</h2><p>We combined research, clear information architecture, responsive design, and maintainable implementation.</p><h2>The outcome</h2><p>The delivered system gives the team a reliable foundation for ongoing improvement and measurable growth.</p>', 'cover_image' => $coverImage, 'technologies' => $technologies, 'completed_at' => now()->subMonths($index + 1)->toDateString(), 'status' => 'published', 'is_featured' => $featured, 'sort_order' => $index + 1, 'meta_title' => $title.' Case Study', 'meta_description' => $summary]);
        }
        $testimonials = [
            ['Anita Shrestha', 'Marketing Director', 'Everest Organic', 'Digital Agency Ktm gave us a clear plan, communicated well, and delivered a website our team can actually maintain.'],
            ['Rajan Gurung', 'Founder', 'Himalayan Trails', 'The process was practical from the first meeting. Our new enquiry flow is faster and much easier for customers.'],
            ['Mina Karki', 'Operations Lead', 'Sajilo Finance', 'They translated a complicated brief into a clean digital experience and a brand system we can use consistently.'],
        ];
        foreach ($testimonials as $index => [$name,$role,$company,$copy]) {
            Testimonial::query()->updateOrCreate(['name' => $name, 'company' => $company], ['role' => $role, 'content' => $copy, 'rating' => 5, 'status' => 'published', 'is_featured' => true, 'sort_order' => $index + 1]);
        }
        $team = [
            ['Aarav Shrestha', 'aarav-shrestha', 'Strategy & Client Partner', 'Aarav connects business priorities with practical digital roadmaps and clear delivery decisions.', 'aarav@colorsnepal.test'],
            ['Nisha Rai', 'nisha-rai', 'Design Lead', 'Nisha creates accessible interfaces and visual systems that remain consistent across channels.', 'nisha@colorsnepal.test'],
            ['Suman Karki', 'suman-karki', 'Laravel Developer', 'Suman builds secure, maintainable Laravel applications with a focus on performance and clear ownership.', 'suman@colorsnepal.test'],
        ];
        foreach ($team as $index => [$name,$slug,$role,$bio,$email]) {
            TeamMember::query()->updateOrCreate(['slug' => $slug], ['name' => $name, 'role' => $role, 'bio' => $bio, 'email' => $email, 'status' => 'published', 'sort_order' => $index + 1]);
        }
        $author = User::query()->firstOrCreate(
            ['email' => 'content@digitalagencyktm.test'],
            ['name' => 'Digital Agency Ktm Editorial', 'password' => Hash::make(str()->random(32)), 'email_verified_at' => now(), 'is_admin' => false],
        );
        $blogCategories = [];
        foreach ([['Web & Technology', 'web-technology'], ['SEO & Growth', 'seo-growth'], ['Business Guides', 'business-guides']] as [$name,$slug]) {
            $blogCategories[$slug] = BlogCategory::query()->updateOrCreate(['slug' => $slug], ['name' => $name]);
        }
        $posts = [
            ['What Is cPanel? A Complete Guide for Business Owners', 'cpanel-complete-guide-business-owners', 'business-guides', 'Understand how cPanel simplifies website files, professional email, domains, databases, backups, and everyday hosting management.', 'banners/library/hosting-domain.png'],
            ['How to Choose the Right Hosting Plan', 'choose-the-right-hosting-plan', 'business-guides', 'Compare performance, storage, security, support, and scalability so you can choose hosting that fits your website and budget.', 'banners/library/agency-collaboration.png'],
            ['Secure Your Website With SSL Certificates', 'secure-website-with-ssl-certificates', 'web-technology', 'Learn why HTTPS matters for customer trust, browser security, search visibility, and protecting information submitted through your website.', 'banners/library/web-design.png'],
            ['Benefits of Cloud Hosting for Growing Businesses', 'cloud-hosting-benefits-growing-businesses', 'web-technology', 'Explore how cloud hosting can improve availability, flexibility, performance, and resilience as website traffic and business needs evolve.', 'banners/library/digital-marketing.png'],
            ['SEO Foundations Every Business Website Needs', 'seo-foundations-business-websites', 'seo-growth', 'Build stronger organic visibility with sound technical SEO, useful content, clear page structure, and a dependable measurement plan.', 'banners/library/seo-growth.png'],
            ['When Should You Rebuild Instead of Redesign?', 'rebuild-versus-redesign', 'web-technology', 'A practical guide to deciding whether your website needs visual improvements or deeper structural and technical changes.', 'banners/library/portfolio-projects.png'],
        ];
        foreach ($posts as $index => [$title,$slug,$category,$excerpt,$image]) {
            BlogPost::query()->updateOrCreate(['slug' => $slug], ['user_id' => $author->id, 'blog_category_id' => $blogCategories[$category]->id, 'title' => $title, 'excerpt' => $excerpt, 'featured_image' => $image, 'content' => '<h2>Start with the business need</h2><p>A useful digital decision begins with your audience, the task they need to complete, and the result your organization needs.</p><h2>Review the important factors</h2><p>Consider performance, security, usability, support, cost, technical constraints, and the people responsible for future updates.</p><h2>Choose a maintainable next step</h2><p>A focused improvement delivered well creates a stronger foundation for dependable service and sustainable digital growth.</p>', 'status' => 'published', 'published_at' => now()->subDays(($index + 1) * 5), 'meta_title' => $title, 'meta_description' => $excerpt]);
        }
    }
}
