<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ProjectsColumn;
use App\Models\ProjectsColumnsTemplate;
use App\Models\ProjectsData;
use App\Models\ProjectsTask;
use App\Models\ProjectsTaskName;
use App\Models\SubconUser;
use App\Models\User;
use App\Models\ProjectsLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class ProjectsController extends Controller
{

    // get form data where form_id
    public function index(Request $request)
    {
        // alter table text -> longtext
        // $data = DB::raw("ALTER TABLE projects_columns_templates MODIFY COLUMN data longtext");
        // DB::statement($data);
        // delete projects_data id 1
        // $data = DB::raw("DELETE FROM projects_data WHERE id_project = 1");
        // DB::statement($data);   
        // $data = DB::raw("TRUNCATE TABLE projects_task_names");
        // DB::statement($data);   
        // $data = DB::raw("TRUNCATE TABLE projects_data");
        // DB::statement($data);
        // $data = DB::raw("TRUNCATE TABLE projects_tasks");
        // DB::statement($data);
        // $data = DB::raw("TRUNCATE TABLE subcon_users");
        // DB::statement($data);
        // // sleep(2);
        // return true;
        // $data = DB::raw("ALTER TABLE projects_task_names ADD COLUMN name varchar(255) AFTER todo");
        // DB::statement($data);
        // add new column
        // $data = DB::raw("ALTER TABLE projects_data ADD COLUMN subcon_colo text AFTER owner_cme");
        // DB::statement($data);
        // $data = DB::raw("ALTER TABLE projects_data ADD COLUMN owner_colo text AFTER subcon_colo");
        // DB::statement($data);

        // truncate projects_data
        // $data = DB::raw("TRUNCATE TABLE projects_data");
        // DB::statement($data);
        // $data = DB::raw("TRUNCATE TABLE projects_task");
        // DB::statement($data);
        // $data = DB::raw("ALTER TABLE projects_task_names ADD COLUMN name varchar(255) AFTER todo");
        // DB::statement($data);
        // // insert raw data to projects_task_names
        // $data = DB::raw("INSERT INTO `projects_task_names` (`id`, `created_at`, `updated_at`, `todo`, `name`, `id_project`, `milestone`, `responsibility`, `category`, `default_active`) VALUES
        // (1, '2023-08-13 20:36:10', '2023-08-13 23:11:40', 'Survey', '02_survey__date_', 2, 'Survey', NULL, NULL, NULL),
        // (2, '2023-08-13 20:40:05', '2023-08-13 23:11:40', 'MOS', '06__mos__date_', 2, 'MOS', NULL, NULL, NULL),
        // (3, '2023-08-13 20:40:05', '2023-08-13 23:11:40', 'Digging Pole', '07__diging__date_', 2, 'Digging Pole', NULL, NULL, NULL),
        // (4, '2023-08-13 20:40:05', '2023-08-13 23:11:40', 'Civil Work', '08__civil_work__date_', 2, 'Civil Work', NULL, NULL, NULL),
        // (5, '2023-08-13 20:40:05', '2023-08-13 23:11:40', 'Cable Work', '09__cable_work__date_', 2, 'Cable Work', NULL, NULL, NULL),
        // (6, '2023-08-13 20:40:05', '2023-08-13 23:11:40', 'RFS Partial', 'actual_rfs__date_', 2, 'RFS Partial', NULL, NULL, NULL),
        // (7, '2023-08-13 20:40:05', '2023-08-13 23:11:40', 'RFS', '12__dokumen_rfs__date_', 2, 'RFS', NULL, NULL, NULL),
        // (8, '2023-08-13 20:40:05', '2023-08-13 23:11:40', 'ATP Operator', '13__atp_operator_approval__date_', 2, 'ATP Operator', NULL, NULL, NULL),
        // (9, '2023-08-13 20:40:05', '2023-08-13 23:11:40', 'Invitation ATP Fisik', 'invitation_atp_mitra', 2, 'Invitation ATP Fisik', NULL, NULL, NULL),
        // (10, '2023-08-13 20:40:05', '2023-08-13 23:11:40', 'Pra ATP', 'atp_mitra_aktual', 2, 'Pra ATP', NULL, NULL, NULL),
        // (11, '2023-08-13 20:40:05', '2023-08-13 23:11:40', 'ATP Mitra', '14__atp_mitra_approval__date_', 2, 'ATP Mitra', NULL, NULL, NULL),
        // (13, '2023-08-14 12:20:43', NULL, 'Hunting /  Survey', 'plan_hunting____survey', 1, 'Hunting /  Survey', NULL, 'sitac', NULL),
        // (14, '2023-08-14 12:20:43', NULL, 'Validation', 'plan_validation', 1, 'Validation', NULL, 'sitac', NULL),
        // (15, '2023-08-14 12:20:43', NULL, 'BAN', 'plan_ban', 1, 'BAN', NULL, 'sitac', NULL),
        // (16, '2023-08-14 12:20:43', NULL, 'BAK', 'plan_bak', 1, 'BAK', NULL, 'sitac', NULL),
        // (17, '2023-08-14 12:20:43', NULL, 'PKS', 'plan_pks', 1, 'PKS', NULL, 'sitac', NULL),
        // (18, '2023-08-14 12:20:43', NULL, 'IW', 'plan_iw', 1, 'IW', NULL, 'sitac', NULL),
        // (19, '2023-08-14 12:20:43', NULL, 'Rekom', 'plan_rekom', 1, 'Rekom', NULL, 'sitac', NULL),
        // (20, '2023-08-14 12:20:43', NULL, 'Soil Test', 'plan_soil_test', 1, 'Soil Test', NULL, 'sitac', NULL),
        // (21, '2023-08-14 12:20:43', NULL, 'Soil Test', 'plan_soil_test', 1, 'Soil Test', NULL, 'sitac', NULL),
        // (22, '2023-08-14 12:20:43', NULL, 'RFC', 'plan_rfc', 1, 'RFC', NULL, 'sitac', NULL),
        // (23, '2023-08-14 12:20:43', NULL, 'Legal / Binder', 'plan_doc_legal_binder', 1, 'Legal / Binder', NULL, 'sitac', NULL),
        // (24, '2023-08-14 12:20:43', NULL, 'IMB', 'plan_imb', 1, 'IMB', NULL, 'sitac', NULL),
        // (39, '2023-08-14 12:27:47', NULL, 'Bouwplank', 'plan_bouwplank', 1, 'Bouwplank', NULL, 'cme', NULL),
        // (40, '2023-08-14 12:27:47', NULL, 'Excavation', 'plan_excavation', 1, 'Excavation', NULL, 'cme', NULL),
        // (41, '2023-08-14 12:27:47', NULL, 'Rebaring', 'plan_rebaring', 1, 'Rebaring', NULL, 'cme', NULL),
        // (42, '2023-08-14 12:27:47', NULL, 'Pouring', 'plan_pouring', 1, 'Pouring', NULL, 'cme', NULL),
        // (43, '2023-08-14 12:27:47', NULL, 'Pondasi RBS', 'plan_pondasi_rbs', 1, 'Pondasi RBS', NULL, 'cme', NULL),
        // (45, '2023-08-14 12:27:47', NULL, 'Erection', 'plan_erection', 1, 'Erection', NULL, 'cme', NULL),
        // (46, '2023-08-14 12:27:47', NULL, 'ME / Grounding', 'plan_me_grounding', 1, 'ME / Grounding', NULL, 'cme', NULL),
        // (47, '2023-08-14 12:27:47', NULL, 'PLN Connection', 'plan_pln_connection', 1, 'PLN Connection', NULL, 'cme', NULL),
        // (48, '2023-08-14 12:27:47', NULL, 'RFI', 'plan_rfi', 1, 'RFI', NULL, 'cme', NULL),
        // (49, '2023-08-14 12:27:47', NULL, 'Pra ATP', 'plan_pra_atp_tii__date_', 1, 'Pra ATP', NULL, 'cme', NULL),
        // (50, '2023-08-14 12:27:47', NULL, 'ATP', 'plan_atp', 1, 'ATP', NULL, 'cme', NULL),
        // (51, '2023-08-14 12:27:47', NULL, 'Closing ATP', 'plan_closing_atp', 1, 'Closing ATP', NULL, 'cme', NULL),
        // (53, '2023-08-14 12:27:47', NULL, 'Binder', 'plan_doc_legal_binder', 1, 'Binder', NULL, 'cme', NULL),
        // (54, '2023-08-14 12:29:32', '2023-08-14 13:53:27', 'Bouwplank', 'plan_bouwplank', 1, 'Bouwplank', NULL, 'colocation', NULL),
        // (55, '2023-08-14 12:27:47', '2023-08-14 13:53:27', 'Pondasi RBS', 'plan_pondasi_rbs', 1, 'Pondasi RBS', NULL, 'colocation', NULL),
        // (56, '2023-08-14 12:27:47', '2023-08-14 13:53:27', 'ME / Grounding', 'plan_me_grounding', 1, 'ME / Grounding', NULL, 'colocation', NULL),
        // (57, '2023-08-14 12:27:47', '2023-08-14 13:53:27', 'RFI', 'plan_rfi', 1, 'RFI', NULL, 'colocation', NULL),
        // (58, '2023-08-14 12:27:47', '2023-08-14 13:53:27', 'ATP', 'plan_atp', 1, 'ATP', NULL, 'colocation', NULL),
        // (59, '2023-08-14 12:27:47', '2023-08-14 13:53:27', 'Closing ATP', 'plan_closing_atp', 1, 'Closing ATP', NULL, 'colocation', NULL),
        // (60, '2023-08-14 12:27:47', '2023-08-14 13:53:27', 'Binder', 'plan_doc_legal_binder', 1, 'Binder', NULL, 'colocation', NULL)");
        // DB::statement($data);

        // return response()->json([
        //     'status' => true,
        //     'message' => 'success',
        //     'data' => ProjectsTaskName::all()
        // ]);
        // get proejcts_task_names
        // return response()->json($data);
        // die;
        $id = $request->id;
        $rows = $request->rows;
        $page = $request->page;
        $template = $request->template;
        if (@$template == "false" || @$template == false || @$template == null || @$template == 'null') {
            $project_column = json_decode(ProjectsColumn::where('id', $id)->first()->data);
        } else {
            $project_column = json_decode(ProjectsColumnsTemplate::where('id', $template)->first()->data);
        }
        $column = $project_column;
        $project_column = array_filter($project_column, function ($v) {
            if ($v->name == 'system_id') {
                return true;
            }
            return @$v->editable ? true : false;
        });
        $project_column = array_map(function ($v) {
            return $v->name;
        }, $project_column);

        if ($id == 3 || $id == 4) {
            $project_data = ProjectsData::where([
                'id_project' => $id,
                'deleted' => false
            ])->orderBy('id', 'desc')->get();
        } else {
            $field = 'system_id';
            // search data-> $field
            if(@$request->sidx) {
                $sidx = 'data->' . $request->sidx;
                $sord = $request->sord;
            }else{
                $sidx = 'id';
                $sord = 'desc';
            }
            $project_data = ProjectsData::where([
                'id_project' => $id,
                'deleted' => false
            ])
            // loop where field
            // filters['rules'] data-> $field
            ->where(function ($query) use ($request, $field) {
                if (@$request->filters) {
                    $filters = json_decode($request->filters);
                    foreach ($filters->rules as $item) {
                        // dd($item);
                        // "field": "system_id",
                        if ($item->field == 'so_id') {
                            $item->data = explode('/', $item->data);
                            $item->data = end($item->data);
                            $query->where('data', 'like', '%' . "$item->data" . '%');
                        }else if ($item->field == 'ntp_year') {
                            if($request->id == 1){
                                $query->where('data->ntp_spmk_assignment', 'like', '%' . "$item->data" . '%');
                            }else{
                                $query->where('data->spk_ntp', 'like', '%' . "$item->data" . '%');
                            }
                        }else{
                            $q = '"'. $item->field . '":"'. $item->data . '"';
                            $query->where('data', 'like', '%' . $q . '%');
                        }
                    }
                }
                // if(@$request->sidx) {
                //     $query->orderBy($request->sidx, $request->sord);
                // }
            })
            ->orderBy($sidx, $sord)
            ->limit($rows)
            ->offset(($page - 1) * $rows)
            ->get();
            // $project_data = ProjectsData::where([
            //     'id_project' => $id,
            //     'deleted' => false
            // ])->orderBy('id', 'desc')->limit($rows)->offset(($page - 1) * $rows)->get();
        }
        $result = [];
        $subcons = [];
        foreach ($project_data as $item) {
            $data = json_decode($item->data);
            if ($id == 3) {
                if (@$data->role == 'Subcon') {
                    $assign = json_decode($item->subcon);
                    $data->assignment = $assign;
                }
                if (@$data->role == 'Waspang') {
                    $assign = json_decode($item->owner);
                    $data->assignment = $assign;
                }
            }
            if ($id == 2) {
                $task = ProjectsTask::where('system_id', $item->system_id)->get()->toArray();
                foreach ($column as $item_col) {
                    if ($item_col->name == 'subcon') {
                        if (@$item->subcon) {
                            if (@count(json_decode($item->subcon)) == 0) {
                                $item->subcon = '';
                            } else if (@count(json_decode($item->subcon)) > 0) {
                                $item->subcon = json_decode($item->subcon)[0];
                                $subcon = ProjectsData::where('id', $item->subcon)->first();
                                if (!$subcon) {
                                    $item->subcon = '';
                                } else {
                                    $subcon = json_decode($subcon->data);
                                    $item->subcon = $subcon->resource_name;
                                }
                            }
                        } else {
                            $item->subcon = '';
                        }
                        $data->subcon = [
                            'system_id' => $item->system_id,
                            'subcon' => @$item->subcon ? $item->subcon : '',
                        ];
                    }
                    if ($item_col->name == 'owner') {
                        if (@$item->owner) {
                            if (@count(json_decode($item->owner)) == 0) {
                                $item->owner = '';
                            } else if (@count(json_decode($item->owner)) > 0) {
                                $item->owner = json_decode($item->owner)[0];
                                $owner = ProjectsData::where('id', $item->owner)->first();
                                if (!$owner) {
                                    $item->owner = '';
                                } else {
                                    $owner = json_decode($owner->data);
                                    $item->owner = $owner->fullname;
                                }
                            }
                        } else {
                            $item->owner = '';
                        }
                        $data->owner = [
                            'system_id' => $item->system_id,
                            'owner' => @$item->owner ? $item->owner : '',
                        ];
                        // break;
                    }
                    foreach ($task as $item_task) {
                        if($item_task['active']){
                            if ($item_task['is_import']) {
                                $names = str_replace('-', '_', strtolower(str_replace(' ', '_', $item_task['name'])));
                                $data->$names = '<span class="text-success">Done</span>';
                            } else {
                                $names = str_replace('-', '_', strtolower(str_replace(' ', '_', $item_task['name'])));
                                // $data[$names] = null;
                                if (@$item_task['actual_date']) {
                                    $data->$names = '<span class="text-success">'.$item_task['actual_date'].'</span>';
                                }
                            }
                        }
                    }
                }
            }
            if ($id == 1) {
                $task = ProjectsTask::where('system_id', $item->system_id)->get()->toArray();
                foreach ($column as $item_col) {
                    if ($item_col->name == 'subcon_cme') {
                        if (@$item->subcon_cme) {
                            if (@count(json_decode($item->subcon_cme)) == 0) {
                                $item->subcon_cme = '';
                            } else if (@count(json_decode($item->subcon_cme)) > 0) {
                                $item->subcon_cme = json_decode($item->subcon_cme)[0];
                                $subcon_cme = ProjectsData::where('id', $item->subcon_cme)->first();
                                if (!$subcon_cme) {
                                    $item->subcon_cme = '';
                                } else {
                                    $subcon_cme = json_decode($subcon_cme->data);
                                    $item->subcon_cme = $subcon_cme->resource_name;
                                }
                            }
                        } else {
                            $item->subcon_cme = '';
                        }
                        $data->subcon_cme = [
                            'system_id' => $item->system_id,
                            'subcon_cme' => @$item->subcon_cme ? $item->subcon_cme : '',
                        ];
                        // break;
                    }
                    if ($item_col->name == 'subcon_sitac') {
                        if (@$item->subcon_sitac) {
                            if (@count(json_decode($item->subcon_sitac)) == 0) {
                                $item->subcon_sitac = '';
                            } else if (@count(json_decode($item->subcon_sitac)) > 0) {
                                $item->subcon_sitac = json_decode($item->subcon_sitac)[0];
                                $subcon_sitac = ProjectsData::where('id', $item->subcon_sitac)->first();
                                if (!$subcon_sitac) {
                                    $item->subcon_sitac = '';
                                } else {
                                    $subcon_sitac = json_decode($subcon_sitac->data);
                                    $item->subcon_sitac = $subcon_sitac->resource_name;
                                }
                            }
                        } else {
                            $item->subcon_sitac = '';
                        }
                        $data->subcon_sitac = [
                            'system_id' => $item->system_id,
                            'subcon_sitac' => @$item->subcon_sitac ? $item->subcon_sitac : '',
                        ];
                        // break;
                    }
                    if ($item_col->name == 'subcon_colo') {
                        if (@$item->subcon_colo) {
                            if (@count(json_decode($item->subcon_colo)) == 0) {
                                $item->subcon_colo = '';
                            } else if (@count(json_decode($item->subcon_colo)) > 0) {
                                $item->subcon_colo = json_decode($item->subcon_colo)[0];
                                $subcon_colo = ProjectsData::where('id', $item->subcon_colo)->first();
                                if (!$subcon_colo) {
                                    $item->subcon_colo = '';
                                } else {
                                    $subcon_colo = json_decode($subcon_colo->data);
                                    $item->subcon_colo = $subcon_colo->resource_name;
                                }
                            }
                        } else {
                            $item->subcon_colo = '';
                        }
                        $data->subcon_colo = [
                            'system_id' => $item->system_id,
                            'subcon_colo' => @$item->subcon_colo ? $item->subcon_colo : '',
                        ];
                        // break;
                    }
                    if ($item_col->name == 'owner_sitac') {
                        if (@$item->owner_sitac) {
                            if (@count(json_decode($item->owner_sitac)) == 0) {
                                $item->owner_sitac = '';
                            } else if (@count(json_decode($item->owner_sitac)) > 0) {
                                $item->owner_sitac = json_decode($item->owner_sitac)[0];
                                $owner_sitac = ProjectsData::where('id', $item->owner_sitac)->first();
                                if (!$owner_sitac) {
                                    $item->owner_sitac = '';
                                } else {
                                    $owner_sitac = json_decode($owner_sitac->data);
                                    $item->owner_sitac = $owner_sitac->fullname;
                                }
                            }
                        } else {
                            $item->owner_sitac = '';
                        }
                        $data->owner_sitac = [
                            'system_id' => $item->system_id,
                            'owner_sitac' => @$item->owner_sitac ? $item->owner_sitac : '',
                        ];
                    }
                    if ($item_col->name == 'owner_cme') {
                        if (@$item->owner_cme) {
                            if (@count(json_decode($item->owner_cme)) == 0) {
                                $item->owner_cme = '';
                            } else if (@count(json_decode($item->owner_cme)) > 0) {
                                $item->owner_cme = json_decode($item->owner_cme)[0];
                                $owner_cme = ProjectsData::where('id', $item->owner_cme)->first();
                                if (!$owner_cme) {
                                    $item->owner_cme = '';
                                } else {
                                    $owner_cme = json_decode($owner_cme->data);
                                    $item->owner_cme = $owner_cme->fullname;
                                }
                            }
                        } else {
                            $item->owner_cme = '';
                        }
                        $data->owner_cme = [
                            'system_id' => $item->system_id,
                            'owner_cme' => @$item->owner_cme ? $item->owner_cme : '',
                        ];
                        // break;
                    }
                    if ($item_col->name == 'owner_colo') {
                        if (@$item->owner_colo) {
                            if (@count(json_decode($item->owner_colo)) == 0) {
                                $item->owner_colo = '';
                            } else if (@count(json_decode($item->owner_colo)) > 0) {
                                $item->owner_colo = json_decode($item->owner_colo)[0];
                                $owner_colo = ProjectsData::where('id', $item->owner_colo)->first();
                                if (!$owner_colo) {
                                    $item->owner_colo = '';
                                } else {
                                    $owner_colo = json_decode($owner_colo->data);
                                    $item->owner_colo = $owner_colo->fullname;
                                }
                            }
                        } else {
                            $item->owner_colo = '';
                        }
                        $data->owner_colo = [
                            'system_id' => $item->system_id,
                            'owner_colo' => @$item->owner_colo ? $item->owner_colo : '',
                        ];
                        // break;
                    }
                    // sitac
                    $data = (array) $data;
                    $gap_analysis_sitac_cme = '';
                    // sort by updated_at desc

                    foreach ($task as $item_task) {
                        if($item_task['active']){
                            if ($item_task['is_import']) {
                                $names = str_replace('-', '_', strtolower(str_replace(' ', '_', $item_task['name'])));
                                $data[$names] = '<span class="text-success">Done</span>';
                                $data['week_actual_' . $names] =  '<span class="text-success">Done</span>';
                                $data['plan_' . $names] =  '<span class="text-success">Done</span>';
                                $data['week_plan_' . $names] =  '<span class="text-success">Done</span>';
                                $gap_analysis_sitac_cme = $item_task['task'];
                            } else {
                                $names = str_replace('-', '_', strtolower(str_replace(' ', '_', $item_task['name'])));
                                // $data[$names] = null;
                                if (@$item_task['actual_date']) {
                                    $data[$names] = '<span class="text-success">'.$item_task['actual_date'].'</span>';
                                    $data['week_actual_' . $names] = '<span class="text-success">W' . Date('W', strtotime($item_task['actual_date'])) . '</span>';
                                    $gap_analysis_sitac_cme = $item_task['task'];
                                }
                                if (@$item_task['plan_date']) {
                                    $data['plan_' . $names] = '<span class="text-success">'.$item_task['plan_date'].'</span>';
                                    $data['week_plan_' . $names] = '<span class="text-success">W' . Date('W', strtotime($item_task['plan_date'])) . '</span>';
                                    $gap_analysis_sitac_cme = $item_task['task'];
                                }
                            }
                        }
                    }
                    $data['gap_analysis_sitac_cme'] = $gap_analysis_sitac_cme;
                    $data = (object) $data;
                }
            }

            $result[] = $data;
            if ($id == 1) {
                $subcons[] = [
                    'system_id' => $item->system_id,
                    'subcon_cme' => $item->subcon_cme,
                    'subcon_sitac' => $item->subcon_sitac,
                    'owner_cme' => $item->owner_cme,
                    'owner_sitac' => $item->owner_sitac
                ];
            } else {
                $subcons[] = [
                    'system_id' => $item->system_id,
                    'subcon' => $item->subcon,
                    'owner' => $item->owner
                ];
            }
        }
        if ($id == 3) {
            // search column resource_name from column
            // editoptions
            // get all projectData id 4
            $project_data = ProjectsData::where([
                'id_project' => 4
            ])->get();
            $value = "";
            // "editoptions": { "value": "Subcon:Subcon;Waspang:Waspang" }
            foreach ($project_data as $item) {
                $item->data = json_decode($item->data);
                $value .= $item->data->company_name . ":" . $item->data->company_name . ";";
            }
            $key = array_search("resource_name", array_column($column, 'name'));
            // remove last semicolon
            $value = substr($value, 0, -1);
            $column[$key]->editoptions->value = $value;
        }
        // count all rows query
        if ($id == 3 || $id == 4) {
            $output = [
                'columns' => $column,
                'data' => $result,
                'subcon' => $subcons
            ];
            return response()->json($output);
        }
        $all = ProjectsData::where('id_project', $id)
        ->where(function ($query) use ($request, $field) {
            if (@$request->filters) {
                $filters = json_decode($request->filters);
                foreach ($filters->rules as $item) {
                    // "field": "system_id",
                    $q = '"'. $item->field . '":"'. $item->data . '"';
                    $query->where('data', 'like', '%' . $q . '%');
                }
            }
        })
        ->count();
        return response()->json([
            "records" => $all,
            "page" => $page,
            "total" => (int) ceil($all / $rows),
            "rows" => $result,


        ]);
    }
    public function list(Request $request)
    {
        $id = $request->id;
        $project_data = ProjectsData::where([
            'id_project' => $id
        ])->get('system_id');
        // remove field name
        $project_data = array_map(function ($v) {
            return $v['system_id'];
        }, $project_data->toArray());
        return response()->json($project_data);
    }
    public function logs(Request $request)
    {
        $id = $request->id;
        $sid = $request->sid;
        $date = json_decode($request->date);
        $start = Date('Y-m-d 00:00:00', strtotime($date->start));
        $end = Date('Y-m-d 23:59:59', strtotime($date->end));
        $logs = ProjectsLog::where([
            'id_project' => $id,
            'system_id' => $sid
        ])
            ->whereBetween('created_at', [$start, $end])
            ->orderBy('created_at', 'desc')->get();
        foreach ($logs as $item) {
            $item->id_user = User::where('id', $item->id_user)->first()->name;
        }
        return response()->json($logs);
    }
    public function get_template(Request $request)
    {
        $id_project = $request->id;
        $result = ProjectsColumnsTemplate::where(
            [
                'id_project' => $id_project,
                'id_user' => Auth::user()->id
            ]
        )->get([
            'id',
            'name'
        ]);

        return response()->json($result);
    }
    public function delete_template(Request $request)
    {
        $id_project = $request->id;
        $id_template = $request->template;
        ProjectsColumnsTemplate::where(
            [
                'id' => $id_template,
                'id_project' => $id_project,
                'id_user' => Auth::user()->id
            ]
        )->delete();
    }
    public function save_template(Request $request)
    {
        $id_project = $request->id;
        $template = $request->template;
        $data = $request->data;
        $get_column = json_decode(ProjectsColumn::where('id', $id_project)->first()->data);
        // combine data and get_column
        $data = array_map(function ($v1, $v2) {
            // merge to 1 array
            // if $v1->name == $v2->name then merge
            return (object) array_merge((array) $v1, (array) $v2);
        }, $get_column, $data);
        // dd($data);

        // update
        ProjectsColumnsTemplate::where(
            [
                'id' => $template,
                'id_project' => $id_project,
                'id_user' => Auth::user()->id
            ]
        )->update([
            'data' => json_encode($data)
        ]);
    }
    public function new_template(Request $request)
    {
        $id_project = $request->id;
        $name = $request->template_name;
        $data = $request->template;

        $get_column = json_decode(ProjectsColumn::where('id', $id_project)->first()->data);

        // combine data and get_column
        $data = array_map(function ($v1, $v2) {
            // merge to 1 array
            return (object) array_merge((array) $v1, (array) $v2);
        }, $data, $get_column);

        // insert new template
        $template = new ProjectsColumnsTemplate();
        $template->id_project = $id_project;
        $template->id_user = Auth::user()->id;
        $template->name = $name;
        $template->data = json_encode($data);
        $template->save();
    }

    public function import_data(Request $request)
    {
        ini_set('display_errors', 1);
        // max execute time
        ini_set('max_execution_time', 0);
        $_id_project = $request->id_project;
        $file = $request->file('file');
        $contents = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $contents = str_replace(array("\r\n", "\n\r", "\n", "\r"), ',', $contents);
        // print_r($contents);die;
        // remove first column
        // if ($_id_project == 2) {
        $contents = array_slice($contents, 1);
        // }

        $_header = array_shift($contents);
        $_header = str_replace("\r\n", "", $_header);
        $header = explode(";", $_header);
        $body = [];
        // force to 357 length of array separate by ;

        foreach ($contents as $line) {
            $line = str_replace("\r\n", "", $line);
            $body[] = explode(";", $line);
        }
        $processed = 0;
        $unprocessed = 0;
        
        // dd($body[1]);
        foreach ($body as $item) {

            if (count($header) != count($item)) {
                // if > header
                if(count($item) > count($header)){
                    $item = array_slice($item, 0, count($header));
                }

                // if < header
                if(count($item) < count($header)){
                    $item = array_pad($item, count($header), '');
                }
            }
                
            // force length $item to length $header
            // dd(cou   nt($item));
            $data = array_combine($header, $item);
            // check $data['so_id'] is exist or not
            // $check = ProjectsData::where([
            //     'id_project' => $_id_project,
            //     'so_id' => $data['so_id']
            // ])->first();

            // if ($check) {
            //     $unprocessed += 1;
            //     continue;
            // }

            if ($_id_project == 1) {
                // check if is date ntp_spmk
                $chck = date('Y-m-d', strtotime($data['ntp_spmk_assignment']));
                if ($chck == '1970-01-01') {
                    $unprocessed += 1;
                    continue;
                }
                $system_id = "TOW-" . date('Ymd-His') . "-" . rand(1000, 9999);
            } else if ($_id_project == 2) {
                $chck = date('Y-m-d', strtotime($data['spk_ntp']));
                if ($chck == '1970-01-01') {
                    $unprocessed += 1;
                    continue;
                }
                $system_id = "FIB-" . date('Ymd-His') . "-" . rand(1000, 9999);
            }
            $project_task_name = ProjectsTaskName::where('id_project', $_id_project)->get();
            foreach ($project_task_name as $item2) {
                if($_id_project == 1){
                    $type = '';
                    // dd($data);
                    if ($data['project_type'] == 'COLO') {
                        $type = 'colocation';
                    } else {
                        $type = $data['project_type'];
                    }
                    $type = strtolower($type);
                    $status = 0;
                    if ($item2->category == $type) {
                        $status = 1;
                    }
                    if ($type == 'turnkey') {
                        if ($item2->category == 'cme') {
                            $status = 1;
                        } else if ($item2->category == 'sitac') {
                            $status = 1;
                        }
                    }
                    $project_task = new ProjectsTask();
                    $project_task->id_project = $_id_project;
                    $project_task->system_id = $system_id;
                    $project_task->task = $item2->todo;
                    $project_task->milestone = $item2->milestone;
                    $project_task->active = $status;
                    $project_task->category = $item2->category;
                    $project_task->name = $item2->name;
                    $project_task->save();
                }else{
                    $status = 0;
                    // if item2 in array $data
                    // dd($header);
                    if (in_array($item2->name, $header)) {
                        $status = 1;
                    }
                    // if($item2->)
                    $project_task = new ProjectsTask();
                    $project_task->id_project = $_id_project;
                    $project_task->system_id = $system_id;
                    $project_task->task = $item2->todo;
                    $project_task->milestone = $item2->milestone;
                    $project_task->active = $status;
                    $project_task->category = $item2->category;
                    $project_task->name = $item2->name;
                    $project_task->save();
                }
            }
            if ($_id_project == 1) {
                // get first index
                $date = date('Y-m-d', strtotime($data['ntp_spmk_assignment']));
                // if date is not valid
                if ($date == '1970-01-01') {
                    $date = null;
                }
                $data['ntp_spmk_assignment'] = $date;
                foreach ($project_task_name as $item2) {
                    // actual . $item2->name

                    $check_milestone_csv = @$data['actual_'.$item2->name] ? $data['actual_'.$item2->name] : '';
                    // dd($check_milestone_csv);
                    if ($check_milestone_csv != '') {
                        ProjectsTask::where([
                            'task' => $item2->todo,
                            'system_id' => $system_id
                        ])->update([
                            'is_import' => 1,
                        ]);
                    }
                }
            }
            if ($_id_project == 2) {
                // get first index
                $date = date('Y-m-d', strtotime($data['spk_ntp']));
                // if date is not valid
                if ($date == '1970-01-01') {
                    $date = null;
                }
                $data['spk_ntp'] = $date;
                // $task = ProjectsTask::where('system_id', $system_id)->get();
                foreach ($project_task_name as $item2) {
                    $check_milestone_csv = @$data[$item2->name] ? $data[$item2->name] : '';
                    if ($check_milestone_csv != '') {
                        ProjectsTask::where([
                            'task' => $item2->todo,
                            'system_id' => $system_id
                        ])->update([
                            'is_import' => 1,
                        ]);
                    }
                }
            }
            // dd($data);


            $data['system_id'] = $system_id;
            $project_data = new ProjectsData();
            $project_data->system_id = $system_id;
            $project_data->id_project = $_id_project;
            $project_data->so_id = @$data['so_id'] ? $data['so_id'] : (@$data['sonumb'] ? $data['sonumb'] : '');
            $project_data->data = json_encode($data);
            $project_data->save();
            $processed += 1;
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Imported data successfully',
            'processed' => $processed,
            'unprocessed' => $unprocessed,
        ]);
    }
    // public function import_data(Request $request)
    // {
    //     ini_set('display_errors', 1);
    //     $_id_project = $request->id_project;
    //     $file = $request->file('file');
    //     $contents = file($file);
    //     $arr = explode(';', $contents[0]);
    //     // { "label": "Project", "name": "project", "editable": true, "autosize": true, "edittype": "text" },
    //     $data = [];
    //     $text = '';
    //     foreach ($arr as $item) {
    //         // clean string from whitespace first
    //         $item = trim($item);
    //         $name = strtolower(str_replace(' ', '_', $item));
    //         // if name contains "/" then replace with "_"
    //         if (strpos($name, '/') !== false) {
    //             $name = str_replace('/', '_', $name);
    //         }
    //         // if name contains "-" then replace with "_"
    //         if (strpos($name, '-') !== false) {
    //             $name = str_replace('-', '_', $name);
    //         }
    //         // if name contains "(" then replace with "_"
    //         if (strpos($name, '(') !== false) {
    //             $name = str_replace('(', '_', $name);
    //         }
    //         // if name contains ")" then replace with "_"
    //         if (strpos($name, ')') !== false) {
    //             $name = str_replace(')', '_', $name);
    //         }
    //         // if name contains "." then replace with "_"
    //         if (strpos($name, '.') !== false) {
    //             $name = str_replace('.', '_', $name);
    //         }
    //         // if name contains "," then replace with "_"
    //         if (strpos($name, ',') !== false) {
    //             $name = str_replace(',', '_', $name);
    //         }
    //         // if name contains """ then replace with ""
    //         if (strpos($name, '"') !== false) {
    //             $name = str_replace('"', '', $name);
    //         }
    //         // check unique name from array
    //         if (in_array(strtolower(str_replace(' ', '_', $item)), array_column($data, 'name'))) {
    //             $name = strtolower(str_replace(' ', '_', $item)) .'_'. rand(1, 9999);
    //         }

    //         // output separate with ;
            
    //         $data[] = [
    //             'label' => $item,
    //             'name' => $name,
    //             'editable' => true,
    //             'autosize' => true,
    //             'edittype' => 'text'
    //         ];
    //         $text .= ';'.$name;

    //     }
    //     // dd($text);
    //     // print_r($data);die;
    //     // json encode
    //     // print_r($text);die;
    //     // clean string from whitespace first from $text
    //     $newString = mb_convert_encoding($data, "UTF-8", "auto");
    //     // dd($newString);
    //     return response()->json([
    //         'status' => 'success',
    //         'message' => 'Imported data successfully',
    //         'data' => $newString,
    //         'text' => $text
    //     ]);
    // }

    public function add(Request $request)
    {
        $data = $request->query();
        $_id_project = $data['_id_project'];
        unset($data['_id_project']);
        unset($data['oper']);
        unset($data['id']);
        if ($_id_project == 1) {
            $system_id = "TOW-" . date('Ymd-His') . "-" . rand(1000, 9999);
        } else if ($_id_project == 2) {
            $system_id = "FIB-" . date('Ymd-His') . "-" . rand(1000, 9999);
        } else if ($_id_project == 3) {
            $system_id = "SUB-" . date('Ymd-His');
            $data['username'] = strtolower(explode(' ', $data['fullname'])[0]) . date('ymd-His');
            $data['password'] = substr(md5(rand()), 0, 8);
        } else if ($_id_project == 4) {
            $system_id = "PT-" . date('Ymd-His');
        }
        $data['system_id'] = $system_id;
        $project_data = new ProjectsData();
        $project_data->system_id = $system_id;
        $project_data->id_project = $_id_project;
        if (@$data['so_id']) {
            $project_data->so_id = $data['so_id'];
        }
        $project_data->data = json_encode($data);
        $project_data->save();


        if ($_id_project == 1 || $_id_project == 2) {
            // get projects task name
            $project_task_name = ProjectsTaskName::where('id_project', $_id_project)->get();
            // loop
            foreach ($project_task_name as $item) {
                if($_id_project == 1){
                    $type = '';
                    if ($data['project_type'] == 'COLO') {
                        $type = 'colocation';
                    } else {
                        $type = $data['project_type'];
                    }
                    $type = strtolower($type);
                    $status = 0;
                    if ($item->category == $type) {
                        $status = 1;
                    }
                    if ($type == 'turnkey') {
                        if ($item->category == 'cme') {
                            $status = 1;
                        } else if ($item->category == 'sitac') {
                            $status = 1;
                        }
                    }
                }else{
                    $status = 0;
                    if ($item->category == $data['project_type']) {
                        $status = 1;
                    }
                }
                $project_task = new ProjectsTask();
                $project_task->id_project = $_id_project;
                $project_task->system_id = $system_id;
                $project_task->task = $item->todo;
                $project_task->name = $item->name;
                $project_task->milestone = $item->milestone;
                $project_task->active = $status;
                $project_task->category = $item->category;
                $project_task->save();
            }
        } else if ($_id_project == 3) {
            $subcon_user = new SubconUser();
            $subcon_user->username = $data['username'];
            $subcon_user->password = $data['password'];
            $subcon_user->role = strtolower($data['role']);
            $subcon_user->project_id = $project_data->id;
            $subcon_user->save();
        }
    }

    public function add_column(Request $request)
    {
        $data = $request->post();
        $get_column = ProjectsColumn::where('id', $data['id'])->first();
        $column = json_decode($get_column->data);

        if (in_array($data['data']['name'], array_column($column, 'name'))) {
            return response()->json([
                'message' => 'Name already exist'
            ], 400);
        }
        $column[] = (object) $data['data'];
        // dd($column);
        // $get_column = ProjectsColumn::where('id', $data['id'])->first();
        $get_column->data = json_encode($column);
        $get_column->save();
        return response($get_column);
    }
    public function update_column(Request $request)
    {
        $data = $request->post();
        $get_column = ProjectsColumn::where('id', $data['id'])->first();
        $column = json_decode($get_column->data);
        // search by name
        $column = array_map(function ($v) use ($data) {
            if ($v->name == $data['name']) {
                // delete all $v and replace with $data['data']
                $v = (object) $data['data'];
            }
            return $v;
        }, $column);
        $get_column->data = json_encode($column);
        $get_column->save();
        return response($get_column);
    }
    // function array_move(arr, old_index, new_index) {
    //     if (new_index >= arr.length) {
    //         var k = new_index - arr.length + 1;
    //         while (k--) {
    //             arr.push(undefined);
    //         }
    //     }
    //     arr.splice(new_index, 0, arr.splice(old_index, 1)[0]);
    //     return arr; // for testing
    // };
    // to php

    public function move_up_column(Request $request)
    {
        $data = $request->post();
        $get_column = ProjectsColumn::where('id', $data['id'])->first();
        $column = json_decode($get_column->data);
        // search and get index of name
        $index = array_search($data['name'], array_column($column, 'name'));
        $index_replaced = $index - 1;
        // -1 index and +1 index
        $new = $column;
        $new[$index - 1] = $column[$index];
        $new[$index] = $column[$index - 1];

        $get_column->data = json_encode($new);
        $get_column->save();
        return response($get_column);
    }

    public function move_down_column(Request $request)
    {
        $data = $request->post();
        $get_column = ProjectsColumn::where('id', $data['id'])->first();
        $column = json_decode($get_column->data);
        // search and get index of name
        $index = array_search($data['name'], array_column($column, 'name'));
        $index_replaced = $index - 1;
        // -1 index and +1 index
        $new = $column;
        $new[$index + 1] = $column[$index];
        $new[$index] = $column[$index + 1];

        $get_column->data = json_encode($new);
        $get_column->save();
        return response($get_column);
    }
    public function delete_column(Request $request)
    {
        $id = $request->get('id');
        $name = $request->get('name');
        $get_column = ProjectsColumn::where('id', $id)->first();
        $column = json_decode($get_column->data);
        $column = array_filter($column, function ($v) use ($name) {
            return $v->name != $name;
        });

        $column = array_values($column);

        // dd($column);
        // $get_column = ProjectsColumn::where('id', $data['id'])->first();
        $get_column->data = json_encode($column);
        $get_column->save();
        return response($get_column);
    }
    public function column(Request $request)
    {
        // delete projects_columns id 1 & 2
        // ProjectsColumn::where('id', 1)->delete();
        // ProjectsColumn::where('id', 2)->delete();
        // DB::statement($data);  

        // return true;
        $id = $request->id;
        $template = $request->template;
        if (@$template == "false" || @$template == false || @$template == null || @$template == 'null') {
            $project_column = json_decode(ProjectsColumn::where('id', $id)->first()->data);
        } else {
            $project_column = json_decode(ProjectsColumnsTemplate::where('id', $template)->first()->data);
        }
        return response($project_column);
    }

    // update
    public function update(Request $request)
    {
        $data = $request->query();
        $id_project = $data['_id_project'];
        $system_id = $data['system_id'];

        if(@!$system_id){
            return $this->add($request);
        }
        unset($data['id']);
        unset($data['_id_project']);
        unset($data['oper']);
        $project_data = ProjectsData::where([
            'id_project' => $id_project,
            'system_id' => $system_id
        ])->first();
        if (@$data['project_type']) {
            $task = ProjectsTask::where('system_id', $system_id)->get();
            foreach ($task as $item) {
                if ($data['project_type'] == 'SITAC' && $item->category == 'colocation') {
                    $item->active = 0;
                } else if ($data['project_type'] == 'SITAC' && $item->category == 'cme') {
                    $item->active = 0;
                } else if ($data['project_type'] == 'SITAC' && $item->category == 'sitac') {
                    $item->active = 1;
                } else if ($data['project_type'] == 'CME' && $item->category == 'colocation') {
                    $item->active = 0;
                } else if ($data['project_type'] == 'CME' && $item->category == 'cme') {
                    $item->active = 1;
                } else if ($data['project_type'] == 'CME' && $item->category == 'sitac') {
                    $item->active = 0;
                } else if ($data['project_type'] == 'COLO' && $item->category == 'cme') {
                    $item->active = 0;
                } else if ($data['project_type'] == 'COLO' && $item->category == 'sitac') {
                    $item->active = 0;
                } else if ($data['project_type'] == 'COLO' && $item->category == 'colocation') {
                    $item->active = 1;
                } else if ($data['project_type'] == 'Turnkey' && $item->category == 'cme') {
                    $item->active = 1;
                } else if ($data['project_type'] == 'Turnkey' && $item->category == 'sitac') {
                    $item->active = 1;
                } else if ($data['project_type'] == 'Turnkey' && $item->category == 'colocation') {
                    $item->active = 0;
                }
                $item->save();
            }
        }

        if($id_project == 1){
            $data['consumed_subcon'] = @$data['consumed_subcon'] != '-' ? str_replace('.', '', @$data['consumed_subcon']) : 0;
            $data['consumed_material'] = @$data['consumed_material'] != '-' ? str_replace('.', '', @$data['consumed_material']) : 0;
            $data['consumed_delivery'] = @$data['consumed_delivery'] != '-' ? str_replace('.', '', @$data['consumed_delivery']) : 0;
            $data['consumed_expenses'] = @$data['consumed_expenses'] != '-' ? str_replace('.', '', @$data['consumed_expenses']) : 0;
            
            $data['consumed_subcon'] = @$data['consumed_subcon'] ? str_replace('.', '', @$data['consumed_subcon']) : 0;
            $data['consumed_material'] = @$data['consumed_material'] ? str_replace('.', '', @$data['consumed_material']) : 0;
            $data['consumed_delivery'] = @$data['consumed_delivery'] ? str_replace('.', '', @$data['consumed_delivery']) : 0;
            $data['consumed_expenses'] = @$data['consumed_expenses'] ? str_replace('.', '', @$data['consumed_expenses']) : 0;
            $data['total_consumed_budget'] = (int) $data['consumed_subcon'] + (int) $data['consumed_material'] + (int) $data['consumed_delivery'] + (int) $data['consumed_expenses'];
            
            $data['consumed_delivery'] = number_format($data['consumed_delivery'], 0, ',', '.');
            $data['consumed_subcon'] = number_format($data['consumed_subcon'], 0, ',', '.');
            $data['consumed_material'] = number_format($data['consumed_material'], 0, ',', '.');
            $data['consumed_expenses'] = number_format($data['consumed_expenses'], 0, ',', '.');
            $data['total_consumed_budget'] = number_format($data['total_consumed_budget'], 0, ',', '.');
            // remove . from $data['po_in_']
            $data['po_in_'] = str_replace('.', '', @$data['po_in_']);
            // calculate po_in_ with top_1 % and save to amount_top_1
            $amount_top_1 = 0;
            $amount_top_2 = 0;
            $amount_top_3 = 0;
            $amount_top_4 = 0;
            $amount_top_5 = 0;
            $amount_top_6 = 0;
            if (@$data['po_in_'] && @strpos($data['top_1'], '%')) {
                $data['amount_top_1'] = (int) $data['po_in_'] * str_replace('%', '', $data['top_1']) / 100;
                $amount_top_1 = $data['amount_top_1'];
                $data['amount_top_1'] = number_format($data['amount_top_1'], 0, ',', '.');
            }
            if (@$data['po_in_'] && @strpos($data['top_2'], '%')) {
                $data['amount_top_2'] = (int) $data['po_in_'] * str_replace('%', '', $data['top_2']) / 100;
                $amount_top_2 = $data['amount_top_2'];
                $data['amount_top_2'] = number_format($data['amount_top_2'], 0, ',', '.');
            }
            if (@$data['po_in_'] && @strpos($data['top_3'], '%')) {
                $data['amount_top_3'] = (int) $data['po_in_'] * str_replace('%', '', $data['top_3']) / 100;
                $amount_top_3 = $data['amount_top_3'];
                $data['amount_top_3'] = number_format($data['amount_top_3'], 0, ',', '.');
            }
            if (@$data['po_in_'] && @strpos($data['top_4'], '%')) {
                $data['amount_top_4'] = (int) $data['po_in_'] * str_replace('%', '', $data['top_4']) / 100;
                $amount_top_4 = $data['amount_top_4'];
                $data['amount_top_4'] = number_format($data['amount_top_4'], 0, ',', '.');
            }
            if (@$data['po_in_'] && @strpos($data['top_5'], '%')) {
                $data['amount_top_5'] = (int) $data['po_in_'] * str_replace('%', '', $data['top_5']) / 100;
                $amount_top_5 = $data['amount_top_5'];
                $data['amount_top_5'] = number_format($data['amount_top_5'], 0, ',', '.');
            }
            if (@$data['po_in_'] && @strpos($data['top_6'], '%')) {
                $data['amount_top_6'] = (int) $data['po_in_'] * str_replace('%', '', $data['top_6']) / 100;
                $amount_top_6 = $data['amount_top_6'];
                $data['amount_top_6'] = number_format($data['amount_top_6'], 0, ',', '.');
            }
            $data['invoice_amount__term_i_'] = $data['amount_top_1'];
            $data['terms_i'] = $data['top_1'];
    
            $data['invoice_amount__term_ii_'] = $data['amount_top_2'];
            $data['terms_ii'] = $data['top_2'];
    
            $data['invoice_amount__term_iii_'] = $data['amount_top_3'];
            $data['terms_iii'] = $data['top_3'];
    
            $data['invoice_amount__term_iv_'] = $data['amount_top_4'];
            $data['terms_iv'] = $data['top_4'];
    
            $data['invoice_amount__term_v_'] = $data['amount_top_5'];
            $data['terms_v'] = $data['top_5'];
    
            $data['invoice_amount__term_vi_'] = $data['amount_top_6'];
            $data['terms_vi'] = $data['top_6'];
    
            $data['progress'] = ((int) $data['top_1'] + (int) $data['top_2'] + (int) $data['top_3'] + (int) $data['top_4'] + (int) $data['top_5'] + (int) $data['top_6']). '%';
            
            $data['invoiced_total'] = $amount_top_1 + $amount_top_2 + $amount_top_3 + $amount_top_4 + $amount_top_5 + $amount_top_6;
            
            $data['outstanding'] = (int) $data['po_in_'] - (int) $data['invoiced_total'];
            $data['outstanding'] = number_format($data['outstanding'], 0, ',', '.');
            $data['invoiced_total'] = number_format($data['invoiced_total'], 0, ',', '.');
            if(@$data['po_in_']){
                $data['po_in_'] = number_format($data['po_in_'], 0, ',', '.');
            }
    
            if(@$data['plan_t1']){
                $data['week_plan_t1'] = "W".Date('W', strtotime($data['plan_t1'])) . "-" . date('Y', strtotime($data['plan_t1']));
                $data['month_plan_t1'] = date('M-y', strtotime($data['plan_t1']));
            }
    
            if(@$data['plan_t2']){
                $data['week_plan_t2'] = "W".Date('W', strtotime($data['plan_t2'])) . "-" . date('Y', strtotime($data['plan_t2']));
                $data['month_plan_t2'] = date('M-y', strtotime($data['plan_t2']));
            }
    
            if(@$data['plan_t3']){
                $data['week_plan_t3'] = "W".Date('W', strtotime($data['plan_t3'])) . "-" . date('Y', strtotime($data['plan_t3']));
                $data['month_plan_t3'] = date('M-y', strtotime($data['plan_t3']));
            }
    
            if(@$data['plan_t4']){
                $data['week_plan_t4'] = "W".Date('W', strtotime($data['plan_t4'])) . "-" . date('Y', strtotime($data['plan_t4']));
                $data['month_plan_t4'] = date('M-y', strtotime($data['plan_t4']));
            }
    
            if(@$data['plan_t5']){
                $data['week_plan_t5'] = "W".Date('W', strtotime($data['plan_t5'])) . "-" . date('Y', strtotime($data['plan_t5']));
                $data['month_plan_t5'] = date('M-y', strtotime($data['plan_t5']));
            }
    
            if(@$data['plan_t6']){
                $data['week_plan_t6'] = "W".Date('W', strtotime($data['plan_t6'])) . "-" . date('Y', strtotime($data['plan_t6']));
                $data['month_plan_t6'] = date('M-y', strtotime($data['plan_t6']));
            }
            $data['week_plan_revenue'] = "W".Date('W', strtotime($data['plan_revenue'])) . "-" . date('Y', strtotime($data['plan_revenue']));
            $data['month_plan_revenue'] = date('M-y', strtotime($data['plan_revenue']));
            
    
        }
        if($id_project == 3){
            // if username not unique then return error
            // where and where
            $check_username = SubconUser::where('username', $data['username'])->where('project_id', '!=', $project_data->id)->first();
            if($check_username){
                return response()->json([
                    'message' => 'Username already exist'
                ], 400);
            }
            // update subcon_users table
            $subcon_user = SubconUser::where('project_id', $project_data->id)->first();
            $subcon_user->username = $data['username'];
            $subcon_user->password = $data['password'];


            // save 
            $subcon_user->save();
        }
        
        $this->log_row($id_project, $system_id, $data, $project_data->data);
        $project_data->data = json_encode($data);
        $project_data->save();

        // reset session
        if(session('pt')){
            session()->forget('pt');
            session()->forget('pf');
            session()->forget('pta');
            session()->forget('pfa');
            session()->forget('ptf');
            session()->forget('pff');
        }

        return response()->json(['success' => true]);
    }
    public function delete(Request $request)
    {
        $data = $request->query();
        $id_project = $data['_id_project'];
        $system_id = $data['system_id'];

        $project_data = ProjectsData::where([
            'id_project' => $id_project,
            'system_id' => $system_id
        ])->first();
        $project_data->deleted = true;
        $project_data->save();
        return response()->json(['success' => true]);
    }

    public function log_row($id_project, $system_id, $new_data, $old_data)
    {
        $original = (array) json_decode($old_data);
        // original to array
        $diff = array_diff_assoc($new_data, $original);
        $before_log = [];
        $after_log = [];
        if ($diff) {
            foreach ($diff as $key => $value) {
                $before_log[$key] = @$original[$key] ? $original[$key] : null;
                $after_log[$key] = $value;
            }
        }
        $projects_log = new ProjectsLog();
        $projects_log->id_user = Auth::user()->id;
        $projects_log->id_project = $id_project;
        $projects_log->system_id = $system_id;
        $projects_log->before = json_encode($before_log);
        $projects_log->after = json_encode($after_log);
        $projects_log->save();
        return true;
    }

    public function get_project($id_user, $role)
    {
        $data = [];
        // where exclude 3
        $projects = ProjectsData::where('id_project', 2)->orwhere('id_project', 1)->get();
        foreach ($projects as $item) {
            $item->data = json_decode($item->data);
            $item->owner = json_decode($item->owner);
            $item->subcon = json_decode($item->subcon);
            if ($item->id_project == 2) {
                if ($role == 'subcon') {
                    if ($item->subcon == null) {
                        continue;
                    }
                    foreach ($item->subcon as $key => $value) {
                        if ($value == $id_user) {
                            $item->todo = ProjectsTask::where('system_id', $item->system_id)->get();
                            $data[] = $item;
                        }
                    }
                } else if ($role == 'owner') {
                    if ($item->owner == null) {
                        continue;
                    }
                    foreach ($item->owner as $key => $value) {
                        if ($value == $id_user) {
                            $item->todo = ProjectsTask::where('system_id', $item->system_id)->get();
                            $data[] = $item;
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
                                $item->todo = ProjectsTask::where([
                                    'system_id' => $item->system_id,
                                    'category' => 'cme',
                                    'active' => 1
                                ])->get();
                                if (count($item->todo) == 0) {
                                    $item->todo = ProjectsTask::where([
                                        'system_id' => $item->system_id,
                                        'category' => 'colocation',
                                        'active' => 1
                                    ])->get();
                                }
                                $data[] = $item;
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
                                $item->todo = ProjectsTask::where([
                                    'system_id' => $item->system_id,
                                    'category' => 'sitac'
                                ])->get();
                                $data[] = $item;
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
                                $item->todo = ProjectsTask::where([
                                    'system_id' => $item->system_id,
                                    'category' => 'colocation'
                                ])->get();
                                $data[] = $item;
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
                                $item->todo = ProjectsTask::where([
                                    'system_id' => $item->system_id,
                                    'category' => 'cme',
                                    'active' => 1
                                ])->get();
                                if (count($item->todo) == 0) {
                                    $item->todo = ProjectsTask::where([
                                        'system_id' => $item->system_id,
                                        'category' => 'colocation',
                                        'active' => 1
                                    ])->get();
                                }
                                $data[] = $item;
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
                                $item->todo = ProjectsTask::where([
                                    'system_id' => $item->system_id,
                                    'category' => 'sitac'
                                ])->get();
                                $data[] = $item;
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
                                $item->todo = ProjectsTask::where([
                                    'system_id' => $item->system_id,
                                    'category' => 'colocation'
                                ])->get();
                                $data[] = $item;
                                $found = true;
                            }
                        }
                    }
                }
            }
        }
        return response([
            'status' => 200,
            'data' => $data
        ]);
    }

    public function detail_project($id)
    {
        // where id_project 1 & 2
        $projects = ProjectsTask::where('id', $id)->first();
        $projects->data = json_decode($projects->data);
        return response($projects);
    }
    public function upload_project($id)
    {
        // get files[] payload
        $files = $_FILES['files'];
        $type = $_POST['type'];
        $milestone = $_POST['milestone'];
        $system_id = $_POST['system_id'];
        $data = '';
        foreach ($files['name'] as $key => $value) {
            $name = $files['name'][$key];
            // get extension
            $ext = explode('.', $name);
            $ext = end($ext);

            $path = storage_path('projects/' . $type . '/' . $system_id . '/' . $milestone);
            if (!File::exists($path)) {
                // create folder
                File::makeDirectory($path, 0777, true, true);
            }
            $filename = $milestone . '_' . $system_id . '_' . Date('YmdHis') . '.' . $ext;

            // move file to storage
            move_uploaded_file($files['tmp_name'][$key], $path . '/' . $filename);
            $data .= $filename . ',';
        }

        $projects = ProjectsTask::where('id', $id)->first();
        $projects->attachment .= $data;
        $projects->upload_date = Date('Y-m-d H:i:s');
        $projects->save();

        return response($projects);
    }

    public function status(Request $request)
    {
        $limit = $request->limit;
        $offset = $request->offset;
        $search = $request->search;
        $data = ProjectsData::where(function ($query) {
            $query->where('id_project', '=', 2)
            ->orWhere('id_project', '=', 1);
        });
        if ($search) {
            $data->where('data', 'like', '%'.$search.'%');
        }
        // $data->orwhere('id_project', 1);
        $data->limit($limit);
        // search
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
        $total_data = ProjectsData::where(function ($query) {
            $query->where('id_project', '=', 2)
            ->orWhere('id_project', '=', 1);
        });
        if ($search) {
            $total_data->where('system_id', 'like', '%' . $search . '%');
        }
        // count
        $total_data = $total_data->count();
        $return = [
            'data' => $data,
            'task' => ProjectsTaskName::get(),
            'page' => ceil($offset / $limit),
            'total' => ceil($total_data / $limit),
            'limit' => $limit,
            'all' => $total_data,
            'pending' => ProjectsData::where('id_project', 2)->orwhere('id_project', 1)->where('status', 'PENDING')->count(),
            'completed' => ProjectsData::where('id_project', 2)->orwhere('id_project', 1)->where('status', 'COMPLETED')->count(),
        ];
        // 
        return response()->json($return);
    }

    public function tp(Request $request)
    {
        // ProjectsColumn
        $data = ProjectsColumn::where('id', 1)->first();
        $data->data = json_decode($data->data);
        $tp = [];
        foreach ($data->data as $item) {
            if ($item->name == 'tp') {
                // Protelindo:Protelindo; Indosat:Indosat; Colo:Colo; Centratama:Centratama; TBG:TBG
                // dd($item->editoptions->value);
                // split to array
                $tp = explode(';', $item->editoptions->value);
                // remove after : 
                foreach ($tp as $key => $value) {
                    // remove first space
                    $tp[$key] = explode(':', ltrim($value))[0];
                }
            }
        }
        return response()->json($tp);
    }

    public function project_type(Request $request)
    {
        // ProjectsColumn
        $data = ProjectsColumn::where('id', 1)->first();
        $data->data = json_decode($data->data);
        $project_type = [];
        foreach ($data->data as $item) {
            if ($item->name == 'project_type') {
                $project_type = explode(';', $item->editoptions->value);
                // remove after : 
                foreach ($project_type as $key => $value) {
                    // remove first space
                    $project_type[$key] = explode(':', ltrim($value))[0];
                }
            }
        }
        return response()->json($project_type);
    }

    public function achievement(Request $request)
    {
        $tp = $request->tp;
        $id_project = $request->id_project;
        $date = $request->date;

        $taskName = ProjectsTaskName::where('id_project', $id_project)->get();
        // get range week from start to end
        $week_first = Date('W', strtotime($date . '-01'));
        $week_last = Date('W', strtotime($date . '-' . Date('t', strtotime($date))));
        // from week_last - week_first to array week
        $week = [];
        for ($i = $week_first; $i <= $week_last; $i++) {
            $week[] = $i;
        }
        $data = ProjectsData::where('id_project', $id_project)->get();
        $return = [];
        foreach ($taskName as $item) {
            // loop week 
            $weeks = [];
            foreach ($week as $item_date) {
                $weeks[] = [
                    'week' => $item_date,
                    'plan' => 0,
                    'actual' => 0,
                    'gap' => 0,
                    'progress' => 0
                ];
            }
            $plan = 0;
            $actual = 0;
            foreach ($data as $item2) {
                // check tp from $item2->data
                $check = json_decode($item2->data, true);
                // $item2->data->tp if same with tp
                if ($check['tp'] != $tp) {
                    continue;
                }
                // ProjectTask where date range
                // task where plan_date & actual_date
                $task = ProjectsTask::where([
                    'system_id' => $item2->system_id,
                    'category' => $item->category,
                    'active' => 1
                ])->whereBetween('plan_date', [
                    $date . '-01',
                    $date . Date('-t', strtotime($date))
                ])->get();
                if (!$task) {
                    continue;
                }
                foreach ($task as $item3) {
                    if ($item->milestone == $item3->milestone && $item->category == $item3->category) {
                        // check if weeks in plan_date 
                        if (@$item3->plan_date) {
                            if (in_array(Date('W', strtotime($item3->plan_date)), $week)) {
                                foreach ($weeks as $key => $value) {
                                    if ($value['week'] == Date('W', strtotime($item3->plan_date))) {
                                        $weeks[$key]['plan']++;
                                    }
                                }
                            }
                            $plan++;
                        }
                        if (@$item3->actual_date) {
                            if (in_array(Date('W', strtotime($item3->plan_date)), $week)) {
                                foreach ($weeks as $key => $value) {
                                    if ($value['week'] == Date('W', strtotime($item3->plan_date))) {
                                        $weeks[$key]['actual']++;
                                    }
                                }
                            }
                            $actual++;
                        }
                    }
                }
            }
            $progress = 0;
            if ($plan != 0) {
                $progress = round(($actual / $plan) * 100, 2);
            }
            // check $weeks gap and progress
            foreach ($weeks as $key => $value) {
                $weeks[$key]['gap'] = $value['plan'] - $value['actual'];
                if ($value['plan'] != 0) {
                    $weeks[$key]['progress'] = round(($value['actual'] / $value['plan']) * 100, 2);
                }
            }
            $return[] = [
                "milestone" => $item->milestone,
                "plan" => $plan,
                "actual" => $actual,
                "gap" => $plan - $actual,
                "progress" => $progress,
                "weeks" => $weeks
            ];
        }
        // 
        return response()->json([
            'data' => $return,
            'week' => $week,
            'month' => Date('F', strtotime($date)),
        ]);
    }

    public function acceptance(Request $request)
    {
        $tp = $request->tp;
        $id_project = $request->id_project;
        $date = $request->date;

        // get range week from start to end
        $week_first = Date('W', strtotime($date . '-01'));
        $week_last = Date('W', strtotime($date . '-' . Date('t', strtotime($date))));
        // from week_last - week_first to array week
        $week = [];
        for ($i = $week_first; $i <= $week_last; $i++) {
            $week[] = $i;
        }
        $data = ProjectsData::where('id_project', $id_project)->get();
        $return = [];

        // get acceptance
        $data_acceptance = [];
        // loop 6x 
        for ($i = 1; $i <= 6; $i++) {
            $weeks = [];
            foreach ($week as $item_date) {
                $weeks[] = [
                    'week' => $item_date,
                    'plan' => 0,
                    'invoice' => 0
                ];
            }
            $acceptance = [
                "name" => "Term " . $i,
                "plan" => 0,
                "invoice" => 0,
                "outstanding" => 0,
                "weeks" => []
            ];
            foreach ($data as $item) {
                $data = @json_decode($item->data, true) ? json_decode($item->data, true) : [];
                if (@$data['tp'] == $tp) {
                    $check_task = ProjectsTask::where([
                        'system_id' => $item->system_id,
                        'status' => 'COMPLETED',
                        'active' => 1
                    ])->orderBy('plan_date', 'desc')->first();
                    // if not empty 
                    if ($check_task) {
                        // $data->amount_top_1
                        if (@$data['amount_top_' . $i]) {
                            $acceptance['plan'] += (int) $data['amount_top_' . $i];
                        }
                        if (@$data['invoice_amount_term_' . $i]) {
                            $acceptance['invoice'] += (int) $data['invoice_amount_term_' . $i];
                            $acceptance['outstanding'] += (int) $data['amount_top_' . $i] - (int) $data['invoice_amount_term_' . $i];
                        }
                        // add week
                        if (in_array(Date('W', strtotime($check_task->plan_date)), $week)) {
                            foreach ($weeks as $key => $value) {
                                if ($value['week'] == Date('W', strtotime($check_task->plan_date))) {
                                    $weeks[$key]['plan'] += (int) (@$data['amount_top_' . $i] ? $data['amount_top_' . $i] : 0);
                                    $weeks[$key]['invoice'] += (int) (@$data['invoice_amount_term_' . $i] ? $data['invoice_amount_term_' . $i] : 0);
                                }
                            }
                        }
                    }
                }
                // print_r("\n DONE");die;

            }
            $acceptance['weeks'] = $weeks;
            $data_acceptance[] = $acceptance;
        }

        return response()->json([
            'data' => $data_acceptance,
            'week' => $week,
            'month' => Date('F', strtotime($date)),
        ]);
        
    }
    public function filter(Request $request){
        // ini set memmory
        ini_set('memory_limit', '1024M');
        $id = $request->id;
        $filter = $request->filter['name'];
        if($filter == 'ntp_year'){
            // return all date 2000 - now
            $return = [];
            for($i = 2000; $i <= Date('Y'); $i++){
                $return[] = $i;
            }
            return response()->json($return);
            
        }
        $data = ProjectsData::where('id_project', $id)->get();
        $return = [];
        foreach($data as $item){
            $item->data = json_decode($item->data);
            // check if $return already have $item->data->$filter
            if(in_array($item->data->$filter, $return)){
                continue;
            }
            $return[] = $item->data->$filter;
        }
        return response()->json($return);
    }
    public function save_filter(Request $request){
        $id = $request->id;
        $filter = $request->value['name'];
        $value = $request->filter[0];
        
        $data = ProjectsData::where('id_project', $id)
        ->where(function ($query) use ($filter, $value) {
            $query->where('data', 'like', '%"'.$filter.'":"'.$value.'"%')
            ->orWhere('data', 'like', '%"'.$filter.'":"'.$value.'"%');
        })->get();
        return response()->json($data);
    }
}
