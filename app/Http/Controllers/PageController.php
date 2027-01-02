<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\BlogPost;
use App\Models\Faq;
use App\Models\GalleryItem;
use App\Models\Product;
use App\Models\Service;
use App\Models\Testimonial;
use App\Support\Programs;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;

class PageController extends Controller
{
    public function home()
    {
        $testimonials = Testimonial::published()->take(6)->get();
        // Clearly labelled sample testimonials may be shown for the client demo only while no genuine ones exist.
        $sampleTestimonials = $testimonials->isEmpty() && setting('show_sample_testimonials') === '1'
            ? Testimonial::where('is_sample', true)->orderBy('sort_order')->take(3)->get()
            : collect();

        return view('pages.home', [
            'featuredProducts' => Product::published()->where('is_featured', true)->with(['images', 'category', 'activeVariants'])
                ->orderBy('sort_order')->take(8)->get(),
            'featuredTreatments' => Service::section('panchakarma')->take(6)->get(),
            'yogaBatches' => Service::section('yoga')->get(),
            'skinConcerns' => Service::section(['skin', 'skin-hair'])->take(8)->get(),
            'testimonials' => $testimonials,
            'sampleTestimonials' => $sampleTestimonials,
            'counts' => [
                'panchakarma' => Service::section('panchakarma')->count(),
                'yoga' => Service::section('yoga')->count(),
                'skin' => Service::section(['skin', 'skin-hair', 'facility'])->count(),
                'hair' => Service::section(['hair-regain-concern', 'hair-regain-service'])->count(),
            ],
            'programs' => Programs::all(),
            'posts' => BlogPost::published()->with('category')->latest('published_at')->take(3)->get(),
            'promo' => Banner::where('placement', 'home-promo')->where('is_active', true)->orderBy('sort_order')->first(),
        ]);
    }

    public function about()
    {
        return view('pages.about');
    }

    public function doctor()
    {
        return view('pages.doctor');
    }

    public function panchabhoutik()
    {
        return view('pages.panchabhoutik', [
            'conditions' => Service::section('panchabhoutik')->get(),
            'programs' => [
                [Programs::find('weight-loss'), 'scale'],
                [Programs::find('womens-health'), 'flower-2'],
                [Programs::find('bride-and-bridegroom'), 'heart'],
            ],
            'products' => Product::forTreatments(['sections' => ['panchabhoutik']])->get(),
            'faqs' => Faq::for('panchabhoutik'),
        ]);
    }

    public function panchakarma()
    {
        return view('pages.panchakarma', [
            'therapies' => Service::section('panchakarma')->get(),
            'products' => Product::forTreatments(['sections' => ['panchakarma'], 'slugs' => ['panchakarma-treatments']])->get(),
            'faqs' => Faq::for('panchakarma'),
        ]);
    }

    public function yoga()
    {
        return view('pages.yoga', [
            'batches' => Service::section('yoga')->get(),
            'products' => Product::forTreatments(['sections' => ['yoga']])->get(),
            'faqs' => Faq::for('yoga'),
        ]);
    }

    public function program(string $program)
    {
        [$current, $others] = collect(Programs::all())->partition('slug', $program);

        return view('pages.program', [
            'program' => $current->first(),
            'otherPrograms' => $others,
            'faqs' => Faq::for("program-{$program}"),
            'programNames' => collect(Programs::all())->pluck('name', 'name')->all(),
        ]);
    }

    public function service(Service $service)
    {
        abort_unless($service->is_published, 404);
        $products = $service->products()->with(['images', 'category', 'activeVariants'])->get();
        // The product cards show the first two photos of each product.
        $photos = $products->flatMap(fn (Product $product) => $product->images->take(2)->pluck('path'))->push($service->image)->filter();

        $related = Service::section($service->section)->whereKeyNot($service->id)->get()
            ->reject(fn (Service $other): bool => $photos->contains($other->image))->take(3)->values();
        $headerPhoto = content("service.{$service->slug}.background_photo");
        $headerPhoto = $headerPhoto ?: ($service->image ? $this->serviceHeaderPhoto($service, $photos->concat($related->pluck('image'))) : null);

        return view('pages.service', compact('service', 'related', 'products', 'headerPhoto') + ['faqs' => Faq::for($service->faqSection())]);
    }

