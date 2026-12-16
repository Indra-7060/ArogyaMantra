<?php

namespace App\Http\Controllers\Admin;

use App\Models\AppointmentEnquiry;
use App\Models\Banner;
use App\Models\BlogPost;
use App\Models\ContactEnquiry;
use App\Models\ContentBlock;
use App\Models\Coupon;
use App\Models\Faq;
use App\Models\GalleryItem;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Models\WigEnquiry;
use Illuminate\Http\Request;

class DashboardController extends AdminController
{
    public const LOW_STOCK = 5;

    public function index(Request $request)
    {
        $user = $request->user();
        $can = fn (string $m) => $user->canAccess($m);
        $kpis = [];

        if ($can('orders')) {
            $monthStart = now()->startOfMonth();
            $kpis[] = ['label' => 'Orders today', 'value' => Order::whereDate('created_at', today())->count(), 'icon' => 'shopping-cart', 'url' => route('admin.orders.index', ['from' => today()->toDateString()])];
            $kpis[] = ['label' => 'Orders this month', 'value' => Order::where('created_at', '>=', $monthStart)->count(), 'icon' => 'receipt', 'url' => route('admin.orders.index', ['from' => $monthStart->toDateString()])];
            $kpis[] = ['label' => 'Revenue this month', 'value' => money(Order::where('created_at', '>=', $monthStart)->where('status', '!=', 'cancelled')->sum('grand_total')), 'icon' => 'wallet', 'hint' => 'Excludes cancelled orders', 'url' => null];
            $kpis[] = ['label' => 'Pending orders', 'value' => Order::where('status', 'pending')->count(), 'icon' => 'clock', 'url' => route('admin.orders.index', ['status' => 'pending']), 'alert' => true];
        }
        if ($can('enquiries')) {
            $kpis[] = ['label' => 'New appointment requests', 'value' => AppointmentEnquiry::where('status', 'new')->count(), 'icon' => 'calendar', 'url' => route('admin.enquiries.index', ['appointments', 'status' => 'new']), 'alert' => true];
            $kpis[] = ['label' => 'New wig enquiries', 'value' => WigEnquiry::where('status', 'new')->count(), 'icon' => 'scissors', 'url' => route('admin.enquiries.index', ['wigs', 'status' => 'new']), 'alert' => true];
            $kpis[] = ['label' => 'New contact messages', 'value' => ContactEnquiry::where('status', 'new')->count(), 'icon' => 'mail', 'url' => route('admin.enquiries.index', ['contacts', 'status' => 'new']), 'alert' => true];
        }
        if ($can('products')) {
            $lowProducts = Product::where('manage_stock', true)->where('status', '!=', 'archived')
                ->whereDoesntHave('variants')->where('stock_quantity', '<=', self::LOW_STOCK)->count();
            $lowVariants = ProductVariant::where('is_active', true)->where('stock_quantity', '<=', self::LOW_STOCK)
                ->whereHas('product', fn ($q) => $q->where('manage_stock', true)->where('status', '!=', 'archived'))->count();
            $kpis[] = ['label' => 'Low-stock items (≤ '.self::LOW_STOCK.')', 'value' => $lowProducts + $lowVariants, 'icon' => 'alert-triangle', 'hint' => 'Products and variants', 'url' => route('admin.products.index', ['stock' => 'low']), 'alert' => true];
            $kpis[] = ['label' => 'Published products', 'value' => Product::where('status', 'published')->count(), 'icon' => 'package', 'url' => route('admin.products.index', ['status' => 'published'])];
        }

        $recentOrders = $can('orders') ? Order::withCount('items')->latest()->limit(8)->get() : collect();

        $recentEnquiries = collect();
        if ($can('enquiries')) {
            $recentEnquiries = collect()
                ->concat(AppointmentEnquiry::latest()->limit(6)->get()->map(fn ($e) => ['type' => 'appointments', 'kind' => 'Appointment', 'model' => $e, 'name' => $e->patient_name, 'statuses' => AppointmentEnquiry::STATUSES]))
                ->concat(WigEnquiry::latest()->limit(6)->get()->map(fn ($e) => ['type' => 'wigs', 'kind' => 'Wig enquiry', 'model' => $e, 'name' => $e->name, 'statuses' => WigEnquiry::STATUSES]))
                ->concat(ContactEnquiry::latest()->limit(6)->get()->map(fn ($e) => ['type' => 'contacts', 'kind' => 'Contact', 'model' => $e, 'name' => $e->name, 'statuses' => ContactEnquiry::STATUSES]))
                ->sortByDesc(fn ($row) => $row['model']->created_at)
                ->take(8)
                ->values();
        }

        // Dummy/sample data that the client still needs to replace before launch.
        $sample = collect([
            ['module' => 'products', 'label' => 'Sample products', 'count' => fn () => Product::where('is_sample', true)->count(), 'url' => fn () => route('admin.products.index', ['sample' => 1]), 'hint' => 'Placeholder prices, stock and descriptions'],
            ['module' => 'services', 'label' => 'Treatments pending doctor review', 'count' => fn () => Service::where('needs_review', true)->count(), 'url' => fn () => route('admin.services.index', ['needs_review' => 1]), 'hint' => 'Clinical copy awaiting approval'],
            ['module' => 'content', 'label' => 'Website content pending approval', 'count' => fn () => ContentBlock::where('is_pending', true)->count(), 'url' => fn () => route('admin.content.index', ['pending' => 1]), 'hint' => 'Text blocks marked "Pending client approval"'],
            ['module' => 'settings', 'label' => 'Settings pending confirmation', 'count' => fn () => Setting::where('is_pending', true)->count(), 'url' => fn () => route('admin.settings.index', ['pending' => 1]), 'hint' => 'Phone, address, shipping fees, etc.'],
            ['module' => 'blog', 'label' => 'Sample blog posts', 'count' => fn () => BlogPost::where('is_sample', true)->count(), 'url' => fn () => route('admin.blog.index', ['sample' => 1]), 'hint' => 'Demo articles'],
            ['module' => 'testimonials', 'label' => 'Sample testimonials', 'count' => fn () => Testimonial::where('is_sample', true)->count(), 'url' => fn () => route('admin.testimonials.index', ['sample' => 1]), 'hint' => 'Never shown publicly'],
            ['module' => 'faqs', 'label' => 'Sample FAQs', 'count' => fn () => Faq::where('is_sample', true)->count(), 'url' => fn () => route('admin.faqs.index', ['sample' => 1]), 'hint' => 'Answers to confirm'],
            ['module' => 'coupons', 'label' => 'Sample coupons', 'count' => fn () => Coupon::where('is_sample', true)->count(), 'url' => fn () => route('admin.coupons.index', ['sample' => 1]), 'hint' => 'Demo discount codes'],
        ])->filter(fn ($row) => $can($row['module']))
            ->map(fn ($row) => ['label' => $row['label'], 'hint' => $row['hint'], 'count' => ($row['count'])(), 'url' => ($row['url'])()])
            ->values();

        // Temporary royalty-free demo photos (is_demo_image) that still need a real photograph.
        $hasImage = fn (string $column) => fn ($q) => $q->whereNotNull($column)->where($column, '!=', '');
        $demoImages = collect([
            ['module' => 'products', 'label' => 'Product photos', 'icon' => 'package', 'count' => fn () => ProductImage::where('is_demo_image', true)->whereHas('product')->count(), 'url' => fn () => route('admin.products.index', ['image' => 'demo'])],
            ['module' => 'services', 'label' => 'Treatments & services', 'icon' => 'leaf', 'count' => fn () => Service::where('is_demo_image', true)->where($hasImage('image'))->count(), 'url' => fn () => route('admin.services.index', ['image' => 'demo'])],
            ['module' => 'gallery', 'label' => 'Gallery', 'icon' => 'image', 'count' => fn () => GalleryItem::where('is_demo_image', true)->where($hasImage('image'))->count(), 'url' => fn () => route('admin.gallery.index', ['image' => 'demo'])],
            ['module' => 'banners', 'label' => 'Banners', 'icon' => 'megaphone', 'count' => fn () => Banner::where('is_demo_image', true)->where($hasImage('image'))->count(), 'url' => fn () => route('admin.banners.index', ['image' => 'demo'])],
            ['module' => 'blog', 'label' => 'Blog featured images', 'icon' => 'book-open', 'count' => fn () => BlogPost::where('is_demo_image', true)->where($hasImage('featured_image'))->count(), 'url' => fn () => route('admin.blog.index', ['image' => 'demo'])],
            ['module' => 'categories', 'label' => 'Shop categories', 'icon' => 'tag', 'count' => fn () => ProductCategory::where('is_demo_image', true)->where($hasImage('image'))->count(), 'url' => fn () => route('admin.categories.index', ['image' => 'demo'])],
            ['module' => 'content', 'label' => 'Website content images', 'icon' => 'file-text', 'count' => fn () => ContentBlock::where('type', 'image')->where('is_demo_image', true)->count(), 'url' => fn () => route('admin.content.index', ['image' => 'demo'])],
        ])->filter(fn ($row) => $can($row['module']))
            ->map(fn ($row) => ['label' => $row['label'], 'icon' => $row['icon'], 'count' => ($row['count'])(), 'url' => ($row['url'])()])
            ->values();

        return view('admin.dashboard', compact('kpis', 'recentOrders', 'recentEnquiries', 'sample', 'demoImages'));
    }
}
