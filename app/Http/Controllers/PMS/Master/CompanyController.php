<?php

namespace App\Http\Controllers\PMS\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TblCompany;
use Illuminate\Support\Str;
use App\Models\TblState;
use App\helper\MasterHelper;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CompanyController extends Controller
{
    public function index(Request $request){

       // Fetch company records excluding id=1
        $items = TblCompany::query()
            ->where('id', '!=', 1) // Exclude company with id 1
        
            // If search_company is provided, filter results by company_name
            ->when(!empty($request->search_company), function ($query) use ($request) {
                $query->where('company_name', 'like', '%' . $request->search_company . '%');
            })
        
            // Order results by latest ID
            ->orderBy('id', 'desc')
        
            // Paginate results with 20 per page and preserve query string in pagination links
            ->paginate(20)
            ->withQueryString();


        return view('pms.master.company.list',compact('items'));
    }

    public function form($id=null){
        $detail = TblCompany::where('id',$id)->orderBy('id', 'desc')->first();
        $states = TblState::where('status',1)->get();
        return view('pms.master.company.form',compact('states','detail'));
    }

    public function save(Request $request)
    {
        $request->validate([
            'company_name' => 'required|string|max:255',
            'company_address' => 'required',
            'state_id' => 'required',
            'gst_no' => 'required',
            'cin_no' => 'required',
            'company_email' => 'required|email',
        ]);

        try {
            $state = TblState::findOrFail($request->state_id);

            $data = [
                'company_name' => trim($request->company_name),
                'company_address' => trim($request->company_address),
                'state_id' => $state->id,
                'state_name' => $state->name,
                'state_code' => $state->state_code,
                'gst_no' => $request->gst_no,
                'cin_no' => $request->cin_no,
                'company_phone' => $request->company_phone,
                'company_email' => $request->company_email,
                'company_website' => $request->company_website,
                'add_ip' => $request->ip(),
                'add_by' => Auth::guard('admin')->user()->name,
            ];

            $company = TblCompany::updateOrCreate(
                ['id' => $request->id],
                $data
            );

            return redirect()->route('pms.company.list')->with('success', $request->id ? 'Company updated successfully!' : 'Company added successfully!');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    public function toggleStatus($id){   
        try {
            $detail = TblCompany::where(['id'=>$id])->first();
            TblCompany::where(['id'=>$id])->update(['status'=>!$detail->status]);
            return response()->json([
                'status' => true,
                'data' => '',
                'message' => 'Status updated successfully'
            ], 200);
        }
        catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => "Internal Error",
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function delete($id){   
        try {
            TblCompany::where('id', $id)->delete();
            return response()->json([
                'status' => true,
                'data' => '',
                'message' => 'Company deleted successfully'
            ], 200);
        }
        catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => "Internal Error",
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function multiDelete(Request $request)
    {
        $ids = $request->input('ids');

        if (empty($ids) || !is_array($ids)) {
            return response()->json([
                'status' => false,
                'message' => 'No company selected for deletion.'
            ], 400);
        }

        try {
            TblCompany::whereIn('id', $ids)->delete();
            return response()->json([
                'status' => true,
                'message' => 'Company(s) deleted successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Internal Error',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