    /**
     * The section's own header photo, so that the service's photo below it is not shown twice.
     * Returns null (a plain header) when every candidate is already on the page.
     *
     * @param  SupportCollection<int, string|null>  $photos  photos already used on the page
     */
    private function serviceHeaderPhoto(Service $service, SupportCollection $photos): ?string
    {
        $page = match ($service->section) {
            'panchakarma', 'panchabhoutik', 'yoga' => $service->section,
            'skin', 'facility' => 'skinergy',
            'skin-hair' => 'skinergy.hair_treatments',
            default => 'hair_regain',
        };

        return collect(["{$page}.hero_image", "{$page}.image", 'home.contact.image'])
            ->map(fn (string $key): ?string => content($key))
            ->first(fn (?string $photo): bool => filled($photo) && ! $photos->contains($photo));
    }

    public function skinergy()
    {
        return view('pages.skinergy', [
            'skin' => Service::section('skin')->get(),
            'hair' => Service::section('skin-hair')->get(),
            'facilities' => Service::section('facility')->get(),
            'products' => Product::forTreatments(['sections' => ['skin', 'skin-hair']])->take(8)->get(),
            // Skinergy photos first, then the shared clinic areas. The page's own photo and products are shown elsewhere on it.
            'gallery' => $this->galleryWithPhotos('skinergy', ['clinic-entrance', 'clinic-reception', 'clinic-waiting-area', 'clinic-product-shelf'])
                ->where('image', '!=', content('skinergy.image'))->values(),
            'faqs' => Faq::for('skinergy'),
        ]);
    }

    public function skinergyPage(string $page)
    {
        [$title, $section, $intro] = match ($page) {
            'skin-treatments' => ['Skin Treatments', 'skin', 'Skin rejuvenation, skin brightening, acne, scars, skin ageing, and mole, skin tag and wart removal.'],
            'hair-treatments' => ['Hair Treatments', 'skin-hair', 'Treatment for hair fall, greying, alopecia areata and baldness.'],
            'facilities' => ['Advanced Facilities', 'facility', 'Classical Ayurvedic procedures alongside modern skin and hair care equipment.'],
        };

        $faqs = Faq::for('skinergy');
        if ($page === 'hair-treatments') {
            // The questions are shared with the skin pages, so the first visit is worded for hair here.
            $faqs->each(fn (Faq $faq) => $faq->answer = str_replace('skin analysis', 'hair analysis', $faq->answer));
        }

        return view('pages.skinergy-list', [
            'title' => $title, 'intro' => $intro, 'page' => $page,
            'services' => Service::section($section)->get(),
            'products' => Product::forTreatments(['sections' => [$section]])->get(),
            'faqs' => $faqs,
        ]);
    }

    public function hairRegain()
    {
        return view('pages.hair-regain', [
            'concerns' => Service::section('hair-regain-concern')->get(),
            'services' => Service::section('hair-regain-service')->get(),
            'products' => Product::forTreatments(['sections' => ['hair-regain-concern', 'hair-regain-service']])->take(8)->get(),
            'gallery' => $this->galleryWithPhotos('hair-regain', ['clinic-entrance', 'clinic-waiting-area', 'clinic-product-shelf']),
            'faqs' => Faq::for('hair-regain'),
        ]);
    }

