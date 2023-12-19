<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ProjectsData;
use App\Models\ProjectsTask;
use App\Models\ProjectsTaskDeclined;
use App\Models\ProjectsTaskNotifications;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $limit = $request->limit;
        $offset = $request->offset;
        $search = $request->search;
        $data = ProjectsData::where( 'id_project', $request->id );
        if ($search) {
            $data->where('data', 'like', '%'.$search.'%');
        }
        $data->limit($limit);
        $data->offset($offset);
        $data->orderBy('id', 'desc');
        $data = $data->get();
        foreach ($data as $item) {
            $item->data = json_decode($item->data);
            $item->task = ProjectsTask::where([
                'system_id' => $item->system_id,
                'status' => 'INPROGRESS'
            ])->first();
            $_task = ProjectsTask::where([
                'system_id' => $item->system_id,
                'active' => 1
            ])->get();
            $_partial = 0;
            $_all = 0;
            foreach($_task as $item2){
                if ($item2->active) {
                    $_all++;
                    if($item2['is_import'] == 1){
                        $_partial++;
                    } else if($item2['is_import'] == 0 && $item2['status']=='COMPLETED'){
                        $_partial++;
                    }
                }
            }
            $_partial = @$_partial ? $_partial : 0;
            $_all = @$_all ? $_all : 1;
            // $item->progress = $_partial;
            $item->progress = round(((100 * $_partial) / $_all));
            // decline
        }
        $total_data = ProjectsData::where( 'id_project', $request->id );
        $total_data = $total_data->count();
        return response()->json([
            'data' => $data,
            'page' => ceil($offset / $limit),
            'total' => ceil($total_data / $limit),
            'limit' => $limit,
            'all' => $total_data,
            'pending' => ProjectsData::where([
                'id_project' => $request->id,
                'status' => 'PENDING',
                'deleted' => '0'
            ])->count(),
            'completed' => ProjectsData::where([
                'id_project' => $request->id,
                'status' => 'COMPLETED',
                'deleted' => '0'
            ])->count(),
        ]);
    }
    
    public function activities(Request $request)
    {
        $system_id = $request->system_id;
        $data = ProjectsTaskNotifications::where('system_id', $system_id)->get();
        return response()->json($data);
    }

    public function detail($id)
    {
        // get ProjectData where id_project 1 & 2 
        $data = ProjectsData::where('system_id', $id)->first();
        $data->data = json_decode($data->data);
        if ($data->subcon) {
            $data->subcon = substr($data->subcon, 1, -1);
            if ($data->subcon) {
                $subcon = json_decode(ProjectsData::where('id', $data->subcon)->first()->data);
                $data->subcon = [
                    'username' => $subcon->username,
                    'fullname' => $subcon->fullname,
                ];
            }
        }
        if ($data->owner) {
            $data->owner = substr($data->owner, 1, -1);
            if ($data->owner) {
                $owner = json_decode(ProjectsData::where('id', $data->owner)->first()->data);
                $data->owner = [
                    'username' => $owner->username,
                    'fullname' => $owner->fullname,
                ];
            }
        }
        if ($data->subcon_sitac) {
            $data->subcon_sitac = substr($data->subcon_sitac, 1, -1);
            if ($data->subcon_sitac) {
                $subcon_sitac = json_decode(ProjectsData::where('id', $data->subcon_sitac)->first()->data);
                $data->subcon_sitac = [
                    'username' => $subcon_sitac->username,
                    'fullname' => $subcon_sitac->fullname,
                ];
            }
        }
        if ($data->owner_sitac) {
            $data->owner_sitac = substr($data->owner_sitac, 1, -1);
            if ($data->owner_sitac) {
                $owner_sitac = json_decode(ProjectsData::where('id', $data->owner_sitac)->first()->data);
                $data->owner_sitac = [
                    'username' => $owner_sitac->username,
                    'fullname' => $owner_sitac->fullname,
                ];
            }
        }
        if ($data->subcon_cme) {
            $data->subcon_cme = substr($data->subcon_cme, 1, -1);
            if ($data->subcon_cme) {
                $subcon_cme = json_decode(ProjectsData::where('id', $data->subcon_cme)->first()->data);
                $data->subcon_cme = [
                    'username' => $subcon_cme->username,
                    'fullname' => $subcon_cme->fullname,
                ];
            }
        }
        if ($data->owner_cme) {
            $data->owner_cme = substr($data->owner_cme, 1, -1);
            if ($data->owner_cme) {
                $owner_cme = json_decode(ProjectsData::where('id', $data->owner_cme)->first()->data);
                $data->owner_cme = [
                    'username' => $owner_cme->username,
                    'fullname' => $owner_cme->fullname,
                ];
            }
        }
        $data->task = ProjectsTask::where('system_id', $data->system_id)->get();
        foreach ($data->task as $item) {
            $item->decline = ProjectsTaskDeclined::where('task_id', $item->id)->get();
        }
        return response()->json($data);
    }

    public function accept(Request $request)
    {
        $id = $request->input('id');
        // update ProjectTask
        $task = ProjectsTask::where('id', $id)->first();
        $task->status = 'COMPLETED';
        $task->actual_date = Date('Y-m-d');
        $task->save();

        // insert to Notification
        $notif = 'Tugas "'.$task->milestone.'" telah disetujui oleh PM';
        ProjectsTaskNotifications::insert([
            'system_id' => $task->system_id,
            'task_id' => $id,
            'notification' => $notif,
            'id_user' => $request->user()->id,
            'user_assign' => $request->user()->name,
        ]);


        $ch = curl_init('https://onesignal.com/api/v1/notifications');
        $payload = json_encode([
            "app_id" => "f67af313-1f47-4c3a-ada9-c00b4a7db92c",
            "include_player_ids" => ["731efed5-f17d-4e58-866a-c1c847824f5a"],
            "data" => ["foo" => "bar"],
            "contents" => ["en" => $notif]
        ]);
        curl_setopt( $ch, CURLOPT_POSTFIELDS, $payload );
        curl_setopt( $ch, CURLOPT_HTTPHEADER, [
            'Content-Type:application/json'
        ]);
        curl_setopt( $ch, CURLOPT_RETURNTRANSFER, true );
        curl_exec($ch);
        curl_close($ch);

        $all_task = ProjectsTask::where('system_id', $task->system_id)->get();
        // calculate progress 100%
        // data = 100 / all_task
        $progress = 100 / count($all_task);
        // rounded 2 decimal
        $progress = round($progress, 2);
        // dd($progress);

        // update ProjectData Progress 
        $data = ProjectsData::where('system_id', $task->system_id)->first();
        // if $data->progress + $progress > 100
        $data->progress += $progress;
        if ($data->progress > 98) {
            $data->status = 'COMPLETED';
        }else{
            $data->status = 'PENDING';
        }
        if($data->id_project == 1){
            $data->data = json_decode($data->data);
            $data->data->gap_analysis_sitac_cme = $task->task;
            $data->data = json_encode($data->data);
        }
        $data->save();
    }
    
    public function decline(Request $request)
    {
        $id = $request->input('id');
        $reason = $request->input('reason');
        // update ProjectTask
        $task = ProjectsTask::where('id', $id)->first();
        $task->status = 'DECLINED';
        $task->decline_reason = $reason;
        $task->actual_date = null;
        $task->save();

        // insert to Notification
        $notif = 'Tugas "'.$task->milestone.'" telah ditolak dengan alasan "'. $reason .'"';
        ProjectsTaskNotifications::insert([
            'system_id' => $task->system_id,
            'task_id' => $id,
            'notification' => $notif,
            'id_user' => $request->user()->id,
            'user_assign' => $request->user()->name,
        ]);

        ProjectsTaskDeclined::insert([
            'task_id' => $id,
            'description' => $reason,
            'created_at' => Date('Y-m-d H:i:s')
        ]);

        $ch = curl_init('https://onesignal.com/api/v1/notifications');
        $payload = json_encode([
            "app_id" => "f67af313-1f47-4c3a-ada9-c00b4a7db92c",
            "include_player_ids" => ["731efed5-f17d-4e58-866a-c1c847824f5a"],
            "data" => ["foo" => "bar"],
            "contents" => ["en" => $notif]
        ]);
        curl_setopt( $ch, CURLOPT_POSTFIELDS, $payload );
        curl_setopt( $ch, CURLOPT_HTTPHEADER, [
            'Content-Type:application/json'
        ]);
        curl_setopt( $ch, CURLOPT_RETURNTRANSFER, true );
        curl_exec($ch);
        curl_close($ch);

        

        $all_task = ProjectsTask::where('system_id', $task->system_id)->get();
        // calculate progress 100%
        // data = 100 / all_task
        $progress = 100 / count($all_task);
        // rounded 2 decimal
        $progress = round($progress, 2);
        // dd($progress);

        // update ProjectData Progress 
        $data = ProjectsData::where('system_id', $task->system_id)->first();
        // if $data->progress + $progress > 100
        $data->progress -= $progress;
        if ($data->progress > 98) {
            $data->status = 'COMPLETED';
        }else{
            $data->status = 'PENDING';
        }
        $data->save();
    }

    public function update_plan(Request $request)
    {
        $date = $request->input('date');
        $id = $request->input('id');

        $task = ProjectsTask::where('id', $id)->first();
        $task->plan_date = $date;
        $task->actual_date = null;
        $task->status = 'INPROGRESS';
        $task->save();
    }
    
    public function update_task(Request $request)
    {
        $category = $request->input('category');
        $system_id = $request->input('system_id');

        $task = ProjectsTask::where('system_id', $system_id)->get();
        // update active = 0 if category not same
        foreach ($task as $item) {
            if ($category == 'cme' && $item->category == 'colocation') {
                $item->active = 0;
            }else if ($category == 'cme' && $item->category == 'cme') {
                $item->active = 1;
            }else if ($category == 'colocation' && $item->category == 'cme') {
                $item->active = 0;
            }else if ($category == 'colocation' && $item->category == 'colocation') {
                $item->active = 1;
            }
            $item->save();
        }


    }
    
    public function upload_attachment(Request $request)
    {
        $data = $request->all();
        if ($data['id_project'] == 1) {
            $data['type'] = 'tower';
        }else{
            $data['type'] = 'fiber';
        }
        $file = $request->file('file');
        // file name generate from system_id + date + file name
        $milestone = ProjectsTask::where('id', $data['task_id'])->first()->milestone;
        $filename = $milestone.'_'. $data['system_id'] . '_' .Date('YmdHis');
        // extension
        $extension = $file->getClientOriginalExtension();
        // add extension to filename
        $filename .= '.'.$extension;
        // path to /storage/projects/fiber/FIB-0001/
        $path = storage_path('projects/'.$data['type'].'/'.$data['system_id'].'/'.$milestone);
        // check if folder not exist
        if (!File::exists($path)) {
            // create folder
            File::makeDirectory($path, 0777, true, true);
        }
        $file->move($path, $filename);
        $data['file'] = $filename;
        // update to database
        $task = ProjectsTask::where('id', $data['task_id'])->first();
        $task->attachment .= $filename.',';
        $task->upload_date = Date('Y-m-d H:i:s');
        $task->save();

        
    }
}
