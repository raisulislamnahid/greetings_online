<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Traits\CreateSlug;
use App\Models\Admin;
use Illuminate\Support\Str;
use App\Models\FaqTranslation;
use App\Models\FaqCategory;
use App\Traits\AdminActionLogger;
use App\Models\Faq;
Use Alert;
use Auth;


class FaqController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    use CreateSlug;
    use AdminActionLogger;
    public function __construct()
    {

        $this->middleware('permission:faq-view,admin', ['only' => ['index']]);
        $this->middleware('permission:faq-create,admin', ['only' => ['create']]);
        $this->middleware('permission:faq-edit,admin', ['only' => ['edit']]);
        $this->middleware('permission:faq-delete,admin', ['only' => ['destroy']]);
    }

    public function index()
    {
        $get_data = Faq::orderBy('id','desc')->get();
        return view('backend.faq.list')->with(compact('get_data'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $cats = FaqCategory::orderBy('name')->get();
        return view('backend.faq.create')->with(compact('cats'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {   
        $validatedData = $request->validate([

            'answer' => 'required',

        ], [

            'answer.required' => 'answer field is required.',

        ]);
        if ($request->isMethod('post')) {
            $data = $request->all();

            $faq = new Faq;
            if(!empty($data['slug'])){
                $slug = $this->createSlug('faqs', $data['slug']);
            }else{
                $slug = $this->createSlug('faqs', $data['question']);
            }
            $faq->question              = $data['question'];
            $faq->slug                  = $slug;
            $faq->category_id           = $data['category_id'];
            $faq->answer                = $data['answer'];
            $faq->save();
            // Store English translation
            $faq->translations()->create([
                'locale' => 'en',
                'title' => $request->question,
                'description' => $request->answer,
            ]);

            // Store Bangla translation
            $faq->translations()->create([
                'locale' => 'bn',
                'title' => $request->bn_question,
                'description' => $request->bn_answer,
            ]);
            $action = 'FAQ Created';
            $details = Auth::guard('admin')->user()->first_name . ' FAQ Created at ' . now();
            $this->logAdminAction($action, $details);

            toast('Question added successfully.','success');
            return redirect()->route('faq.index')->with('success', 'Question added successfully.');

        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data = Faq::find($id);
        $cats = FaqCategory::orderBy('name')->get();
        return view('backend.faq.faqedit')->with(compact('data','cats'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

            $data = $request->all();
            if(!empty($data['status'])){
                $status = 1;
            }else{
                $status = 0;
            }
            Faq::where('id',$id)->update([
                'question'  => $data['question'],
                'answer'  => $data['answer'],
                'category_id'  => $data['category_id'],
                'status'  => $status
            ]);

            $action = 'FAQ Updated';
            $details = Auth::guard('admin')->user()->first_name . ' FAQ Updated at ' . now();
            $this->logAdminAction($action, $details);

            toast('Question Updated successfully.','success');
            return redirect()->route('faq.index')->with('success', 'Question Updated successfully.');


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Faq::where('id',$id)->delete();

        $action = 'FAQ Deleted';
        $details = Auth::guard('admin')->user()->first_name . ' FAQ Deleted at ' . now();
        $this->logAdminAction($action, $details);

        toast('Question deleted successfully.','success');
        return redirect()->route('faq.index');
    }
}