    public function hairRegainPage(string $page)
    {
        // [title, intro, product category slugs, service sections, only these service slugs (null = whole section)]
        $pages = [
            'hair-loss-treatments' => ['Hair Loss Treatments', 'Hair Regain Clinic deals with hair loss, balding in men and women, alopecia areata and dandruff.', [], ['hair-regain-concern'], null],
            'hair-wigs' => ['Hair Wigs', "Men's and women's wigs — natural or synthetic hair, including wigs for chemotherapy and alopecia.", ['mens-hair-wigs', 'womens-hair-wigs', 'chemotherapy-wigs', 'alopecia-wigs'], ['hair-regain-service'], ['wigs-for-cancer-patients']],
            'hair-patches' => ['Hair Patches', 'Non-surgical hair patches and toppers for men and women.', ['mens-hair-patches', 'womens-hair-patches', 'hair-toppers'], ['hair-regain-service'], ['patches-toppers-for-women']],
            'hair-bonding' => ['Hair Bonding & Clipping', 'Hair bonding and hair clipping services at Hair Regain Clinic.', [], ['hair-regain-service'], ['hair-bonding', 'hair-clipping']],
            'hair-extensions' => ['Hair Extensions', 'Hair extensions at Hair Regain Clinic.', ['hair-extensions'], ['hair-regain-service'], ['hair-extensions']],
        ];
        [$title, $intro, $categories, $sections, $onlySlugs] = $pages[$page];

        return view('pages.hair-regain-list', [
            'title' => $title, 'intro' => $intro, 'page' => $page,
            'services' => $sections ? Service::section($sections)->when($onlySlugs, fn ($q) => $q->whereIn('slug', $onlySlugs))->get() : collect(),
            // Wig, patch and extension pages list their whole catalogue category; the others show the products linked to their treatments.
            'products' => $categories ? Product::published()->whereHas('category', fn ($q) => $q->whereIn('slug', $categories))
                ->with(['images', 'category', 'activeVariants'])->orderBy('sort_order')->get()
                : Product::forTreatments($onlySlugs ? ['slugs' => $onlySlugs] : ['sections' => $sections])->get(),
            // The wig questions belong on the wigs page; the other pages have their own.
            'faqs' => Faq::for(['hair-patches' => 'hair-regain-patches', 'hair-bonding' => 'hair-regain-bonding',
                'hair-extensions' => 'hair-regain-extensions', 'hair-loss-treatments' => 'hair-regain-loss'][$page] ?? 'hair-regain'),
        ]);
    }

    /**
     * Published gallery photos of one speciality, followed by the named photos.
     *
     * @param  list<string>  $photos
     * @return Collection<int, GalleryItem>
     */
    private function galleryWithPhotos(string $category, array $photos): Collection
    {
        $images = array_map(fn (string $photo): string => "images/optimized/{$photo}.webp", $photos);

        return GalleryItem::where('is_published', true)
            ->where(fn ($query) => $query->where('category', $category)->orWhereIn('image', $images))
            ->get()->sortBy(fn (GalleryItem $item): array => [$item->category === $category ? 0 : 1, $item->sort_order])->values();
    }

    public function gallery()
    {
        // Real photographs come before representative stock photos that share a position.
        $items = GalleryItem::where('is_published', true)->orderBy('sort_order')->orderBy('is_demo_image')->orderBy('id')->get();

        return view('pages.gallery', ['items' => $items, 'categories' => collect(GalleryItem::CATEGORIES)->only($items->pluck('category')->unique())]);
    }

    public function reviews()
    {
        return view('pages.reviews', ['reviews' => Testimonial::published()->get()]);
    }

    public function legal(string $page)
    {
        [$title, $key] = match ($page) {
            'privacy-policy' => ['Privacy Policy', 'legal.privacy'],
            'terms-and-conditions' => ['Terms & Conditions', 'legal.terms'],
            'shipping-policy' => ['Shipping Policy', 'legal.shipping'],
            'refund-policy' => ['Return & Refund Policy', 'legal.refund'],
        };

        return view('pages.legal', compact('title', 'key'));
    }
}
