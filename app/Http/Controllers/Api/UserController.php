<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ProjectsData;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index($id)
    {
        $users = User::select('id', 'name', 'username', 'email', 'role','phone','address','status')->where("id", $id)->first();
        return response()->json($users);
    }
    
    public function admin()
    {
        $users = User::select('id', 'name', 'username', 'email', 'role','phone','address','status')->get();
        return response()->json($users);
    }
    
    public function admin_delete($id)
    {
        $users = User::where("id", $id)->first();
        $users->delete();
        return response()->json([
            'status' => 'success',
            'message' => 'User deleted successfully'
        ]);
    }
    
    public function save($id, Request $request)
    {
        $users = User::where("id", $id)->first();
        $users->name = $request->name;
        $users->email = $request->email;
        $users->phone = $request->phone;
        $users->address = $request->address;

        $users->save();
        return response()->json($users);
    }
    
    
    public function admin_add(Request $request)
    {
        $users = new User();
        $users->name = $request->name;
        $users->username = $request->username;
        $users->email = $request->email;
        $users->role = $request->role;
        $users->password = Hash::make($request->password);
        $users->save();
        return response()->json([
            'status' => 'success',
            'message' => 'User added successfully'
        ]);
    }
    
    public function change_pass($id, Request $request)
    {
        // array:3 [
        //     "old_password" => "test"
        //     "new_password" => "test"
        //     "confirm_password" => "test"
        //   ]
        $users = User::where("id", $id)->first();
        if ($request->new_password == $request->confirm_password) {
            if (Hash::check($request->old_password, $users->password)) {
                $users->password = Hash::make($request->new_password);
                $users->save();
                return response()->json([
                    'status' => 'success',
                    'message' => 'Password changed successfully'
                ]);
            }else{
                return response()->json([
                    'status' => 'error',
                    'message' => 'Old password is wrong'
                ]);
            }
        }else{
            return response()->json([
                'status' => 'error',
                'message' => 'New password and confirm password not match'
            ]);
        }
    }
    

    public function subcon(Request $request)
    {
        $role = $request->role;
        $projectdata = ProjectsData::where([
            'id_project' => 3,
            'deleted' => 0
        ])->get();

        $result = [];
        // convert $projectdata->data to array
        foreach ($projectdata as $key => $value) {
            $projectdata[$key]->data = json_decode($value->data, true);
            // check role if subcon
            if ($projectdata[$key]->data['role'] == $role) {
                $result[] = $projectdata[$key];
            }
        }

        return response()->json($result);
    }

    public function save_subcon(Request $request)
    {
        $system_id = $request->system_id;
        $role = $request->role;
        $data = $request->data;
        $type = $request->type;

        // update to projectdata->subcon
        $projectdata = ProjectsData::where([
            'system_id' => $system_id
        ])->first();
        if ($role == 'Subcon') {
            if (!$type) {
                $projectdata->subcon = $data;
            }else{
                $projectdata->$type = $data;
            }
        }else{
            if (!$type) {
                $projectdata->owner = $data;
            }else{
                $projectdata->$type = $data;
            }
        }
        $projectdata->save();
        
        $projectdata = ProjectsData::where([
            'id_project' => 3,
        ])->get();

        $result = [];
        // convert $projectdata->data to array
        foreach ($projectdata as $key => $value) {
            $projectdata[$key]->data = json_decode($value->data, true);
            // check role if subcon
            if ($projectdata[$key]->data['role'] == $role) {
                $result[] = $projectdata[$key];
            }
        }

        $projectdata = $result;

        if ($role == 'Subcon') {
            foreach ($projectdata as $key => $value) {
                $subcon = (json_decode($value->subcon) ? json_decode($value->subcon) : []);
                if (in_array($system_id, $subcon)) {
                    $subcon = array_diff($subcon, [$system_id]);
                    $subcon = array_values($subcon);
                    $value->subcon = $subcon;
                    $value->save();
                }
            }
    
            if ($data) {
                foreach ($data as $item) 
                {
                    $projectdata = ProjectsData::where([
                        'id' => $item,
                        'id_project' => 3,
                    ])->first();
                    if ($projectdata->subcon == null || $projectdata->subcon == '') {
                        $projectdata->subcon = [$system_id];
                    } else {
                        $new = json_decode($projectdata->subcon);
                        if (in_array($system_id, $new)) {
                            continue;
                        } else {
                            array_push($new, $system_id);
                        }
                        $projectdata->subcon = $new;
                    }
                    $projectdata->save();
                }
                die;
            }
        }else{
            foreach ($projectdata as $key => $value) {
                $owner = (json_decode($value->owner) ? json_decode($value->owner) : []);
                if (in_array($system_id, $owner)) {
                    $owner = array_diff($owner, [$system_id]);
                    $owner = array_values($owner);
                    $value->owner = $owner;
                    $value->save();
                }
            }
    
            if ($data) {
                foreach ($data as $item) 
                {
                    $projectdata = ProjectsData::where([
                        'id' => $item,
                        'id_project' => 3,
                    ])->first();
                    if ($projectdata->owner == null || $projectdata->owner == '') {
                        $projectdata->owner = [$system_id];
                    } else {
                        $new = json_decode($projectdata->owner);
                        if (in_array($system_id, $new)) {
                            continue;
                        } else {
                            array_push($new, $system_id);
                        }
                        $projectdata->owner = $new;
                    }
                    $projectdata->save();
                }
                die;
            }
        }
    }
}
