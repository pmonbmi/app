<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ProjectsColumn;
use App\Models\ProjectsColumnsTemplate;
use App\Models\ProjectsData;
use App\Models\ProjectsTask;
use App\Models\ProjectsTaskNotifications;
use App\Models\ProjectsTaskName;
use App\Models\SubconUser;
use App\Models\User;
use App\Models\ProjectsLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class DashboardController extends Controller
{
    // get form data where form_id
    public function index($id_user, $role)
    {
        // error reporting
        // ini_set('display_errors', 1);
        // memmory limit
        // summary all projects
        $_summary_projects = ProjectsData::where('id_project', '!=', '3')->get();
        $summary_projects = [];
        $all_todo = [];
        $all_notifications = [];
        foreach ($_summary_projects as $item) {
            $item->data = json_decode($item->data);
            if ($item->id_project == 2) {
                $item->owner = json_decode($item->owner);
                $item->subcon = json_decode($item->subcon);
                if ($role == 'subcon') {
                    if ($item->subcon == null) {
                        continue;
                    }
                    foreach ($item->subcon as $key => $value) {
                        if ($value == $id_user) {
                            $summary_projects[] = $item;
                            $all_todo = array_merge($all_todo, ProjectsTask::where('system_id', $item->system_id)
                                ->where('status', '!=', 'COMPLETED')
                                ->get()->toArray());
                            $all_notifications = array_merge($all_notifications, ProjectsTaskNotifications::where('system_id', $item->system_id)->get()->toArray());
                        }
                    }
                } else if ($role == 'owner') {
                    if ($item->owner == null) {
                        continue;
                    }
                    foreach ($item->owner as $key => $value) {
                        if ($value == $id_user) {
                            $summary_projects[] = $item;
                            $all_todo = array_merge($all_todo, ProjectsTask::where('system_id', $item->system_id)
                                ->where('status', '!=', 'COMPLETED')
                                ->get()->toArray());
                            $all_notifications = array_merge($all_notifications, ProjectsTaskNotifications::where('system_id', $item->system_id)->get()->toArray());
                        }
                    }
                }
            } else if ($item->id_project == 1) {
                $found = false;
                if ($role == 'subcon') {
                    $item->subcon_cme = json_decode($item->subcon_cme);
                    if ($item->subcon_cme != null) {
                        foreach ($item->subcon_cme as $key => $value) {
                            if ($value == $id_user) {
                                $item->category = 'cme';
                                $summary_projects[] = $item;
                                $all_todo = array_merge($all_todo, ProjectsTask::where('system_id', $item->system_id)
                                    ->where('status', '!=', 'COMPLETED')
                                    ->where('category', 'cme')
                                    ->get()->toArray());
                                // check if all_todo is 0
                                if (count($all_todo) == 0) {
                                    $all_todo = array_merge($all_todo, ProjectsTask::where('system_id', $item->system_id)
                                        ->where('status', '!=', 'COMPLETED')
                                        ->where('category', 'colocation')
                                        ->get()->toArray());
                                }
                                $all_notifications = array_merge($all_notifications, ProjectsTaskNotifications::where('system_id', $item->system_id)->get()->toArray());
                                $found = true;
                            }
                        }
                    }
                    if ($found == true) {
                        continue;
                    }
                    $item->subcon_sitac = json_decode($item->subcon_sitac);
                    if ($item->subcon_sitac != null) {
                        foreach ($item->subcon_sitac as $key => $value) {
                            if ($value == $id_user) {
                                $item->category = 'sitac';
                                $summary_projects[] = $item;
                                $all_todo = array_merge($all_todo, ProjectsTask::where('system_id', $item->system_id)
                                    ->where('status', '!=', 'COMPLETED')
                                    ->where('category', 'sitac')
                                    ->get()->toArray());
                                $all_notifications = array_merge($all_notifications, ProjectsTaskNotifications::where('system_id', $item->system_id)->get()->toArray());
                                $found = true;
                            }
                        }
                    }
                    if ($found == true) {
                        continue;
                    }
                    $item->subcon_colo = json_decode($item->subcon_colo);
                    if ($item->subcon_colo != null) {
                        foreach ($item->subcon_colo as $key => $value) {
                            if ($value == $id_user) {
                                $item->category = 'colocation';
                                $summary_projects[] = $item;
                                $all_todo = array_merge($all_todo, ProjectsTask::where('system_id', $item->system_id)
                                    ->where('status', '!=', 'COMPLETED')
                                    ->where('category', 'colocation')
                                    ->get()->toArray());
                                $all_notifications = array_merge($all_notifications, ProjectsTaskNotifications::where('system_id', $item->system_id)->get()->toArray());
                                $found = true;
                            }
                        }
                    }
                } else if ($role == 'owner') {
                    $item->owner_cme = json_decode($item->owner_cme);
                    if ($item->owner_cme != null) {
                        foreach ($item->owner_cme as $key => $value) {
                            if ($value == $id_user) {
                                $item->category = 'cme';
                                $summary_projects[] = $item;
                                $all_todo = array_merge($all_todo, ProjectsTask::where('system_id', $item->system_id)
                                    ->where('status', '!=', 'COMPLETED')
                                    ->get()->toArray());
                                $all_notifications = array_merge($all_notifications, ProjectsTaskNotifications::where('system_id', $item->system_id)->get()->toArray());
                                $found = true;
                            }
                        }
                    }
                    if ($found == true) {
                        continue;
                    }
                    $item->owner_sitac = json_decode($item->owner_sitac);
                    if ($item->owner_sitac != null) {
                        foreach ($item->owner_sitac as $key => $value) {
                            if ($value == $id_user) {
                                $item->category = 'sitac';
                                $summary_projects[] = $item;
                                $all_todo = array_merge($all_todo, ProjectsTask::where('system_id', $item->system_id)
                                    ->where('status', '!=', 'COMPLETED')
                                    ->get()->toArray());
                                $all_notifications = array_merge($all_notifications, ProjectsTaskNotifications::where('system_id', $item->system_id)->get()->toArray());
                                $found = true;
                            }
                        }
                    }
                    if ($found == true) {
                        continue;
                    }
                    $item->owner_colo = json_decode($item->owner_colo);
                    if ($item->owner_colo != null) {
                        foreach ($item->owner_colo as $key => $value) {
                            if ($value == $id_user) {
                                $item->category = 'coloation';
                                $summary_projects[] = $item;
                                $all_todo = array_merge($all_todo, ProjectsTask::where('system_id', $item->system_id)
                                    ->where('status', '!=', 'COMPLETED')
                                    ->get()->toArray());
                                $all_notifications = array_merge($all_notifications, ProjectsTaskNotifications::where('system_id', $item->system_id)->get()->toArray());
                                $found = true;
                            }
                        }
                    }
                }
            }
        }


        // all_notifications limit 3 array last
        $all_notifications = array_slice($all_notifications, -3);
        // order by created_at
        usort($all_notifications, function ($a, $b) {
            return $b['created_at'] <=> $a['created_at'];
        });

        // remove status COMPLETED from all_todo


        // convert to single array

        return response()->json([
            'status' => true,
            'message' => 'success',
            'data' => [
                'projects' => $summary_projects,
                'todos' => $all_todo,
                'notifications' => $all_notifications,
            ]
        ]);
    }

    public function get_projects($id_user, $role)
    {
        // summary all projects
        $_summary_projects = ProjectsData::where('id_project', '!=', '3')->get();
        $projects = [];
        $all_todo = [];
        $all_notifications = [];
        foreach ($_summary_projects as $item) {
            $item->data = json_decode($item->data);
            if ($item->id_project == 2) {
                $item->owner = json_decode($item->owner);
                $item->subcon = json_decode($item->subcon);
                if ($role == 'subcon') {
                    if ($item->subcon == null) {
                        continue;
                    }
                    foreach ($item->subcon as $key => $value) {
                        if ($value == $id_user) {
                            $item->milestone = ProjectsTask::where([
                                'system_id' => $item->system_id,
                                'status' => 'INPROGRESS'
                            ])->first();
                            if ($item->milestone != null) {
                                $item->milestone = $item->milestone->milestone;
                            }
                            $projects[] = $item;
                        }
                    }
                } else if ($role == 'owner') {
                    if ($item->owner == null) {
                        continue;
                    }
                    foreach ($item->owner as $key => $value) {
                        if ($value == $id_user) {
                            $item->milestone = ProjectsTask::where([
                                'system_id' => $item->system_id,
                                'status' => 'INPROGRESS'
                            ])->first();
                            if ($item->milestone != null) {
                                $item->milestone = $item->milestone->milestone;
                            }
                            $projects[] = $item;
                        }
                    }
                }
            } else if ($item->id_project == 1) {
                $found = false;
                if ($role == 'subcon') {
                    $item->subcon_cme = json_decode($item->subcon_cme);
                    if ($item->subcon_cme != null) {
                        foreach ($item->subcon_cme as $key => $value) {
                            if ($value == $id_user) {
                                $item->category = 'cme';
                                $item->milestone = ProjectsTask::where([
                                    'system_id' => $item->system_id,
                                    'status' => 'INPROGRESS',
                                    'category' => 'cme'
                                ])->first();
                                if ($item->milestone != null) {
                                    $item->milestone = $item->milestone->milestone;
                                }
                                $projects[] = $item;
                                $found = true;
                            }
                        }
                    }
                    if ($found == true) {
                        continue;
                    }
                    $item->subcon_sitac = json_decode($item->subcon_sitac);
                    if ($item->subcon_sitac != null) {
                        foreach ($item->subcon_sitac as $key => $value) {
                            if ($value == $id_user) {
                                $item->category = 'sitac';
                                $item->milestone = ProjectsTask::where([
                                    'system_id' => $item->system_id,
                                    'status' => 'INPROGRESS',
                                    'category' => 'sitac'
                                ])->first();
                                if ($item->milestone != null) {
                                    $item->milestone = $item->milestone->milestone;
                                }
                                $projects[] = $item;
                                $found = true;
                            }
                        }
                    }
                    if ($found == true) {
                        continue;
                    }
                    $item->subcon_colo = json_decode($item->subcon_colo);
                    if ($item->subcon_colo != null) {
                        foreach ($item->subcon_colo as $key => $value) {
                            if ($value == $id_user) {
                                $item->category = 'colocation';
                                $item->milestone = ProjectsTask::where([
                                    'system_id' => $item->system_id,
                                    'status' => 'INPROGRESS',
                                    'category' => 'colocation'
                                ])->first();
                                if ($item->milestone != null) {
                                    $item->milestone = $item->milestone->milestone;
                                }
                                $projects[] = $item;
                                $found = true;
                            }
                        }
                    }
                } else if ($role == 'owner') {
                    $item->owner_cme = json_decode($item->owner_cme);
                    if ($item->owner_cme != null) {

                        foreach ($item->owner_cme as $key => $value) {
                            if ($value == $id_user) {
                                $item->category = 'cme';
                                $item->milestone = ProjectsTask::where([
                                    'system_id' => $item->system_id,
                                    'status' => 'INPROGRESS',
                                    'category' => 'cme'
                                ])->first();
                                if ($item->milestone != null) {
                                    $item->milestone = $item->milestone->milestone;
                                }
                                $projects[] = $item;
                                $found = true;
                            }
                        }
                    }
                    if ($found == true) {
                        continue;
                    }
                    $item->owner_sitac = json_decode($item->owner_sitac);
                    if ($item->owner_sitac != null) {
                        foreach ($item->owner_sitac as $key => $value) {
                            if ($value == $id_user) {
                                $item->category = 'sitac';
                                $item->milestone = ProjectsTask::where([
                                    'system_id' => $item->system_id,
                                    'status' => 'INPROGRESS',
                                    'category' => 'sitac'
                                ])->first();
                                if ($item->milestone != null) {
                                    $item->milestone = $item->milestone->milestone;
                                }
                                $projects[] = $item;
                                $found = true;
                            }
                        }
                    }
                    if ($found == true) {
                        continue;
                    }
                    $item->owner_colo = json_decode($item->owner_colo);
                    if ($item->owner_colo != null) {
                        foreach ($item->owner_colo as $key => $value) {
                            if ($value == $id_user) {
                                $item->category = 'colocation';
                                $item->milestone = ProjectsTask::where([
                                    'system_id' => $item->system_id,
                                    'status' => 'INPROGRESS',
                                    'category' => 'colocation'
                                ])->first();
                                if ($item->milestone != null) {
                                    $item->milestone = $item->milestone->milestone;
                                }
                                $projects[] = $item;
                                $found = true;
                            }
                        }
                    }
                }
            }
        }

        return response()->json([
            'status' => true,
            'message' => 'success',
            'data' => [
                'projects' => $projects,
            ]
        ]);
    }

    public function get_notifications($id_user, $role)
    {
        // summary all projects
        $_summary_projects = ProjectsData::where('id_project', '!=', '3')->get();
        $all_notifications = [];
        foreach ($_summary_projects as $item) {
            $item->data = json_decode($item->data);
            if ($item->id_project == 2) {
                $item->owner = json_decode($item->owner);
                $item->subcon = json_decode($item->subcon);
                if ($role == 'subcon') {
                    if ($item->subcon == null) {
                        continue;
                    }
                    foreach ($item->subcon as $key => $value) {
                        if ($value == $id_user) {
                            $all_notifications = array_merge($all_notifications, ProjectsTaskNotifications::where('system_id', $item->system_id)->get()->toArray());
                        }
                    }
                } else if ($role == 'owner') {
                    if ($item->owner == null) {
                        continue;
                    }
                    foreach ($item->owner as $key => $value) {
                        if ($value == $id_user) {
                            $all_notifications = array_merge($all_notifications, ProjectsTaskNotifications::where('system_id', $item->system_id)->get()->toArray());
                        }
                    }
                }
            } else if ($item->id_project == 1) {
                $found = false;
                if ($role == 'subcon') {
                    $item->subcon_cme = json_decode($item->subcon_cme);
                    if ($item->subcon_cme != null) {
                        foreach ($item->subcon_cme as $key => $value) {
                            if ($value == $id_user) {
                                $all_notifications = array_merge($all_notifications, ProjectsTaskNotifications::where('system_id', $item->system_id)->get()->toArray());
                                $found = true;
                            }
                        }
                    }
                    if ($found == true) {
                        continue;
                    }
                    $item->subcon_sitac = json_decode($item->subcon_sitac);
                    if ($item->subcon_sitac != null) {
                        foreach ($item->subcon_sitac as $key => $value) {
                            if ($value == $id_user) {
                                $all_notifications = array_merge($all_notifications, ProjectsTaskNotifications::where('system_id', $item->system_id)->get()->toArray());
                                $found = true;
                            }
                        }
                    }
                    if ($found == true) {
                        continue;
                    }
                    $item->subcon_colo = json_decode($item->subcon_colo);
                    if ($item->subcon_colo != null) {
                        foreach ($item->subcon_colo as $key => $value) {
                            if ($value == $id_user) {
                                $all_notifications = array_merge($all_notifications, ProjectsTaskNotifications::where('system_id', $item->system_id)->get()->toArray());
                                $found = true;
                            }
                        }
                    }
                } else if ($role == 'owner') {
                    $item->owner_cme = json_decode($item->owner_cme);
                    if ($item->owner_cme != null) {
                        foreach ($item->owner_cme as $key => $value) {
                            if ($value == $id_user) {
                                $all_notifications = array_merge($all_notifications, ProjectsTaskNotifications::where('system_id', $item->system_id)->get()->toArray());
                                $found = true;
                            }
                        }
                    }
                    if ($found == true) {
                        continue;
                    }
                    $item->owner_sitac = json_decode($item->owner_sitac);
                    if ($item->owner_sitac != null) {
                        foreach ($item->owner_sitac as $key => $value) {
                            if ($value == $id_user) {
                                $all_notifications = array_merge($all_notifications, ProjectsTaskNotifications::where('system_id', $item->system_id)->get()->toArray());
                                $found = true;
                            }
                        }
                    }
                    if ($found == true) {
                        continue;
                    }
                    $item->owner_colo = json_decode($item->owner_colo);
                    if ($item->owner_colo != null) {
                        foreach ($item->owner_colo as $key => $value) {
                            if ($value == $id_user) {
                                $all_notifications = array_merge($all_notifications, ProjectsTaskNotifications::where('system_id', $item->system_id)->get()->toArray());
                                $found = true;
                            }
                        }
                    }
                }
            }
        }

        usort($all_notifications, function ($a, $b) {
            return $b['created_at'] <=> $a['created_at'];
        });

        return response()->json([
            'status' => true,
            'message' => 'success',
            'data' => [
                'notifications' => $all_notifications,
            ]
        ]);
    }

    function attachment($type, $system_id, $milestone, $file)
    {
        // get path 
        $path = storage_path('projects/' . $type . '/' . $system_id . '/' . $milestone . '/' . $file);

        // check file exist
        if (!File::exists($path)) {
            return response()->json([
                'status' => false,
                'message' => 'file not found',
            ]);
        }

        // get file
        $file = File::get($path);

        // download file from api
        return response()->download($path);
    }

    function attachment_delete($type, $system_id, $milestone, $file)
    {
        // get path 
        $path = storage_path('projects/' . $type . '/' . $system_id . '/' . $milestone . '/' . $file);

        // remove file
        // File::delete($path);

        // update data
        $data = ProjectsTask::where([
            'system_id' => $system_id,
            'milestone' => $milestone,
        ])->first();

        // remove string from attachment 
        $data->attachment = str_replace($file . ',', '', $data->attachment);

        // save data
        $data->save();

        return response()->json([
            'status' => true,
            'message' => 'success',
        ]);
    }
    function up_attachment($type, $system_id, $milestone, Request $request)
    {



        // get extension$imgData = str_replace(' ','+',$_POST['image']);
        $imgData =  substr($request->data, strpos($request->data, ",") + 1);
        $imgData = base64_decode($imgData);

        // get extension from blob imgData
        // $extension = explode('data:', $request->data)[1];
        // $request->name = filename.pdf
        // get last extension from name
        $extension = explode('.', $request->name)[count(explode('.', $request->name)) - 1];

        // Path where the image is going to be saved
        // storage 
        // check folder exist
        if (!File::exists(storage_path('projects/' . $type . '/' . $system_id . '/' . $milestone))) {
            File::makeDirectory(storage_path('projects/' . $type . '/' . $system_id . '/' . $milestone), 0777, true, true);
        }
        $filename = $milestone . '_' . $system_id . '_' . Date('YmdHis');

        $file_name = $filename . '.' . $extension;

        $filePath = storage_path('projects/' . $type . '/' . $system_id . '/' . $milestone . '/' . $file_name);
        // Write $imgData into the image file
        $file = fopen($filePath, 'w');
        fwrite($file, $imgData);
        fclose($file);

        // update to database
        $task = ProjectsTask::where('id', $request->task_id)->first();
        $task->attachment .= $file_name . ',';
        $task->upload_date = Date('Y-m-d H:i:s');
        $task->save();


        return response()->json([
            'status' => true,
            'message' => 'success',
        ]);
    }

    function dashboard(Request $request)
    {
        // date - 1 month
        $year_date = $request->date;
        // format y-m-d
        // ini_set('display_errors', 1);
        ini_set('memory_limit', '1024M');
        $selected_tp = @$request->tp ? $request->tp : '';

        // caching this data 
        // if (session()->has('project_tower')) {
        //     $project_tower = session()->get('project_tower');
        // } else {
        //     session()->put('project_tower', $project_tower, 1);
        // }
        // cache this data
        // if ($request->session()->has('dashboard')) {
        //     dd(response()->json(session()->get('dashboard')));
        //     return response()->json(session()->get('dashboard'));
        // }

        $project_tower = ProjectsData::where(['id_project' => '1'])->where('deleted', false)->get();

        $all_tower = number_format(count($project_tower), 0, ',', '.');
        $po_tower = 0;
        $gap_analysis = [];
        // Centratama:Centratama;Edotco:Edotco;Ericson:Ericson;H3I:H3I;Huawei:Huawei;IBS:IBS;ICON+:ICON+;Indosat:Indosat;IOH:IOH;JIP:JIP;Mitratel:Mitratel;PKP:PKP;Protelindo:Protelindo;Sansaine:Sansaine;TBG:TBG;Telkomsel:Telkomsel
        $tp = ['Centratama', 'Edotco', 'Ericson', 'H3I', 'Huawei', 'IBS', 'ICON+', 'Indosat', 'IOH', 'JIP', 'Mitratel', 'PKP', 'Protelindo', 'Sansaine', 'TBG', 'Telkomsel'];
        $all_data = [
            'SITAC' => 0,
            'CME' => 0,
            'COLO' => 0,
            'TURNKEY' => 0,
            'SCOPE1' => 0,
            'SCOPE2' => 0,
            'SCOPE3' => 0,
            'SCOPE4' => 0,
            'PM1' => 0,
            'PM2' => 0,
            'PM3' => 0,
            'PM4' => 0,
            'FO' => 0,
            'FO1' => 0,
            'FO2' => 0,
            'FO3' => 0,
            'FPM1' => 0,
            'FPM2' => 0,
            'FPM3' => 0,
            'status_site_active' => 0,
            'status_site_inactive' => 0,
            'status_site_active_fo' => 0,
            'status_site_inactive_fo' => 0,
            'status_po_available' => 0,
            'status_po_not_available' => 0,
            'status_po_available_fo' => 0,
            'status_po_not_available_fo' => 0,
        ];
        foreach ($project_tower as $item) {
            $item->data = json_decode($item->data);
            if (@$item->data->po_in_) {
                $po_tower++;
            }
            if ($year_date == Date('Y', strtotime($item->data->ntp_spmk_assignment))) {
                if ($selected_tp == $item->data->tp) {
                    // if date->start between date->end on item->data->ntp_spmk_assignment
                    // $last_milestone = ProjectsTask::where([
                    //     'system_id' => $item->system_id,
                    //     'active' => 1,
                    //     'is_import' => 1
                    // ])->orderBy('id', 'DESC')->first();
                    // if (!$last_milestone) {
                    //     $last_milestone = ProjectsTask::where([
                    //         'system_id' => $item->system_id,
                    //         'active' => 1
                    //     ])
                    //     // if not null 
                    //     ->whereNotNull('actual_date')
                    //     ->orderBy('id', 'DESC')->first();
                    // }
                    if ($item->data->gap_analysis_sitac_cme) {
                        $gap_analysis[] = $item->data->gap_analysis_sitac_cme;
                    }
                    if (@$item->data->scope == 'SAR') {
                        $all_data['SCOPE1']++;
                    }
                    if (@$item->data->scope == 'SITAC') {
                        $all_data['SCOPE2']++;
                    }
                    if (@$item->data->scope == 'COLO') {
                        $all_data['SCOPE3']++;
                    }
                    if (@$item->data->scope == 'Add Colo') {
                        $all_data['SCOPE4']++;
                    }
                    if (@$item->data->pm == 'Yudith') {
                        $all_data['PM1']++;
                    }
                    if (@$item->data->pm == 'Retno') {
                        $all_data['PM2']++;
                    }
                    if (@$item->data->pm == 'Rahardiansyah') {
                        $all_data['PM3']++;
                    }
                    if (@$item->data->pm == 'Azwar') {
                        $all_data['PM4']++;
                    }
                    if (@$item->data->project_type == 'SITAC') {
                        $all_data['SITAC']++;
                    } else if (@$item->data->project_type == 'CME') {
                        $all_data['CME']++;
                    } else if (@$item->data->project_type == 'COLO') {
                        $all_data['COLO']++;
                    } else if (@$item->data->project_type == 'Turn Key') {
                        $all_data['TURNKEY']++;
                    }

                    if (@$item->data->site_status == 'Active') {
                        $all_data['status_site_active']++;
                    } else if (@$item->data->site_status == 'Inactive') {
                        $all_data['status_site_inactive']++;
                    }

                    if (@$item->data->po_in_) {
                        $all_data['status_po_available']++;
                    } else {
                        $all_data['status_po_not_available']++;
                    }
                } else if ($selected_tp == '') {
                    // $last_milestone = ProjectsTask::where([
                    //     'system_id' => $item->system_id,
                    //     'active' => 1,
                    //     'is_import' => 1
                    // ])->orderBy('id', 'DESC')->first();
                    // if (!$last_milestone) {
                    //     $last_milestone = ProjectsTask::where([
                    //         'system_id' => $item->system_id,
                    //         'active' => 1
                    //     ])
                    //     // if not null 
                    //     ->whereNotNull('actual_date')
                    //     ->orderBy('id', 'DESC')->first();
                    // }
                    if (@$item->data->gap_analysis_sitac_cme) {
                        $gap_analysis[] = $item->data->gap_analysis_sitac_cme;
                    }

                    if (@$item->data->scope == 'SAR') {
                        $all_data['SCOPE1']++;
                    }
                    if (@$item->data->scope == 'SITAC') {
                        $all_data['SCOPE2']++;
                    }
                    if (@$item->data->scope == 'COLO') {
                        $all_data['SCOPE3']++;
                    }
                    if (@$item->data->scope == 'Add Colo') {
                        $all_data['SCOPE4']++;
                    }
                    if (@$item->data->pm == 'Yudith') {
                        $all_data['PM1']++;
                    }
                    if (@$item->data->pm == 'Retno') {
                        $all_data['PM2']++;
                    }
                    if (@$item->data->pm == 'Rahardiansyah') {
                        $all_data['PM3']++;
                    }
                    if (@$item->data->pm == 'Azwar') {
                        $all_data['PM4']++;
                    }
                    if (@$item->data->project_type == 'SITAC') {
                        $all_data['SITAC']++;
                    } else if (@$item->data->project_type == 'CME') {
                        $all_data['CME']++;
                    } else if (@$item->data->project_type == 'COLO') {
                        $all_data['COLO']++;
                    } else if (@$item->data->project_type == 'Turnkey') {
                        $all_data['TURNKEY']++;
                    }

                    if (@$item->data->site_status == 'Active') {
                        $all_data['status_site_active']++;
                    } else if (@$item->data->site_status == 'Inactive') {
                        $all_data['status_site_inactive']++;
                    }

                    if (@$item->data->po_in_) {
                        $all_data['status_po_available']++;
                    } else {
                        $all_data['status_po_not_available']++;
                    }
                }
            }
        }
        // error reporting
        $gap_analysis = array_count_values($gap_analysis);
        $po_tower = number_format($po_tower, 0, ',', '.');
        $project_fiber = ProjectsData::where(['id_project' => '2'])->where('deleted', false)->get();
        $all_fiber = number_format(count($project_fiber), 0, ',', '.');
        $po_fiber = 0;
        foreach ($project_fiber as $item) {
            $item->data = json_decode($item->data);
            if (@$item->data->po_number) {
                $po_fiber++;
            }
            if ($year_date == Date('Y', strtotime($item->data->spk_ntp))) {
                if ($selected_tp == $item->data->tp) {
                    if (@$item->data->scope == 'Pengadaan Material FO') {
                        $all_data['FO']++;
                    }
                    if (@$item->data->scope == 'Jasa & Instalasi') {
                        $all_data['FO1']++;
                    }
                    if (@$item->data->scope == 'Intersite') {
                        $all_data['FO2']++;
                    }
                    if (@$item->data->scope == 'XL') {
                        $all_data['FO3']++;
                    }
                    if (@$item->data->pm == 'Adien') {
                        $all_data['FPM1']++;
                    }
                    if (@$item->data->pm == 'Dedi S') {
                        $all_data['FPM2']++;
                    }
                    if (@$item->data->pm == 'Fajar K') {
                        $all_data['FPM3']++;
                    }

                    if (@$item->data->status_site == 'Active') {
                        $all_data['status_site_active_fo']++;
                    } else if (@$item->data->status_site == 'Inactive') {
                        $all_data['status_site_inactive_fo']++;
                    }

                    if (@$item->data->po_number) {
                        $all_data['status_po_available_fo']++;
                    } else {
                        $all_data['status_po_not_available_fo']++;
                    }
                } else if ($selected_tp == '') {
                    if (@$item->data->scope == 'Pengadaan Material FO') {
                        $all_data['FO']++;
                    }
                    if (@$item->data->scope == 'Jasa & Instalasi') {
                        $all_data['FO1']++;
                    }
                    if (@$item->data->scope == 'Intersite') {
                        $all_data['FO2']++;
                    }
                    if (@$item->data->scope == 'XL') {
                        $all_data['FO3']++;
                    }
                    if (@$item->data->pm == 'Adien') {
                        $all_data['FPM1']++;
                    }
                    if (@$item->data->pm == 'Dedi S') {
                        $all_data['FPM2']++;
                    }
                    if (@$item->data->pm == 'Fajar K') {
                        $all_data['FPM3']++;
                    }

                    if (@$item->data->status_site == 'Active') {
                        $all_data['status_site_active_fo']++;
                    } else if (@$item->data->status_site == 'Inactive') {
                        $all_data['status_site_inactive_fo']++;
                    }

                    if (@$item->data->po_number) {
                        $all_data['status_po_available_fo']++;
                    } else {
                        $all_data['status_po_not_available_fo']++;
                    }
                }
            }
        }


        // if($selected_tp){
        //     return response()->json([
        //         'status' => true,
        //         'data' => [
        //             'info_tp' => $all_data,
        //             'tp' => $tp,
        //         ]
        //     ]);
        // }

        $po_fiber = number_format($po_fiber, 0, ',', '.');

        $locations = [];
        foreach ($project_tower as $item) {
            if (@$item->data->lat) {
                $locations[] = [
                    'name' => 'Tower - ' . $item->system_id . ' - ' . (@$item->data->site_name ? $item->data->site_name : (@$item->data->site_name_final ? $item->data->site_name_final : '')),
                    'position' => [$item->data->lat, $item->data->long],
                ];
            }
        }
        foreach ($project_fiber as $item) {
            if (@$item->data->lat) {
                $locations[] = [
                    'name' => 'Fiber - ' . $item->system_id . ' - ' . (@$item->data->site_name ? $item->data->site_name : (@$item->data->site_name_final ? $item->data->site_name_final : '')),
                    'position' => [$item->data->lat, $item->data->long],
                ];
            }
        }

        $cart = [];
        $grouped = $project_tower->groupBy(function ($item, $key) {
            return Date('Y-m', strtotime($item->data->ntp_spmk_assignment));
        });
        $_group = [];
        foreach ($grouped as $key => $value) {
            $_group[] = [
                'date' => $key,
                'val' => count($value)
            ];
        }
        usort($_group, function ($a, $b) {
            return $a['date'] <=> $b['date'];
        });
        foreach ($_group as $_item) {
            if (strtotime($_item['date']) < strtotime('2000-01-01')) {
                continue;
            }
            $cart[] = [
                'date' => $_item['date'],
                'val' => $_item['val']
            ];
        }

        // split date and value different array
        $date = [];
        $value = [];
        foreach ($cart as $key => $item) {
            // convert date to month and year
            $date[] = Date('M Y', strtotime($item['date']));
            $value[] = $item['val'];
        }

        $cart = [];
        $grouped = $project_fiber->groupBy(function ($item, $key) {
            return Date('Y-m', strtotime($item->data->spk_ntp));
        });
        $_group = [];
        foreach ($grouped as $key => $v) {
            $_group[] = [
                'date' => $key,
                'val' => count($v)
            ];
        }
        usort($_group, function ($a, $b) {
            return $a['date'] <=> $b['date'];
        });
        foreach ($_group as $_item) {
            if (strtotime($_item['date']) < strtotime('2000-01-01')) {
                continue;
            }
            $cart[] = [
                'date' => $_item['date'],
                'val' => $_item['val']
            ];
        }
        // reset all session
        // session()->destroy();

        // split date and value different array
        $date_fiber = [];
        $value_fiber = [];
        foreach ($cart as $key => $item) {
            // convert date to month and year
            $date_fiber[] = Date('M Y', strtotime($item['date']));
            $value_fiber[] = $item['val'];
        }
        $pta = 0;
        $pta = ProjectsData::where(['status' => 'PENDING', 'id_project' => '1'])->where('deleted', false)->count();
        // if(session()->has('pta')){
        //     $pta = session()->get('pta');
        // }else{
        //     session()->put('pta', $pta, 1);
        // }
        $pfa = 0;
        $pfa = ProjectsData::where(['status' => 'PENDING', 'id_project' => '2'])->where('deleted', false)->count();
        // if(session()->has('pfa')){
        //     $pfa = session()->get('pfa');
        // }else{
        //     session()->put('pfa', $pfa, 1);
        // }
        $pt = 0;
        $pt = ProjectsData::where(['id_project' => '1'])->where('deleted', false)->count();
        // if(session()->has('pt')){
        //     $pt = session()->get('pt');
        // }else{
        //     session()->put('pt', $pt, 1);
        // }
        $pf = 0;
        $pf = ProjectsData::where(['id_project' => '2'])->where('deleted', false)->count();
        // if(session()->has('pf')){
        //     $pf = session()->get('pf');
        // }else{
        //     session()->put('pf', $pf, 1);
        // }
        $ptf = 0;
        $ptf = ProjectsData::where(
            function ($query) {
                $query->where('id_project', '1')
                    ->where('data->progress', '100%');
            }

        )->where('deleted', false)->count();
        // if(session()->has('ptf')){
        //     $ptf = session()->get('ptf');
        // }else{
        //     session()->put('ptf', $ptf, 1);
        // }
        $pff = 0;
        $pff = ProjectsData::where(
            function ($query) {
                $query->where('id_project', '2')
                    ->where('data->latest_milestone', '17. CLOSED');
            }

        )->where('deleted', false)->count();
        // if(session()->has('pff')){
        //     $pff = session()->get('pff');
        // }else{
        //     session()->put('pff', $pff, 1);
        // }
        $out = [
            'status' => true,
            'data' => [
                'pta' => $pta,
                'pfa' => $pfa,
                'pt' => $pt,
                'pf' => $pf,
                'ptf' => $ptf,
                'pff' => $pff,
                'po_tower' => "$po_tower/$all_tower",
                'po_fiber' => "$po_fiber/$all_fiber",
                'chart_tower' => [
                    'label' => $date,
                    'value' => $value,
                ],
                'chart_fiber' => [
                    'label' => $date_fiber,
                    'value' => $value_fiber,
                ],
                'locations' => $locations,
                'info_tp' => $all_data,
                'tp' => $tp,
                'gap_analysis' => $gap_analysis
            ]
        ];

        return response()->json($out);
    }
}
