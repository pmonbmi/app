<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ProjectsData;
use App\Models\User;
use Illuminate\Http\Request;

class StorageController extends Controller
{
    public function get_data(Request $request)
    {
        $system_id = $request->get('system_id');
        $type = $request->get('type');
        $task = $request->get('task');
        $file = $request->get('file');
        $download = storage_path("projects/$type/$system_id/$task/$file");
        if (!file_exists($download)) {
            return response()->json([
                'status' => 'error',
                'message' => 'File not found'
            ], 404);
        }
        // preview 
        if ($request->get('preview')) {
            $file = file_get_contents($download);
            // show image preview
            if (in_array(pathinfo($download, PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png', 'gif'])) {
                return response($file)->header('Content-Type', 'image/jpeg');
            }
        }
        return response()->download($download);
    }

    // list projects
    public function projects(Request $request)
    {
        if ($request->id == 1) {
            $folder = 'tower';
        } else {
            $folder = 'fiber';
        }
        // get path from /storage/projects
        $path = storage_path("projects/$folder");
        $projects = [];
        // get all projects
        foreach (glob($path . '/*', GLOB_ONLYDIR) as $dir) {
            $_project = ProjectsData::where('system_id', basename($dir))->first();
            if($_project){
                $data = json_decode($_project->data);
                $projects[] = [
                    'system_id' => basename($dir),
                    'name' => $data->site_name ? $data->site_name : '',
                ];
            }
        }

        // get sub dir
        foreach ($projects as $key => $project) {
            $projects[$key] = [
                'name' => $project['name'],
                'sub' => []
            ];
            foreach (glob($path . '/' . $project['system_id'] . '/*', GLOB_ONLYDIR) as $dir) {
                $projects[$key]['sub'][] = basename($dir);
            }
        }

        return response()->json([
            'status' => 'success',
            'data' => $projects
        ]);
    }

    public function detail_task(Request $request)
    {
        if ($request->id == 1) {
            $folder = 'tower';
        } else {
            $folder = 'fiber';
        }
        // get path from /storage/projects
        $path = storage_path("projects/$folder/$request->system_id/$request->task");
        $projects = [];
        // get all file from this path
        foreach (glob($path . '/*') as $dir) {
            $projects[] = [
                'name' => basename($dir),
                'size' => filesize($dir),
                'type' => mime_content_type($dir),
                'date' => date('Y-m-d H:i:s', filemtime($dir))
            ];
        }

        return response()->json([
            'status' => 'success',
            'data' => $projects
        ]);
    }
    function info()
    {
        $disktotal = disk_total_space('/'); //DISK usage
        $disktotalsize = $disktotal / 1073741824;

        $diskfree  = disk_free_space('/');
        $used = $disktotal - $diskfree;

        $diskusedize = $used / 1073741824;
        $diskuse1   = round(100 - (($diskusedize / $disktotalsize) * 100));
        $diskuse = round(100 - ($diskuse1)) . '%';

        return response()->json([
            'status' => 'success',
            'data' => [
                'diskuse' => $diskuse,
                'disktotalsize' => $disktotalsize,
                'diskusedize' => $diskusedize,
                'diskuse1' => $diskuse1,
                'disktotal' => $disktotal,
                'diskfree' => $diskfree,
                'used' => $used
            ]
        ]);
    }
}
