<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Logger;
use App\Traits\CreateSlug;
use Carbon\Carbon;
use App\Models\Admin;
use App\Models\Log;
use App\Models\Blog;
use App\Models\BlogTranslation;
use App\Models\BlogCategory;
use Illuminate\Support\Str;
use App\Traits\AdminActionLogger;
use Intervention\Image\Laravel\Facades\Image;
use Illuminate\Support\Facades\File;
use Auth;


class BlogController extends Controller
{
    use CreateSlug;
    use AdminActionLogger;

    public function __construct()
    {

        $this->middleware('permission:blog-view,admin', ['only' => ['index']]);
        $this->middleware('permission:blog-create,admin', ['only' => ['create']]);
        $this->middleware('permission:blog-edit,admin', ['only' => ['edit']]);
        $this->middleware('permission:blog-delete,admin', ['only' => ['destroy']]);
    }

    public function index()
    {
        // $now = now();
        // $get_data = Blog::where('id','7')->first();
        // $time = $get_data->published_at < $now ;

        // dd($time );
        $now = date("Y-m-d H:i:s");
        $phpnow = now();
        $get_data = Blog::orderBy('id','desc')->where('status' ,1)
        ->where('published_at' ,'<', now())
        ->get();
        $trash_data = Blog::onlyTrashed()->get();
        $draft_posts = Blog::orderBy('id','desc')->where('status' ,0)->get();
        $scheduled_data = Blog::orderBy('id','desc')->where('published_at' ,'>', now())->get();

        return view('backend.blog.blogs')->with(compact('get_data','scheduled_data','trash_data','now','phpnow','draft_posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $cats = BlogCategory::orderBy('name')->get();
        return view('backend.blog.create')->with(compact('cats'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    $data = $request->all();
    $blog = new Blog;

    /* IMAGE UPLOAD */
    if ($request->hasFile('image')) {

        $image      = $request->file('image');
        $filename   = time() . '.' . $image->getClientOriginalExtension();
        $path       = public_path('assets/images/blogs');

        // Ensure directory exists
        if (!File::exists($path)) {
            File::makeDirectory($path, 0755, true);
        }

        Image::read($image)
            ->resize(740, 390, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })
            ->save($path . '/' . $filename);

        $blog->image = $filename;
    }

    /* SLUG */
    $slug = !empty($data['slug'])
        ? $this->createSlug('blogs', $data['slug'])
        : $this->createSlug('blogs', $data['title']);

    /* PUBLISH DATE */
    $published_at = !empty($data['scheduled']) ? $data['scheduled'] : now();

    /* ADMIN */
    $admin = Auth::guard('admin')->user();

    $blog->auth_id          = $admin->id;
    $blog->title            = $data['title'];
    $blog->category         = $data['category'];
    $blog->slug             = $slug;
    $blog->views            = random_int(50, 100);
    $blog->description      = $data['description'];
    $blog->meta_title       = $data['meta_title'];
    $blog->meta_keywords    = $data['meta_keywords'];
    $blog->meta_description = $data['meta_description'];
    $blog->published_at     = $published_at;
    $blog->status           = $data['status'];

    $blog->save();

    /* TRANSLATIONS */
    $blog->translations()->create([
        'locale' => 'en',
        'title' => $request->title,
        'description' => $request->description,
    ]);

    $blog->translations()->create([
        'locale' => 'bn',
        'title' => $request->bn_title,
        'description' => $request->bn_description,
    ]);

    /* LOG */
    $this->logAdminAction(
        'Blog Created',
        $admin->first_name . ' created a blog at ' . now()
    );

    toast('New Blog Created successfully.', 'success');
    return redirect()->route('blog.index');
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $cats = BlogCategory::orderBy('name')->get();
        $data = Blog::find($id);
        return view('backend.blog.editBlog',compact('data','cats'));
    }

    /**
     * Update the specified resource in storage.
     */


    public function update_old(Request $request, string $id)
    {
        $blog = Blog::findOrFail($id);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $oldPath = public_path('assets/images/blogs/' . $blog->image);
            if (file_exists($oldPath) && !is_dir($oldPath)) {
                unlink($oldPath);
            }

            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();

            $img = Image::read($image->getRealPath());
            $img->resize(740, 390, function ($constraint) {
                $constraint->aspectRatio();
            })->save(public_path('assets/images/blogs/' . $imageName));
        }else{
            $imageName = $data['currentimage'] ?? $blog->image;
        }


        $published = !empty($data['scheduled']) ? $data['scheduled'] : null;

        Blog::where('id',$id)->update([
            'title'             => $data['title'],
            'description'       => $data['description'],
            'image'             => $imageName,
            'published_at'      => $published,
            'category'          => $data['category'],
            'featured'          => $data['featured'],
            'meta_title'        => $data['meta_title'],
            'meta_keywords'     => $data['meta_keywords'],
            'meta_description'  => $data['meta_description'],
            'status'            => $data['status']
        ]);




        $action = 'Blog Updated';
        $details = Auth::guard('admin')->user()->first_name . 
            ' updated blog id=' . $id . ' at ' . now();
        $this->logAdminAction($action, $details);

        toast('Blog Updated successfully.', 'success');
        return redirect()->route('blog.index');
    }

    public function update(Request $request, string $id)
    {
        $blog = Blog::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->all();
        $imageName = $blog->image; // keep old image by default

        if ($request->hasFile('image')) {

            $path = public_path('assets/images/blogs');

            // delete old image if exists
            if (!empty($blog->image)) {
                $oldImage = $path . '/' . $blog->image;
                if (File::exists($oldImage)) {
                    File::delete($oldImage);
                }
            }

            // create directory if not exists
            if (!File::exists($path)) {
                File::makeDirectory($path, 0755, true);
            }

            $image      = $request->file('image');
            $imageName  = time() . '.' . $image->getClientOriginalExtension();

            Image::read($image)
                ->resize(740, 390, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                })
                ->save($path . '/' . $imageName);
        }

        $published_at = $data['scheduled'] ?? $blog->published_at;

        $slug = !empty($data['slug'])
            ? $this->createSlug('blogs', $data['slug'], $blog->id)
            : $blog->slug;

        $blog->update([
            'title'             => $data['title'],
            'description'       => $data['description'],
            'slug'              => $slug,
            'image'             => $imageName,
            'published_at'      => $published_at,
            'category'          => $data['category'],
            'featured'          => $data['featured'] ?? 0,
            'meta_title'        => $data['meta_title'],
            'meta_keywords'     => $data['meta_keywords'],
            'meta_description'  => $data['meta_description'],
            'status'            => $data['status'],
        ]);

        $blog->translations()->updateOrCreate(
            ['locale' => 'en'],
            [
                'title' => $request->title,
                'description' => $request->description,
            ]
        );

        $blog->translations()->updateOrCreate(
            ['locale' => 'bn'],
            [
                'title' => $request->bn_title,
                'description' => $request->bn_description,
            ]
        );

        toast('Blog updated successfully.', 'success');
        return redirect()->route('blog.index');
    }

        

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Blog::where('id',$id)->delete();

        $action = 'Blog deleted';
        $details = Auth::guard('admin')->user()->first_name . ' Blog deleted blog id= ' . $id . ' at ' . now();
        $this->logAdminAction($action, $details);
        
        toast('Blog deleted successfully.','success');
        return redirect()->route('blog.index');
    }
}
