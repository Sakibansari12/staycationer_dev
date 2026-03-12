<?php

namespace App\Http\Controllers\PMS\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\TblLocation;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Pagination\Paginator;
use App\helper\MasterHelper;
use App\Models\RuLocation;
use App\Models\TblRuLocation;
use App\Models\TblState;

use DB;

class LocationController extends Controller
{
    public function index(Request $request){
        try {
            $query = TblLocation::query();
            $query->select('tbl_location.*','tbl_states.name','tbl_states.id as state_id')->leftJoin('tbl_states','tbl_states.id','=','tbl_location.state_id');
            if ($request->filled('search_location')) {
               $query->where('tbl_location.location_name', 'like', $request->get('search_location') . '%');
            }

            $items = $query->paginate(20)->withQueryString();
            return view('pms.master.location.list',compact('items'));

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => "Internal Error",
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function form($id=null){

        $detail = TblLocation::select('tbl_location.*','tbl_states.name','tbl_states.id as state_id')->leftJoin('tbl_states','tbl_states.id','=','tbl_location.state_id')
                ->where('tbl_location.id',$id)
                ->first();

        $states = TblState::where('status',1)->get();
        $ruLocations = TblRuLocation::where('status',1)->get();
        return view('pms.master.location.form',compact('detail','states','ruLocations'));
    }

    public function save(Request $request)
    {
        
        
        $rules = [
            'state_id' => 'required',
            'location_id' => 'required',
        ];
    
        // if ($request->has('id') && $request->id) {
        //     if ($request->hasFile('image') || $request->input('remove_image') == 1) {
        //         $rules['image'] = 'required|image|max:3072';
        //     }
        // } else {
        //     $rules['image'] = 'required|image|max:3072';
        // }
        $request->validate($rules);
        

        try {
            $ruLocationDetail = TblRuLocation::findOrFail($request->location_id);

            $data = TblLocation::updateOrCreate(
                ['id' => $request->id],
                [
                    'state_id'          => $request->state_id,
                    'ru_location_id'    => $ruLocationDetail->id,
                    'location_name'     => $ruLocationDetail->name,
                    'slug_name'         => Str::slug($ruLocationDetail->name),
                    'meta_title'        => $request->meta_title ?? $ruLocationDetail->name,
                    'meta_description'  => $request->meta_description ?? $ruLocationDetail->name,
                    'meta_keyword'      => $request->meta_keywords ?? $ruLocationDetail->name,
                ]
            );
            
            if ($request->hasFile('image')) {
                $filePath = $request->file('image')->store('location', 'public');
                $data->image = basename($filePath);
                $data->save(); 
            }
            if ($request->input('remove_image') == 1) {
            if ($data->image && file_exists(public_path('storage/location/' . $data->image))) {
                unlink(public_path('storage/location/' . $data->image));
            }
            $data->image = null;  
            $data->save();
           }


            return redirect()->route('pms.location.list')
                ->with('success', $request->id ? 'Location updated successfully.' : 'Location saved successfully.');
            
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }



    public function toggleStatus($id){   
        try {
            $detail = TblLocation::where(['id'=>$id])->first();
            TblLocation::where(['id'=>$id])->update(['status'=>!$detail->status]);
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
                'trace' => $e->getTraceAsString()
            ], 500);
        }
    }

    public function ShowHometoggleStatus($id){   
        try {
            $detail = TblLocation::where(['id'=>$id])->first();
            TblLocation::where(['id'=>$id])->update(['show_on_location_page'=>!$detail->show_on_location_page]);
            return response()->json([
                'status' => true,
                'data' => '',
                'message' => 'Show home page updated successfully'
            ], 200);
        }
        catch (\Exception $e) {

            return response()->json([
                'status' => false,
                'message' => "Internal Error",
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ], 500);
        }
    }

    public function delete($id){   
        try {
            TblLocation::where('id', $id)->delete();
            return response()->json([
                'status' => true,
                'data' => '',
                'message' => 'Location deleted successfully'
            ], 200);
        }
        catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => "Internal Error",
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ], 500);
        }
    }

    public function multiDelete(Request $request)
    {
        $ids = $request->input('ids');

        if (empty($ids) || !is_array($ids)) {
            return response()->json([
                'status' => false,
                'message' => 'No location selected for deletion.'
            ], 400);
        }

        try {
            TblLocation::whereIn('id', $ids)->delete();
            return response()->json([
                'status' => true,
                'message' => 'Location(s) deleted successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Internal Error',
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ], 500);
        }
    }
}
