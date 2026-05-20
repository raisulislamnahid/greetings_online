<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Route;
use App\Models\Branch;
use App\Models\Product;
use App\Models\Blog;
use App\Models\Faq;
use App\Models\PackageCategory;
use Str;

class SitemapController extends Controller
{
    public function sitemap(){
        $urls = [
            url('/'),
            url('/about'),
            url('/contact'),
            url('/board-of-director'),
            // url('/team-members'),
            // url('/organogram'),
            url('/a-message-from-our-chairman'),
            url('/products'),
            // url('/service/data-connectivity'),
            // url('/service/hosting'),
            // url('/service/network-solutions'),
            url('/branches'),
            url('/customer/login'),
            url('/customer/selfcare-login'),
            url('/blogs'),
            url('/career'),
            url('/frequently-asked-questions'),
        ];
    
        // Add dynamic URLs
        // $branches = Branch::all();
        // foreach ($branches as $branche) {
        //     $slug = Str::slug($branche->company_name);
        //     $urls[] = url("/branche-view/{$branche->erp_id}?{$slug}");
        // }
        
        $products = Product::all();
        foreach ($products as $product) {

            $urls[] = url("/view/{$product->slug}");
        }
        
        $blogs = Blog::all();
        foreach ($blogs as $blog) {

            $urls[] = url("/read/{$blog->slug}");
        }

        $packages = PackageCategory::all();
        foreach ($packages as $package) {

            $urls[] = url("/package/{$package->slug}");
        }        
        $faqs = Faq::all();
        foreach ($faqs as $faq) {

            $urls[] = url("/answer/{$faq->slug}");
        }

        $content = view('fontend.sitemap', compact('urls'))->render();
    
        return Response::make($content, 200, [
            'Content-Type' => 'application/xml'
        ]);
    }
}
