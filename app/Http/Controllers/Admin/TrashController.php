<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Traits\AdminActionLogger;
use Illuminate\Support\Facades\DB;
use App\Models\Banner;
use App\Models\Blog;
use App\Models\Career;
use App\Models\Faq;
use Auth;

class TrashController extends Controller
{

    // public function __construct()
    // {
    //     $this->middleware('role:super-admin')->only(['showTrash','restoreUpdate','forceDelete']);
    // }

    use AdminActionLogger;
    public function showTrash(){
        
        $banners = Banner::onlyTrashed()->get();
        $blogs = Blog::onlyTrashed()->get();
        $job_posts = Career::onlyTrashed()->get();
        $faqs = Faq::onlyTrashed()->get();
        return view('backend.system.trash.showTrash',compact('banners','blogs','job_posts','faqs'));
    }


    // public function restoreUpdate(Request $request ,$id){
    //     $restore = DB::table($request->table)->where('id', $request->id)->first();
    //     $restore->withTrashed()->find($id)->restore();
    //     toast('Blog Resored successfully.','success');
    //     return back();
    // }
    public function restoreUpdate(Request $request ,$table,$id)
    {
        try {
            if (!DB::getSchemaBuilder()->hasTable($table)) {
                return response()->json([
                    'message' => 'Table not found.',
                ], 404);
            }
            if (!DB::getSchemaBuilder()->hasColumn($table, 'deleted_at')) {
                return response()->json([
                    'message' => 'The table does not support soft deletes.',
                ], 400);
            }
            $record = DB::table($table)->where('id', $id)->whereNotNull('deleted_at')->first();

            if (!$record) {
                return response()->json([
                    'message' => 'Record not found or not deleted.',
                ], 404);
            }
            DB::table($table)
                ->where('id', $id)
                ->update(['deleted_at' => null]);
            toast('Restore successfully.','success');
            return back();
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'An error occurred.',
                'error' => $e->getMessage(),
            ], 500);
        }

        $action = 'Delete Resote';
        $details = Auth::guard('admin')->user()->first_name . ' Delete Resoted at ' . now();
        $this->logAdminAction($action, $details);
    }

    public function forceDelete(Request $request ,$table,$id){

        
        switch ($table) {
            case 'blogs':
                $model = Blog::class;
                break;
            case 'banners':
                $model = Banner::class;
                break;
            case 'careers':
                $model = Career::class;
                break;
            case 'faqs':
                $model = Faq::class;
                break;

            default:
                return back()->withErrors(['error' => 'Invalid table name.']);
        }
    
        $record = $model::withTrashed()->find($id);

        if ($record) {
            $record->forceDelete();
            toast('Deleted successfully.', 'success');
            return back();
        } else {
            toast('Not Deleted successfully.', 'danger');
            return back()->withErrors(['error' => 'Record not found.']);
        }
    
        $action = 'Permanent Delete';
        $details = Auth::guard('admin')->user()->first_name . ' Permanent Deleted at ' . now();
        $this->logAdminAction($action, $details);

    }

























}
