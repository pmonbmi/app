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
        // (54, '2023-08-14 12:29:32', NULL, 'Bouwplank', 'plan_bouwplank', 1, 'Bouwplank', NULL, 'colo', NULL),
        // (55, '2023-08-14 12:27:47', NULL, 'Pondasi RBS', 'plan_pondasi_rbs', 1, 'Pondasi RBS', NULL, 'colo', NULL),
        // (56, '2023-08-14 12:27:47', NULL, 'ME / Grounding', 'plan_me_grounding', 1, 'ME / Grounding', NULL, 'colo', NULL),
        // (57, '2023-08-14 12:27:47', NULL, 'RFI', 'plan_rfi', 1, 'RFI', NULL, 'colo', NULL),
        // (58, '2023-08-14 12:27:47', NULL, 'ATP', 'plan_atp', 1, 'ATP', NULL, 'colo', NULL),
        // (59, '2023-08-14 12:27:47', NULL, 'Closing ATP', 'plan_closing_atp', 1, 'Closing ATP', NULL, 'colo', NULL),
        // (60, '2023-08-14 12:27:47', NULL, 'Binder', 'plan_doc_legal_binder', 1, 'Binder', NULL, 'colo', NULL)");
        // DB::statement($data);
        // get proejcts_task_names
        return response()->json($data);
        die;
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
                        // "field": "system_id",
                        if ($item->field == 'so_id') {
                            $item->data = explode('/', $item->data);
                            $item->data = end($item->data);
                            $query->where('data', 'like', '%' . "$item->data" . '%');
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
                    $key = array_search("Survey Done", array_column($task, 'task'));
                    $data->survey_done = @$task[$key]['actual_date'] ? $task[$key]['actual_date'] : '';
                    $key = array_search("MOS Done", array_column($task, 'task'));
                    $data->mos_done = @$task[$key]['actual_date'] ? $task[$key]['actual_date'] : '';
                    $key = array_search("Digging Pole Done", array_column($task, 'task'));
                    $data->digging_pole_done = @$task[$key]['actual_date'] ? $task[$key]['actual_date'] : '';
                    $key = array_search("Civil Work Done", array_column($task, 'task'));
                    $data->civil_work_done = @$task[$key]['actual_date'] ? $task[$key]['actual_date'] : '';
                    $key = array_search("Cable Work Done", array_column($task, 'task'));
                    $data->cable_work_done = @$task[$key]['actual_date'] ? $task[$key]['actual_date'] : '';
                    $key = array_search("RFS Partial Done", array_column($task, 'task'));
                    $data->rfs_partial_done = @$task[$key]['actual_date'] ? $task[$key]['actual_date'] : '';
                    $key = array_search("RFS Done", array_column($task, 'task'));
                    $data->rfs_done = @$task[$key]['actual_date'] ? $task[$key]['actual_date'] : '';
                    $key = array_search("ATP OPR Done", array_column($task, 'task'));
                    $data->atp_opr_done = @$task[$key]['actual_date'] ? $task[$key]['actual_date'] : '';
                    $key = array_search("Email Invitation ATP", array_column($task, 'task'));
                    $data->atp_opr_done = @$task[$key]['actual_date'] ? $task[$key]['actual_date'] : '';
                    $key = array_search("Pra ATP Done", array_column($task, 'task'));
                    $data->atp_opr_done = @$task[$key]['actual_date'] ? $task[$key]['actual_date'] : '';
                    $key = array_search("ATP Done", array_column($task, 'task'));
                    $data->atp_opr_done = @$task[$key]['actual_date'] ? $task[$key]['actual_date'] : '';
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
                    foreach ($task as $item_task) {
                        if ($item_task['is_import']) {
                            $names = str_replace('-', '_', strtolower(str_replace(' ', '_', $item_task['task'])));
                            $data[$names] = null;
                            $data[$names] = 'Done';
                            $data['week_' . $names] = 'Done';
                            $data['plan_' . $names] = 'Done';
                            $data['week_plan_' . $names] = 'Done';
                        } else
                        if ($item_task['active']) {
                            $names = str_replace('-', '_', strtolower(str_replace(' ', '_', $item_task['task'])));
                            $data[$names] = null;
                            if (@$item_task['actual_date']) {
                                $data[$names] = $item_task['actual_date'];
                                $data['week_' . $names] = 'W' . Date('W', strtotime($data[$names]));
                            }
                            if (@$item_task['plan_date']) {
                                $data['plan_' . $names] = $item_task['plan_date'];
                                $data['week_plan_' . $names] = 'W' . Date('W', strtotime($data['plan_' . $names]));
                            }
                        }
                    }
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
                $unprocessed += 1;
                continue;
            }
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
                $system_id = "TOW-" . date('Ymd-His') . "-" . rand(1000, 9999);
            } else if ($_id_project == 2) {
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
        ProjectsColumn::where('id', 1)->delete();
        ProjectsColumn::where('id', 2)->delete();
        $data = DB::raw("INSERT INTO `projects_columns` (`id`, `name`, `version`, `data`, `created_at`, `updated_at`) VALUES (1, 'project_tower', 1, '[\n  {\n    \"name\": \"system_id\",\n    \"label\": \"<i class=\'ri-information-fill text-primary align-bottom\' title=\'Autogenerated by system\'><\\/i>  System ID\",\n    \"width\": \"210\",\n    \"editoptions\": {\n      \"readonly\": \"readonly\"\n    },\n    \"disabled\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Site Status\",\n    \"name\": \"site_status\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Island\",\n    \"name\": \"island\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Region\",\n    \"name\": \"region\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"City/Kab\",\n    \"name\": \"city_kab\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"PONumber\",\n    \"name\": \"ponumber\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"SO ID\",\n    \"name\": \"so_id\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Project ID\",\n    \"name\": \"project_id\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Site ID\",\n    \"name\": \"site_id\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"PIC\",\n    \"name\": \"pic\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Site Name\",\n    \"name\": \"site_name\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Site ID OPR\",\n    \"name\": \"site_id_opr\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Site Name OPR\",\n    \"name\": \"site_name_opr\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"TP\",\n    \"name\": \"tp\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Tenant\",\n    \"name\": \"tenant\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Owner CME\",\n    \"name\": \"owner_cme\",\n    \"autosize\": true,\n    \"edittype\": \"text\",\n    \"width\": \"250\",\n    \"formatter\": \"owner_cme\",\n    \"formatter_custom\": true,\n    \"disabled\": true\n  },\n  {\n    \"label\": \"Subcon CME\",\n    \"name\": \"subcon_cme\",\n    \"edittype\": \"text\",\n    \"formatter\": \"subcon_cme\",\n    \"formatter_custom\": true,\n    \"width\": \"250\",\n    \"autosize\": true,\n    \"disabled\": true\n  },\n  {\n    \"label\": \"Owner SITAC\",\n    \"name\": \"owner_sitac\",\n    \"autosize\": true,\n    \"edittype\": \"text\",\n    \"width\": \"250\",\n    \"formatter\": \"owner_sitac\",\n    \"formatter_custom\": true,\n    \"disabled\": true\n  },\n  {\n    \"label\": \"Subcon SITAC\",\n    \"name\": \"subcon_sitac\",\n    \"autosize\": true,\n    \"edittype\": \"text\",\n    \"width\": \"250\",\n    \"formatter\": \"subcon_sitac\",\n    \"formatter_custom\": true,\n    \"disabled\": true\n  },\n  {\n    \"label\": \"Owner COLO\",\n    \"name\": \"owner_colo\",\n    \"autosize\": true,\n    \"edittype\": \"text\",\n    \"width\": \"250\",\n    \"formatter\": \"owner_colo\",\n    \"formatter_custom\": true,\n    \"disabled\": true\n  },\n  {\n    \"label\": \"Subcon COLO\",\n    \"name\": \"subcon_colo\",\n    \"autosize\": true,\n    \"edittype\": \"text\",\n    \"width\": \"250\",\n    \"formatter\": \"subcon_colo\",\n    \"formatter_custom\": true,\n    \"disabled\": true\n  },\n  {\n    \"label\": \"Category\",\n    \"name\": \"project_type\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"select\",\n    \"editoptions\": {\n      \"value\": \"SITAC:SITAC; CME:CME; COLO:COLO; Turnkey:Turnkey\"\n    },\n    \"disabled\": true\n  },\n  {\n    \"label\": \"SOW\",\n    \"name\": \"sow\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Scope\",\n    \"name\": \"scope\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Priority\",\n    \"name\": \"priority\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Xcheck\",\n    \"name\": \"xcheck\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Vlook up\",\n    \"name\": \"vlook_up\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Remarks PO\",\n    \"name\": \"remarks_po\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"SO Year\",\n    \"name\": \"so_year\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Tahun PO\",\n    \"name\": \"tahun_po\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"PO STATUS\",\n    \"name\": \"po_status\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"SUBCON\",\n    \"name\": \"subcon\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"CONSUMED SUBCON\",\n    \"name\": \"consumed_subcon\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"CONSUMED MATERIAL\",\n    \"name\": \"consumed_material\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"CONSUMED DELIVERY\",\n    \"name\": \"consumed_delivery\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"CONSUMED EXPENSES\",\n    \"name\": \"consumed_expenses\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"TOTAL CONSUMED BUDGET\",\n    \"name\": \"total_consumed_budget\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"STATUS PAYMENT MITRA (T4)\",\n    \"name\": \"status_payment_mitra__t4_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Lat\",\n    \"name\": \"lat\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Long\",\n    \"name\": \"long\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Site Type\",\n    \"name\": \"site_type\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Tower Height\",\n    \"name\": \"tower_height\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Alamat\",\n    \"name\": \"alamat\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"KOM Date\",\n    \"name\": \"kom_date\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"DROP\",\n    \"name\": \"drop\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Plan Hunting /  Survey\",\n    \"name\": \"plan_hunting____survey\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Plan Hunting / Survey\",\n    \"name\": \"week_plan_hunting___survey\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Actual Hunting / Survey\",\n    \"name\": \"actual_hunting___survey\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Actual Hunting /  Survey\",\n    \"name\": \"week_actual_hunting____survey\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Plan Validation\",\n    \"name\": \"plan_validation\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Plan Validation\",\n    \"name\": \"week_plan_validation\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Actual Validation\",\n    \"name\": \"actual_validation\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Actual Validation\",\n    \"name\": \"week_actual_validation\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Plan BAN\",\n    \"name\": \"plan_ban\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Plan BAN\",\n    \"name\": \"week_plan_ban\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Actual BAN\",\n    \"name\": \"actual_ban\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Actual BAN\",\n    \"name\": \"week_actual_ban\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Plan BAK\",\n    \"name\": \"plan_bak\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Plan BAK\",\n    \"name\": \"week_plan_bak\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Actual BAK\",\n    \"name\": \"actual_bak\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Actual BAK\",\n    \"name\": \"week_actual_bak\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Plan PKS\",\n    \"name\": \"plan_pks\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Plan PKS\",\n    \"name\": \"week_plan_pks\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Actual PKS\",\n    \"name\": \"actual_pks\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Actual PKS\",\n    \"name\": \"week_actual_pks\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Plan IW\",\n    \"name\": \"plan_iw\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Plan IW\",\n    \"name\": \"week_plan_iw\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Actual IW\",\n    \"name\": \"actual_iw\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Actual IW\",\n    \"name\": \"week_actual_iw\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Plan Rekom\",\n    \"name\": \"plan_rekom\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Plan Rekom\",\n    \"name\": \"week_plan_rekom\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Actual Rekom\",\n    \"name\": \"actual_rekom\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Actual Rekom\",\n    \"name\": \"week_actual_rekom\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Plan Soil Test\",\n    \"name\": \"plan_soil_test\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Plan Soil Test\",\n    \"name\": \"week_plan_soil_test\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Actual Soil Test\",\n    \"name\": \"actual_soil_test\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Actual Soil Test\",\n    \"name\": \"week_actual_soil_test\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Plan APD\",\n    \"name\": \"plan_apd\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Plan APD\",\n    \"name\": \"week_plan_apd\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"APD Released\",\n    \"name\": \"apd_released\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Actual APD Released\",\n    \"name\": \"week_actual_apd_released\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Plan RFC\",\n    \"name\": \"plan_rfc\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Plan RFC\",\n    \"name\": \"week_plan_rfc\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Actual RFC\",\n    \"name\": \"actual_rfc\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Actual RFC\",\n    \"name\": \"week_actual_rfc\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Plan Doc Legal/Binder\",\n    \"name\": \"plan_doc_legal_binder\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Plan Doc Legal/Binder\",\n    \"name\": \"week_plan_doc_legal_binder\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Actual Doc Legal/Binder\",\n    \"name\": \"actual_doc_legal_binder\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Actual Doc Legal/Binder\",\n    \"name\": \"week_actual_doc_legal_binder\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Plan IMB\",\n    \"name\": \"plan_imb\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Plan IMB\",\n    \"name\": \"week_plan_imb\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Actual IMB\",\n    \"name\": \"actual_imb\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Actual IMB\",\n    \"name\": \"week_actual_imb\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Plan Bouwplank\",\n    \"name\": \"plan_bouwplank\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Plan Bouwplank\",\n    \"name\": \"week_plan_bouwplank\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Actual Bouwplank\",\n    \"name\": \"actual_bouwplank\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Actual Bouwplank\",\n    \"name\": \"week_actual_bouwplank\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Plan Excavation\",\n    \"name\": \"plan_excavation\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Plan Excavation\",\n    \"name\": \"week_plan_excavation\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Actual Excavation\",\n    \"name\": \"actual_excavation\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Actual Excavation\",\n    \"name\": \"week_actual_excavation\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Plan Rebaring\",\n    \"name\": \"plan_rebaring\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Plan Rebaring\",\n    \"name\": \"week_plan_rebaring\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Actual Rebaring\",\n    \"name\": \"actual_rebaring\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Actual Rebaring\",\n    \"name\": \"week_actual_rebaring\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Plan Pouring\",\n    \"name\": \"plan_pouring\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Plan Pouring\",\n    \"name\": \"week_plan_pouring\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Actual Pouring\",\n    \"name\": \"actual_pouring\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Actual Pouring\",\n    \"name\": \"week_actual_pouring\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Plan Pondasi RBS\",\n    \"name\": \"plan_pondasi_rbs\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Plan Pondasi RBS\",\n    \"name\": \"week_plan_pondasi_rbs\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Actual Pondasi RBS\",\n    \"name\": \"actual_pondasi_rbs\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Actual Pondasi RBS\",\n    \"name\": \"week_actual_pondasi_rbs\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Plan Erection\",\n    \"name\": \"plan_erection\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Plan Erection\",\n    \"name\": \"week_plan_erection\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Actual Erection\",\n    \"name\": \"actual_erection\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Actual Erection\",\n    \"name\": \"week_actual_erection\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Plan ME/Grounding\",\n    \"name\": \"plan_me_grounding\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Plan ME/Grounding\",\n    \"name\": \"week_plan_me_grounding\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Actual ME/Grounding\",\n    \"name\": \"actual_me_grounding\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Actual ME/Grounding\",\n    \"name\": \"week_actual_me_grounding\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Plan PLN Connection\",\n    \"name\": \"plan_pln_connection\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Plan PLN Connection\",\n    \"name\": \"week_plan_pln_connection\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Actual  PLN Connection\",\n    \"name\": \"actual__pln_connection\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Actual PLN Connection\",\n    \"name\": \"week_actual_pln_connection\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Plan RFI\",\n    \"name\": \"plan_rfi\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Plan RFI\",\n    \"name\": \"week_plan_rfi\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Actual RFI (date)\",\n    \"name\": \"actual_rfi__date_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Actual RFI\",\n    \"name\": \"week_actual_rfi\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Plan Pra ATP/TII (date)\",\n    \"name\": \"plan_pra_atp_tii__date_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Plan Pra ATP/TII (date)\",\n    \"name\": \"week_plan_pra_atp_tii__date_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Actual Pra ATP/TII (date)\",\n    \"name\": \"actual_pra_atp_tii__date_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Actual Pra ATP/TII (date)\",\n    \"name\": \"week_actual_pra_atp_tii__date_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Plan ATP\",\n    \"name\": \"plan_atp\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Plan ATP\",\n    \"name\": \"week_plan_atp\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"ACTUAL ATP\",\n    \"name\": \"actual_atp\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week ACTUAL ATP\",\n    \"name\": \"week_actual_atp\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Plan Closing ATP\",\n    \"name\": \"plan_closing_atp\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Plan Closing ATP\",\n    \"name\": \"week_plan_closing_atp\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Actual Closing ATP\",\n    \"name\": \"actual_closing_atp\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Actual Closing ATP\",\n    \"name\": \"week_actual_closing_atp\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Plan Mini Audit\",\n    \"name\": \"plan_mini_audit\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Plan Mini Audit\",\n    \"name\": \"week_plan_mini_audit\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Actual Mini Audit\",\n    \"name\": \"actual_mini_audit\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Actual Mini Audit\",\n    \"name\": \"week_actual_mini_audit\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Plan MOS\",\n    \"name\": \"plan_mos\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Plan MOS\",\n    \"name\": \"week_plan_mos\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Actual MOS\",\n    \"name\": \"actual_mos\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Actual MOS\",\n    \"name\": \"week_actual_mos\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Plan Implementation\",\n    \"name\": \"plan_implementation\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Plan Implementation\",\n    \"name\": \"week_plan_implementation\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Actual Implementation\",\n    \"name\": \"actual_implementation\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Actual Implementation\",\n    \"name\": \"week_actual_implementation\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Plan STR\",\n    \"name\": \"plan_str\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Plan STR\",\n    \"name\": \"week_plan_str\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Actual STR\",\n    \"name\": \"actual_str\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Actual STR\",\n    \"name\": \"week_actual_str\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"BOQ Addwork\",\n    \"name\": \"boq_addwork\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Remarks BOQ Addwork\",\n    \"name\": \"remarks_boq_addwork\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"AGING (NTP-TODAY)\",\n    \"name\": \"aging__ntp_today_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"AGING CATEGORY (NTP-TODAY)\",\n    \"name\": \"aging_category__ntp_today_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging day (NTP-Hunting)\",\n    \"name\": \"aging_day__ntp_hunting_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging Week (NTP-Hunting)\",\n    \"name\": \"aging_week__ntp_hunting_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging day (Hunting-Validation)\",\n    \"name\": \"aging_day__hunting_validation_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging Week (Hunting-Validation)\",\n    \"name\": \"aging_week__hunting_validation_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging Day (Validation-BAN)\",\n    \"name\": \"aging_day__validation_ban_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging Week (Validation-BAN)\",\n    \"name\": \"aging_week__validation_ban_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging Day (BAN-BAK)\",\n    \"name\": \"aging_day__ban_bak_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging Week (BAN-BAK)\",\n    \"name\": \"aging_week__ban_bak_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging Day (BAN-IW)\",\n    \"name\": \"aging_day__ban_iw_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging Week (BAN-IW)\",\n    \"name\": \"aging_week__ban_iw_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging Day (IW-Rekom)\",\n    \"name\": \"aging_day__iw_rekom_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging Week (IW-Rekom)\",\n    \"name\": \"aging_week__iw_rekom_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging Day (Rekom-Soil Test)\",\n    \"name\": \"aging_day__rekom_soil_test_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging Week (Rekom-Soil Test)\",\n    \"name\": \"aging_week__rekom_soil_test_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging Day (Soil Test-APD)\",\n    \"name\": \"aging_day__soil_test_apd_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging Week (Soil Test-APD)\",\n    \"name\": \"aging_week__soil_test_apd_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging Day (NTP-RFC)\",\n    \"name\": \"aging_day__ntp_rfc_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging Week (NTP-RFC)\",\n    \"name\": \"aging_week__ntp_rfc_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging Day (RFC-IMB)\",\n    \"name\": \"aging_day__rfc_imb_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging Week (RFC-IMB)\",\n    \"name\": \"aging_week__rfc_imb_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging Day (RFC-Legal Binder)\",\n    \"name\": \"aging_day__rfc_legal_binder_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging Week (RFC-Legal Binder)\",\n    \"name\": \"aging_week__rfc_legal_binder_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging Day (RFC-KOM)\",\n    \"name\": \"aging_day__rfc_kom_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging Week (RFC-KOM)\",\n    \"name\": \"aging_week__rfc_kom_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging Day (KOM-Bouwplank)\",\n    \"name\": \"aging_day__kom_bouwplank_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging Week (KOM-Bouwplank)\",\n    \"name\": \"aging_week__kom_bouwplank_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging Day (Bowplank-Excavation)\",\n    \"name\": \"aging_day__bowplank_excavation_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging Week (Bowplank-Excavation)\",\n    \"name\": \"aging_week__bowplank_excavation_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging Day (Bowplank-Rebaring)\",\n    \"name\": \"aging_day__bowplank_rebaring_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging Week (Bowplank-Rebaring)\",\n    \"name\": \"aging_week__bowplank_rebaring_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging Day (Rebaring-Pouring)\",\n    \"name\": \"aging_day__rebaring_pouring_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging Week (Rebaring-Pouring)\",\n    \"name\": \"aging_week__rebaring_pouring_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging Day (Pouring-Erection)\",\n    \"name\": \"aging_day__pouring_erection_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging Week (Pouring-Erection)\",\n    \"name\": \"aging_week__pouring_erection_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging Day (Erection-ME/Grounding)\",\n    \"name\": \"aging_day__erection_me_grounding_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging Week (Erection-ME/Grounding)\",\n    \"name\": \"aging_week__erection_me_grounding_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging Day (ME/Grounding-PLN)\",\n    \"name\": \"aging_day__me_grounding_pln_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging Week (ME/Grounding-PLN)\",\n    \"name\": \"aging_week__me_grounding_pln_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging Day (Erection-RFI)\",\n    \"name\": \"aging_day__erection_rfi_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging Week (Erection-RFI)\",\n    \"name\": \"aging_week__erection_rfi_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging Day (RFC-RFI)\",\n    \"name\": \"aging_day__rfc_rfi_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging Week (RFC-RFI)\",\n    \"name\": \"aging_week__rfc_rfi_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging Day (RFI-Pra ATP/TII)\",\n    \"name\": \"aging_day__rfi_pra_atp_tii_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging Week (RFI-Pra ATP/TII)\",\n    \"name\": \"aging_week__rfi_pra_atp_tii_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging Day (RFI-ATP)\",\n    \"name\": \"aging_day__rfi_atp_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging Week (RFI-ATP)\",\n    \"name\": \"aging_week__rfi_atp_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging Day (ATP-Binder/BAST)\",\n    \"name\": \"aging_day__atp_binder_bast_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging Week (ATP-Binder/BAST)\",\n    \"name\": \"aging_week__atp_binder_bast_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging Day (NTP-RFI)\",\n    \"name\": \"aging_day__ntp_rfi_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging Week (NTP-RFI)\",\n    \"name\": \"aging_week__ntp_rfi_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging Day (NTP-CLOSING)\",\n    \"name\": \"aging_day__ntp_closing_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging Week (NTP-CLOSING)\",\n    \"name\": \"aging_week__ntp_closing_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging Day (NTP-Colo Done)\",\n    \"name\": \"aging_day__ntp_colo_done_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging Week (NTP-Colo Done)\",\n    \"name\": \"aging_week__ntp_colo_done_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"GAP Analysis SITAC CME\",\n    \"name\": \"gap_analysis_sitac_cme\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"PROGRESS STATUS\",\n    \"name\": \"progress_status\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"MILESTONE\",\n    \"name\": \"milestone\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Progress Invoice\",\n    \"name\": \"progress_invoice\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Possibility\",\n    \"name\": \"possibility\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"PM\",\n    \"name\": \"pm\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Admin Support\",\n    \"name\": \"admin_support\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Responsibility\",\n    \"name\": \"responsibility\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Tanggal PO Klien\",\n    \"name\": \"tanggal_po_klien\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"PO Received (Date)\",\n    \"name\": \"po_received__date_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Validity PO Date\",\n    \"name\": \"validity_po_date\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"PO IN_\",\n    \"name\": \"po_in_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"TOP 1\",\n    \"name\": \"top_1\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Amount TOP 1\",\n    \"name\": \"amount_top_1\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"TOP 2\",\n    \"name\": \"top_2\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Amount TOP 2\",\n    \"name\": \"amount_top_2\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"TOP 3\",\n    \"name\": \"top_3\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Amount TOP 3\",\n    \"name\": \"amount_top_3\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"TOP 4\",\n    \"name\": \"top_4\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Amount TOP 4\",\n    \"name\": \"amount_top_4\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"TOP 5\",\n    \"name\": \"top_5\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Amount TOP 5\",\n    \"name\": \"amount_top_5\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"TOP 6\",\n    \"name\": \"top_6\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Amount TOP 6\",\n    \"name\": \"amount_top_6\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Possibility T1\",\n    \"name\": \"possibility_t1\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Invoice Amount (Term I)\",\n    \"name\": \"invoice_amount__term_i_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Terms I\",\n    \"name\": \"terms_i\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Plan T1\",\n    \"name\": \"plan_t1\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Plan T1\",\n    \"name\": \"week_plan_t1\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Month Plan T1\",\n    \"name\": \"month_plan_t1\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"sent to Commercial (T1)\",\n    \"name\": \"sent_to_commercial__t1_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"sent to finance (T1)\",\n    \"name\": \"sent_to_finance__t1_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Possibility T2\",\n    \"name\": \"possibility_t2\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Invoice Amount (Term II)\",\n    \"name\": \"invoice_amount__term_ii_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Terms II\",\n    \"name\": \"terms_ii\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Plan T2\",\n    \"name\": \"plan_t2\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Plan T2\",\n    \"name\": \"week_plan_t2\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Month Plan T2\",\n    \"name\": \"month_plan_t2\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"sent to Commercial (T2)\",\n    \"name\": \"sent_to_commercial__t2_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"sent to finance (T2)\",\n    \"name\": \"sent_to_finance__t2_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Possibility T3\",\n    \"name\": \"possibility_t3\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Invoice Amount (Term III)\",\n    \"name\": \"invoice_amount__term_iii_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Terms III\",\n    \"name\": \"terms_iii\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Plan T3\",\n    \"name\": \"plan_t3\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Plan T3\",\n    \"name\": \"week_plan_t3\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Month Plan T3\",\n    \"name\": \"month_plan_t3\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"sent to Commercial (T3)\",\n    \"name\": \"sent_to_commercial__t3_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"sent to finance (T3)\",\n    \"name\": \"sent_to_finance__t3_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Possibility T4\",\n    \"name\": \"possibility_t4\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Invoice Amount (Term IV)\",\n    \"name\": \"invoice_amount__term_iv_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Terms IV\",\n    \"name\": \"terms_iv\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Plan T4\",\n    \"name\": \"plan_t4\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Plan T4\",\n    \"name\": \"week_plan_t4\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Month Plan T4\",\n    \"name\": \"month_plan_t4\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"sent to Commercial (T4)\",\n    \"name\": \"sent_to_commercial__t4_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"sent to finance (T4)\",\n    \"name\": \"sent_to_finance__t4_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Possibility T5\",\n    \"name\": \"possibility_t5\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Invoice Amount (Term V)\",\n    \"name\": \"invoice_amount__term_v_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Terms V\",\n    \"name\": \"terms_v\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Plan T5\",\n    \"name\": \"plan_t5\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Plan T5\",\n    \"name\": \"week_plan_t5\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Month Plan T5\",\n    \"name\": \"month_plan_t5\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"sent to Commercial (T5)\",\n    \"name\": \"sent_to_commercial__t5_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"sent to finance (T5)\",\n    \"name\": \"sent_to_finance__t5_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Possibility T6\",\n    \"name\": \"possibility_t6\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Invoice Amount (Term VI)\",\n    \"name\": \"invoice_amount__term_vi_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Terms VI\",\n    \"name\": \"terms_vi\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Plan T6\",\n    \"name\": \"plan_t6\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Plan T6\",\n    \"name\": \"week_plan_t6\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Month Plan T6\",\n    \"name\": \"month_plan_t6\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"sent to Commercial (T6)\",\n    \"name\": \"sent_to_commercial__t6_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"sent to finance (T6)\",\n    \"name\": \"sent_to_finance__t6_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Progress\",\n    \"name\": \"progress\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Invoiced Total\",\n    \"name\": \"invoiced_total\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Outstanding\",\n    \"name\": \"outstanding\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Plan Revenue\",\n    \"name\": \"plan_revenue\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Week Plan Revenue\",\n    \"name\": \"week_plan_revenue\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Month Plan Revenue\",\n    \"name\": \"month_plan_revenue\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  }\n]', '2023-02-11 09:09:32', '2023-08-14 12:14:41'), (2, 'project_fiber', 1, '[\n  {\n    \"name\": \"system_id\",\n    \"label\": \"<i class=\'ri-information-fill text-primary align-bottom\' title=\'Autogenerated by system\'><\\/i>  System ID\",\n    \"frozen\": false,\n    \"autosize\": true,\n    \"editable\": false,\n    \"editoptions\": {\n        \"readonly\": \"readonly\"\n    }\n  },\n  {\n    \"label\": \"SPK/NTP\",\n    \"name\": \"spk_ntp\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"SPK Number\",\n    \"name\": \"spk_number\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Sonumb\",\n    \"name\": \"sonumb\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Project\",\n    \"name\": \"project\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Status Site\",\n    \"name\": \"status_site\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Region\",\n    \"name\": \"region\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Residence\",\n    \"name\": \"residence\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Site ID\",\n    \"name\": \"site_id\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Site Name\",\n    \"name\": \"site_name\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Site ID OPR\",\n    \"name\": \"site_id_opr\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Site Name OPR\",\n    \"name\": \"site_name_opr\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Ring ID\",\n    \"name\": \"ring_id\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Span ID\",\n    \"name\": \"span_id\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Category\",\n    \"name\": \"category\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Tenant\",\n    \"name\": \"tenant\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"SOW\",\n    \"name\": \"sow\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Scope\",\n    \"name\": \"scope\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"TP\",\n    \"name\": \"tp\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Remarks PO\",\n    \"name\": \"remarks_po\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Tahun PO\",\n    \"name\": \"tahun_po\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"SUBCON\",\n    \"name\": \"subcon\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Subcon PO\",\n    \"name\": \"subcon_po\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Sales Order ID\",\n    \"name\": \"sales_order_id\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Sales Order Date\",\n    \"name\": \"sales_order_date\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Sales Order Amount\",\n    \"name\": \"_sales_order_amount_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"RAB ID\",\n    \"name\": \"rab_id\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"RAB Amount\",\n    \"name\": \"_rab_amount_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Actual Cost\",\n    \"name\": \"actual_cost\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Margin\",\n    \"name\": \"margin\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Margin Percent\",\n    \"name\": \"margin_percent\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"PID\",\n    \"name\": \"pid\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"PR date request\",\n    \"name\": \"pr_date_request\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"PR NO\",\n    \"name\": \"pr_no\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"PO NO (Mitra)\",\n    \"name\": \"po_no__mitra_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Distance (m)\",\n    \"name\": \"distance__m_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"GDL Pole 7m\",\n    \"name\": \"gdl_pole_7m\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"QTY Pole7\",\n    \"name\": \"qty_pole7\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Actual\",\n    \"name\": \"actual\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"SISA\",\n    \"name\": \"sisa\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Tgl GDL Release\",\n    \"name\": \"tgl_gdl_release\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"GDL Pole 9m\",\n    \"name\": \"gdl_pole_9m\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"QTY Pole9\",\n    \"name\": \"qty_pole9\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Actual\",\n    \"name\": \"actual_5894\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Tgl GDL Release\",\n    \"name\": \"tgl_gdl_release_1184\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"GDL ODP\",\n    \"name\": \"gdl_odp\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"QTY ODP\",\n    \"name\": \"qty_odp\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Actual\",\n    \"name\": \"actual_6768\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Tgl GDL Release\",\n    \"name\": \"tgl_gdl_release_6165\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"GDL OTB\",\n    \"name\": \"gdl_otb\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"QTY OTB\",\n    \"name\": \"qty_otb\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Actual\",\n    \"name\": \"actual_9424\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Tgl GDL Release\",\n    \"name\": \"tgl_gdl_release_1779\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"GDL KABEL FO (m)\",\n    \"name\": \"gdl_kabel_fo__m_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"QTY Kabel\",\n    \"name\": \"qty_kabel\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Actual\",\n    \"name\": \"actual_2896\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Tgl GDL Release\",\n    \"name\": \"tgl_gdl_release_9524\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"GDL HDPE (m)\",\n    \"name\": \"gdl_hdpe__m_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"QTY HDPE\",\n    \"name\": \"qty_hdpe\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Actual\",\n    \"name\": \"actual_5505\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Tgl GDL Release\",\n    \"name\": \"tgl_gdl_release_1910\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"GDL PACTCHCORE 5m\",\n    \"name\": \"gdl_pactchcore_5m\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"QTY PC 5m\",\n    \"name\": \"qty_pc_5m\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"GDL PACTCHCORE 20m\",\n    \"name\": \"gdl_pactchcore_20m\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"QTY PC 20m\",\n    \"name\": \"qty_pc_20m\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Lat\",\n    \"name\": \"lat\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Long\",\n    \"name\": \"long\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Alamat\",\n    \"name\": \"alamat\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"SURVEY DATE\",\n    \"name\": \"survey_date\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"01.KOM (Date)\",\n    \"name\": \"01_kom__date_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"02.SURVEY (Date)\",\n    \"name\": \"02_survey__date_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"03.SPK Release (Date)\",\n    \"name\": \"03_spk_release__date_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"04.GDL (Date)\",\n    \"name\": \"04_gdl__date_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"05. DELIVERY MATERIAL (Date)\",\n    \"name\": \"05__delivery_material__date_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"06. MOS (Date)\",\n    \"name\": \"06__mos__date_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"07. Diging (Date)\",\n    \"name\": \"07__diging__date_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"08. CIVIL WORK (Date)\",\n    \"name\": \"08__civil_work__date_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"09. CABLE WORK (Date)\",\n    \"name\": \"09__cable_work__date_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"10. TERMINATION WORK (Date)\",\n    \"name\": \"10__termination_work__date_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"11. PASSTHROUGH (Date)\",\n    \"name\": \"11__passthrough__date_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"PLAN RFS (Month)\",\n    \"name\": \"plan_rfs__month_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"PLAN RFS (Week)\",\n    \"name\": \"plan_rfs__week_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"PLAN RFS TBG (date)\",\n    \"name\": \"plan_rfs_tbg__date_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"PLAN RFS BMI (date)\",\n    \"name\": \"plan_rfs_bmi__date_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Actual RFS (Month)\",\n    \"name\": \"actual_rfs__month_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Actual RFS (Week)\",\n    \"name\": \"actual_rfs__week_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Actual RFS (date)\",\n    \"name\": \"actual_rfs__date_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"12. Dokumen RFS (Date)\",\n    \"name\": \"12__dokumen_rfs__date_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Submit Dokumen ATP Operator\",\n    \"name\": \"submit_dokumen_atp_operator\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"13. ATP Operator Approval (Date)\",\n    \"name\": \"13__atp_operator_approval__date_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Invitation ATP Mitra\",\n    \"name\": \"invitation_atp_mitra\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"ATP MITRA Aktual\",\n    \"name\": \"atp_mitra_aktual\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"14. ATP Mitra Approval (Date)\",\n    \"name\": \"14__atp_mitra_approval__date_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"15. Binder Process (Date)\",\n    \"name\": \"15__binder_process__date_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Due Date Retensi\",\n    \"name\": \"due_date_retensi\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Endorsment Released\",\n    \"name\": \"endorsment_released\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Dasar Qty BAST\",\n    \"name\": \"dasar_qty_bast\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Dasar Qty BAST\",\n    \"name\": \"dasar_qty_bast_4758\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Status HO OM\",\n    \"name\": \"status_ho_om\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"HO OM (date)\",\n    \"name\": \"ho_om__date_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"01. PO Release (Date)\",\n    \"name\": \"01__po_release__date_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"02. BA BOWPLANK / BAPPP FTTCS Submit to Fz (Date)\",\n    \"name\": \"02__ba_bowplank___bappp_fttcs_submit_to_fz__date_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"03. BA BOWPLANK / BAPPP Approved (Date)\",\n    \"name\": \"03__ba_bowplank___bappp_approved__date_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"04. Ho to Finance (T1) (Actual)\",\n    \"name\": \"04__ho_to_finance__t1___actual_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"05. BA RFOA/BOQ COR Submit to fz (Date)\",\n    \"name\": \"05__ba_rfoa_boq_cor_submit_to_fz__date_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"06. BA RFOA Release / BOQ COR Approved (Date)\",\n    \"name\": \"06__ba_rfoa_release___boq_cor_approved__date_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"07. Submit Final COR/ BAST II & BAUT to Fz (Date)\",\n    \"name\": \"07__submit_final_cor__bast_ii_&_baut_to_fz__date_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"08. BAST II & BAUT approved by Fz / Final COR Approved (Date)\",\n    \"name\": \"08__bast_ii_&_baut_approved_by_fz___final_cor_approved__date_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"09. Verifikasi Binder / Submit BAST to Fz (Date)\",\n    \"name\": \"09__verifikasi_binder___submit_bast_to_fz__date_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"10. Submit approval Binder by email (Date)\",\n    \"name\": \"10__submit_approval_binder_by_email__date_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"11. Binder approved by email (Date)\",\n    \"name\": \"11__binder_approved_by_email__date_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"12. Verifikasi Release by DMS (Date)\",\n    \"name\": \"12__verifikasi_release_by_dms__date_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"13. Submit Binder (date)\",\n    \"name\": \"13__submit_binder__date_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"16. BAST Number Released (Date)\",\n    \"name\": \"16__bast_number_released__date_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"15. Req Asuransi Jaminan Pemeliharaan (Date)\",\n    \"name\": \"15__req_asuransi_jaminan_pemeliharaan__date_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"16. BAPD Release (Date)\",\n    \"name\": \"16__bapd_release__date_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"17. Ho to Finance (T3) (Actual)\",\n    \"name\": \"17__ho_to_finance__t3___actual_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"PO Number\",\n    \"name\": \"po_number\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"PO (Date)\",\n    \"name\": \"po__date_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Validity PO (Date)\",\n    \"name\": \"validity_po__date_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging PO (Days)\",\n    \"name\": \"aging_po__days_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Payment/TOP\",\n    \"name\": \"payment_top\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"AMOUNT PO\",\n    \"name\": \"amount_po\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"AMOUNT PO FINAL\",\n    \"name\": \"amount_po_final\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Persentase\",\n    \"name\": \"persentase\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Invoice\",\n    \"name\": \"invoice\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Outstanding\",\n    \"name\": \"outstanding\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Plan T1\",\n    \"name\": \"plan_t1\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Actual T1\",\n    \"name\": \"actual_t1\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Nilai T1\",\n    \"name\": \"nilai_t1\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Plan T2\",\n    \"name\": \"plan_t2\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Actual T2\",\n    \"name\": \"actual_t2\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Nilai T2\",\n    \"name\": \"nilai_t2\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Plan T3\",\n    \"name\": \"plan_t3\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Actual T3\",\n    \"name\": \"actual_t3\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Nilai T3\",\n    \"name\": \"nilai_t3\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Plan T4\",\n    \"name\": \"plan_t4\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Actual T4\",\n    \"name\": \"actual_t4\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Nilai T4\",\n    \"name\": \"nilai_t4\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Plan T5\",\n    \"name\": \"plan_t5\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Actual T5\",\n    \"name\": \"actual_t5\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Nilai T5\",\n    \"name\": \"nilai_t5\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Latest Milestone\",\n    \"name\": \"latest_milestone\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Milestone Binder Binder\",\n    \"name\": \"milestone_binder_binder\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Milestone Binder 2\",\n    \"name\": \"milestone_binder_2\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aktual Pulling\",\n    \"name\": \"aktual_pulling\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"OTDR\",\n    \"name\": \"otdr\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aktual Pole\",\n    \"name\": \"aktual_pole\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Target Closing Project\",\n    \"name\": \"target_closing_project\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Historical Progress\",\n    \"name\": \"historical_progress\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Blocking Issue\",\n    \"name\": \"blocking_issue\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Action plan\",\n    \"name\": \"action_plan\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Target Closing (Weekly)\",\n    \"name\": \"target_closing__weekly_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Actual Closing (Weekly)\",\n    \"name\": \"actual_closing__weekly_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Actual Closing (Monthly)\",\n    \"name\": \"actual_closing__monthly_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Current Handler\",\n    \"name\": \"current_handler\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Target 2023\",\n    \"name\": \"target_2023\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Actual 2023\",\n    \"name\": \"actual_2023\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"BOQ COR\",\n    \"name\": \"boq_cor\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"ATP Operator\",\n    \"name\": \"atp_operator\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"ATP Mitra\",\n    \"name\": \"atp_mitra\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Remark Reject\",\n    \"name\": \"remark_reject\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"PO BOQ COR\",\n    \"name\": \"po_boq_cor\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Amount\",\n    \"name\": \"amount\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Remarks Cor\",\n    \"name\": \"remarks_cor\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Status Permit\",\n    \"name\": \"status_permit\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"JALAN KABUPATEN/KOTA (METER)\",\n    \"name\": \"jalan_kabupaten_kota__meter_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"JALAN PROVINSI (METER)\",\n    \"name\": \"jalan_provinsi__meter_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"JALAN NASIONAL (METER)\",\n    \"name\": \"jalan_nasional__meter_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"KAI (METER)\",\n    \"name\": \"kai__meter_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"JALAN LAINNYA (DESA/GANG/PRIVATE) (METER)\",\n    \"name\": \"jalan_lainnya__desa_gang_private___meter_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Total\",\n    \"name\": \"total\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging RFS -> ATP OPR\",\n    \"name\": \"aging_rfs__>_atp_opr\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Category Aging RFS -> ATP OPR\",\n    \"name\": \"category_aging_rfs__>_atp_opr\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging RFS -> ATP OPR\",\n    \"name\": \"aging_rfs__>_atp_opr\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Category Aging RFS -> ATP MITRA\",\n    \"name\": \"category_aging_rfs__>_atp_mitra\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Pengadaan Rambu Pengaman dan Papan Nama Proyek\",\n    \"name\": \"pengadaan_rambu_pengaman_dan_papan_nama_proyek\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Pengadaan Rambu Pengaman dan Papan Nama Proyek\",\n    \"name\": \"pengadaan_rambu_pengaman_dan_papan_nama_proyek_5567\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Pembuatan direksi keet/ bedeng kerja\",\n    \"name\": \"pembuatan_direksi_keet__bedeng_kerja\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Pembuatan direksi keet/ bedeng kerja\",\n    \"name\": \"pembuatan_direksi_keet__bedeng_kerja\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Koordinasi warga dan perijinan PU (*) dinas terkait\",\n    \"name\": \"koordinasi_warga_dan_perijinan_pu__*__dinas_terkait\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Koordinasi warga dan perijinan PU (*) dinas terkait\",\n    \"name\": \"koordinasi_warga_dan_perijinan_pu__*__dinas_terkait\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Koordinasi dan perijinan PJKA (*)\",\n    \"name\": \"koordinasi_dan_perijinan_pjka__*_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Koordinasi dan perijinan PJKA (*)\",\n    \"name\": \"koordinasi_dan_perijinan_pjka__*_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Koordinasi dan perijinan Bina marga/Jalan Toll (*)\",\n    \"name\": \"koordinasi_dan_perijinan_bina_marga_jalan_toll__*_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Koordinasi dan perijinan Bina marga/Jalan Toll (*)\",\n    \"name\": \"koordinasi_dan_perijinan_bina_marga_jalan_toll__*_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Survey lokasi TSSR, pembuatan As Plan Drawing (APD/KMZ/KML) dan As Buid Drawing (ABD)\",\n    \"name\": \"survey_lokasi_tssr__pembuatan_as_plan_drawing__apd_kmz_kml__dan_as_buid_drawing__abd_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Survey lokasi TSSR, pembuatan As Plan Drawing (APD/KMZ/KML) dan As Buid Drawing (ABD)\",\n    \"name\": \"survey_lokasi_tssr__pembuatan_as_plan_drawing__apd_kmz_kml__dan_as_buid_drawing__abd_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Transportasi & Mobilisasi\",\n    \"name\": \"transportasi_&_mobilisasi\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Transportasi & Mobilisasi\",\n    \"name\": \"transportasi_&_mobilisasi_9789\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"FO Cable ADSS SM G.652D 24 core\",\n    \"name\": \"fo_cable_adss_sm_g_652d_24_core\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"FO Cable ADSS SM G.652D 24 core\",\n    \"name\": \"fo_cable_adss_sm_g_652d_24_core\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Closure Dome 24 Core\",\n    \"name\": \"closure_dome_24_core\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Closure Dome 24 Core\",\n    \"name\": \"closure_dome_24_core_2510\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"OTB Capacity 24 Core SC-UPC (Include Accessories)\",\n    \"name\": \"otb_capacity_24_core_sc_upc__include_accessories_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"OTB Capacity 24 Core SC-UPC (Include Accessories)\",\n    \"name\": \"otb_capacity_24_core_sc_upc__include_accessories_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"OTB Capacity 24 Core FC-UPC (Include Accessories)\",\n    \"name\": \"otb_capacity_24_core_fc_upc__include_accessories_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"OTB Capacity 24 Core FC-UPC (Include Accessories)\",\n    \"name\": \"otb_capacity_24_core_fc_upc__include_accessories_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"ODP Capacity 24 core SC-UPC (Include Accessories)\",\n    \"name\": \"odp_capacity_24_core_sc_upc__include_accessories_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"ODP Capacity 24 core SC-UPC (Include Accessories)\",\n    \"name\": \"odp_capacity_24_core_sc_upc__include_accessories_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"ODP Capacity 48 core SC-UPC (Include Accessories)\",\n    \"name\": \"odp_capacity_48_core_sc_upc__include_accessories_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"ODP Capacity 48 core SC-UPC (Include Accessories)\",\n    \"name\": \"odp_capacity_48_core_sc_upc__include_accessories_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"HDPE Pipe (Subduct) 32/27 Biru Muda strip Biru Tua\",\n    \"name\": \"hdpe_pipe__subduct__32_27_biru_muda_strip_biru_tua\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"HDPE Pipe (Subduct) 32/27 Biru Muda strip Biru Tua\",\n    \"name\": \"hdpe_pipe__subduct__32_27_biru_muda_strip_biru_tua\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Galvanized Pipe 1 ½ inch\",\n    \"name\": \"galvanized_pipe_1_?_inch\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Galvanized Pipe 1 ½ inch\",\n    \"name\": \"galvanized_pipe_1_?_inch_7073\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Pole Fiber Optic 7 meter 2 Step\",\n    \"name\": \"pole_fiber_optic_7_meter_2_step\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Pole Fiber Optic 7 meter 2 Step\",\n    \"name\": \"pole_fiber_optic_7_meter_2_step_4\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Pole Fiber Optic 9 meter 2 Step\",\n    \"name\": \"pole_fiber_optic_9_meter_2_step\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Pole Fiber Optic 9 meter 2 Step\",\n    \"name\": \"pole_fiber_optic_9_meter_2_step_4370\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Slack Support + clamp (slack FO), 50 x 50 x 3 mm\",\n    \"name\": \"slack_support_+_clamp__slack_fo___50_x_50_x_3_mm\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Slack Support + clamp (slack FO), 50 x 50 x 3 mm\",\n    \"name\": \"slack_support_+_clamp__slack_fo___50_x_50_x_3_mm\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Patchcord Fiber Optic Outdoor Duplex SM G.657A 3.0 mm SC/UPC - SC/UPC 5 meter\",\n    \"name\": \"patchcord_fiber_optic_outdoor_duplex_sm_g_657a_3_0_mm_sc_upc___sc_upc_5_meter\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Patchcord Fiber Optic Outdoor Duplex SM G.657A 3.0 mm SC/UPC - SC/UPC 5 meter\",\n    \"name\": \"patchcord_fiber_optic_outdoor_duplex_sm_g_657a_3_0_mm_sc_upc___sc_upc_5_meter\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Supporting Material\",\n    \"name\": \"supporting_material\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Supporting Material\",\n    \"name\": \"supporting_material_9924\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Trenching & Reinstatement Makadam\",\n    \"name\": \"trenching_&_reinstatement_makadam\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Trenching & Reinstatement Makadam\",\n    \"name\": \"trenching_&_reinstatement_makadam_3669\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"HDPE Pipe (Subduct) 32/27 Biru Muda strip Biru Tua\",\n    \"name\": \"hdpe_pipe__subduct__32_27_biru_muda_strip_biru_tua\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"HDPE Pipe (Subduct) 32/27 Biru Muda strip Biru Tua\",\n    \"name\": \"hdpe_pipe__subduct__32_27_biru_muda_strip_biru_tua\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Pole Fiber Optic 7 meter installation\",\n    \"name\": \"pole_fiber_optic_7_meter_installation\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Pole Fiber Optic 7 meter installation\",\n    \"name\": \"pole_fiber_optic_7_meter_installation_9650\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Pole Fiber Optic 9 meter installation\",\n    \"name\": \"pole_fiber_optic_9_meter_installation\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Pole Fiber Optic 9 meter installation\",\n    \"name\": \"pole_fiber_optic_9_meter_installation_7338\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Install Slack Support + clamp (slack FO) Fiber Optic 50 x 50 x 3 mm\",\n    \"name\": \"install_slack_support_+_clamp__slack_fo__fiber_optic_50_x_50_x_3_mm\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Install Slack Support + clamp (slack FO) Fiber Optic 50 x 50 x 3 mm\",\n    \"name\": \"install_slack_support_+_clamp__slack_fo__fiber_optic_50_x_50_x_3_mm\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Install Riser pipe with galvanized pipe 1,5length 3m\",\n    \"name\": \"install_riser_pipe_with_galvanized_pipe_1_5_length_3m\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Install Riser pipe with galvanized pipe 1,5length 3m\",\n    \"name\": \"install_riser_pipe_with_galvanized_pipe_1_5_length_3m\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Supply and Install bridge crossing kabel FO dengan tiang tunggal 9 m dengan temberang sokong T.7 / tembereng tarik include accessories\",\n    \"name\": \"supply_and_install_bridge_crossing_kabel_fo_dengan_tiang_tunggal_9_m_dengan_temberang_sokong_t_7___tembereng_tarik_include_accessories\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Supply and Install bridge crossing kabel FO dengan tiang tunggal 9 m dengan temberang sokong T.7 / tembereng tarik include accessories\",\n    \"name\": \"supply_and_install_bridge_crossing_kabel_fo_dengan_tiang_tunggal_9_m_dengan_temberang_sokong_t_7___tembereng_tarik_include_accessories\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Boring manual crossing Railway, using HDPE pipe 2thickness 2,3 mm\",\n    \"name\": \"boring_manual_crossing_railway__using_hdpe_pipe_2_thickness_2_3_mm\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Boring manual crossing Railway, using HDPE pipe 2thickness 2,3 mm\",\n    \"name\": \"boring_manual_crossing_railway__using_hdpe_pipe_2_thickness_2_3_mm\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Handhole ( Pull Box ) ukuran 80 x 80 x 120 cm ( ukuran dalam bersih)\",\n    \"name\": \"handhole___pull_box___ukuran_80_x_80_x_120_cm___ukuran_dalam_bersih_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Handhole ( Pull Box ) ukuran 80 x 80 x 120 cm ( ukuran dalam bersih)\",\n    \"name\": \"handhole___pull_box___ukuran_80_x_80_x_120_cm___ukuran_dalam_bersih_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Pulling Fiber Optic Cable Aerial\",\n    \"name\": \"pulling_fiber_optic_cable_aerial\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Pulling Fiber Optic Cable Aerial\",\n    \"name\": \"pulling_fiber_optic_cable_aerial_1809\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Pulling Fiber Optic Cable Burial\",\n    \"name\": \"pulling_fiber_optic_cable_burial\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Pulling Fiber Optic Cable Burial\",\n    \"name\": \"pulling_fiber_optic_cable_burial_3898\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Splicing Fiber Optic (fusion splice)\",\n    \"name\": \"splicing_fiber_optic__fusion_splice_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Splicing Fiber Optic (fusion splice)\",\n    \"name\": \"splicing_fiber_optic__fusion_splice_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Termination Fiber Optic (fusion splice)\",\n    \"name\": \"termination_fiber_optic__fusion_splice_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Termination Fiber Optic (fusion splice)\",\n    \"name\": \"termination_fiber_optic__fusion_splice_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Installation Patchcord Fiber Optic Outdoor Duplex SM G.657A 3.0 mm SC/UPC - SC/UPC 5 meter\",\n    \"name\": \"installation_patchcord_fiber_optic_outdoor_duplex_sm_g_657a_3_0_mm_sc_upc___sc_upc_5_meter\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Installation Patchcord Fiber Optic Outdoor Duplex SM G.657A 3.0 mm SC/UPC - SC/UPC 5 meter\",\n    \"name\": \"installation_patchcord_fiber_optic_outdoor_duplex_sm_g_657a_3_0_mm_sc_upc___sc_upc_5_meter\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"OTB Capacity 24 Core SC-UPC (Include Accessories)\",\n    \"name\": \"otb_capacity_24_core_sc_upc__include_accessories_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"OTB Capacity 24 Core SC-UPC (Include Accessories)\",\n    \"name\": \"otb_capacity_24_core_sc_upc__include_accessories_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"OTB Capacity 24 Core FC-UPC (Include Accessories)\",\n    \"name\": \"otb_capacity_24_core_fc_upc__include_accessories_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"OTB Capacity 24 Core FC-UPC (Include Accessories)\",\n    \"name\": \"otb_capacity_24_core_fc_upc__include_accessories_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"ODP Capacity 24 core SC-UPC (Include Accessories)\",\n    \"name\": \"odp_capacity_24_core_sc_upc__include_accessories_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"ODP Capacity 24 core SC-UPC (Include Accessories)\",\n    \"name\": \"odp_capacity_24_core_sc_upc__include_accessories_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"ODP Capacity 48 core SC-UPC (Include Accessories)\",\n    \"name\": \"odp_capacity_48_core_sc_upc__include_accessories_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"ODP Capacity 48 core SC-UPC (Include Accessories)\",\n    \"name\": \"odp_capacity_48_core_sc_upc__include_accessories_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Support Integration\",\n    \"name\": \"support_integration\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Support Integration\",\n    \"name\": \"support_integration_8741\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Test Electrical Optical Time Domain Reflectometer (OTDR) 2λ (1310 dan 1550) 2-way\",\n    \"name\": \"test_electrical_optical_time_domain_reflectometer__otdr__2?__1310_dan_1550__2_way\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Test Electrical Optical Time Domain Reflectometer (OTDR) 2λ (1310 dan 1550) 2-way\",\n    \"name\": \"test_electrical_optical_time_domain_reflectometer__otdr__2?__1310_dan_1550__2_way\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Test Electrical Optical Power Meter (OPM) 2λ (1310 dan 1550) 2-way\",\n    \"name\": \"test_electrical_optical_power_meter__opm__2?__1310_dan_1550__2_way\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Test Electrical Optical Power Meter (OPM) 2λ (1310 dan 1550) 2-way\",\n    \"name\": \"test_electrical_optical_power_meter__opm__2?__1310_dan_1550__2_way\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Documentation Hardcopy (1 Set Original and 2 Set Copy)\",\n    \"name\": \"documentation_hardcopy__1_set_original_and_2_set_copy_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Documentation Hardcopy (1 Set Original and 2 Set Copy)\",\n    \"name\": \"documentation_hardcopy__1_set_original_and_2_set_copy_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Documentation SoftCopy (2 pcs CD/DVD dan 1 USB/FDD )\",\n    \"name\": \"documentation_softcopy__2_pcs_cd_dvd_dan_1_usb_fdd__\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Documentation SoftCopy (2 pcs CD/DVD dan 1 USB/FDD )\",\n    \"name\": \"documentation_softcopy__2_pcs_cd_dvd_dan_1_usb_fdd__\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"BOQ Permit\",\n    \"name\": \"boq_permit\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Delivery\",\n    \"name\": \"delivery\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Material\",\n    \"name\": \"material\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Add Keamanan\",\n    \"name\": \"add_keamanan\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Expense\",\n    \"name\": \"expense\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Margin (Rp)\",\n    \"name\": \"margin__rp_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Margin (%)\",\n    \"name\": \"margin__%_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"New Cable\",\n    \"name\": \"new_cable\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Colo Tiang\",\n    \"name\": \"colo_tiang\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Colo Kabel\",\n    \"name\": \"colo_kabel\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Tiang 7\",\n    \"name\": \"tiang_7\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Tiang 9\",\n    \"name\": \"tiang_9\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Slak Kabel\",\n    \"name\": \"slak_kabel\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Jasa Instal Pole\",\n    \"name\": \"jasa_instal_pole\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Mob Demob\",\n    \"name\": \"mob_demob\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Terminasi\",\n    \"name\": \"terminasi\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Terminasi Per Core\",\n    \"name\": \"terminasi_per_core\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Instalasi Clamp\",\n    \"name\": \"instalasi_clamp\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"QTY Aksesories\",\n    \"name\": \"qty_aksesories\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Home Pas\",\n    \"name\": \"home_pas\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"New Cable\",\n    \"name\": \"new_cable_9650\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Colo Tiang\",\n    \"name\": \"colo_tiang_2479\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Colo Kabel\",\n    \"name\": \"colo_kabel_2631\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Tiang 7\",\n    \"name\": \"tiang_7_4492\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Tiang 9\",\n    \"name\": \"tiang_9_2319\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Slak Kabel\",\n    \"name\": \"slak_kabel_838\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Mob Demob\",\n    \"name\": \"mob_demob_9534\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Terminasi\",\n    \"name\": \"terminasi_2458\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Panjang OTDR\",\n    \"name\": \"panjang_otdr\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"New Kabel\",\n    \"name\": \"new_kabel\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Colo Tiang\",\n    \"name\": \"colo_tiang_997\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Colo Cable\",\n    \"name\": \"colo_cable\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Tiang 7\",\n    \"name\": \"tiang_7_5292\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Tiang 9\",\n    \"name\": \"tiang_9_1552\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Akses New Kabel\",\n    \"name\": \"akses_new_kabel\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Akses Colo Tiang\",\n    \"name\": \"akses_colo_tiang\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Slak New\",\n    \"name\": \"slak_new\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Slak Colo Tiang\",\n    \"name\": \"slak_colo_tiang\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"New Kabel\",\n    \"name\": \"new_kabel_8304\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Colo Tiang\",\n    \"name\": \"colo_tiang_8499\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Colo Kabel\",\n    \"name\": \"colo_kabel_528\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Tiang 7\",\n    \"name\": \"tiang_7_8467\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Tiang 9\",\n    \"name\": \"tiang_9_6061\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Slak (Sum)\",\n    \"name\": \"slak__sum_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"New Kabel\",\n    \"name\": \"new_kabel_4981\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Colo Tiang\",\n    \"name\": \"colo_tiang_1471\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Colo Kabel\",\n    \"name\": \"colo_kabel_9592\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Tiang 7\",\n    \"name\": \"tiang_7_6754\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Tiang 9\",\n    \"name\": \"tiang_9_8689\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Slak (Sum)\",\n    \"name\": \"slak__sum_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Taging Tiang (Sum)\",\n    \"name\": \"taging_tiang__sum_\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Closure\",\n    \"name\": \"closure\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"ODP\",\n    \"name\": \"odp\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"OTB\",\n    \"name\": \"otb\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Request Number\",\n    \"name\": \"request_number\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Document Number\",\n    \"name\": \"document_number\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Tgl Req\",\n    \"name\": \"tgl_req\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Tgl Signed\",\n    \"name\": \"tgl_signed\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging\",\n    \"name\": \"aging\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Status QA\",\n    \"name\": \"status_qa\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Request Number\",\n    \"name\": \"request_number_7093\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Document Number\",\n    \"name\": \"document_number_9384\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Tgl Req\",\n    \"name\": \"tgl_req_5337\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Tgl Signed\",\n    \"name\": \"tgl_signed_3708\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging\",\n    \"name\": \"aging_330\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Status PM\",\n    \"name\": \"status_pm\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Request Number\",\n    \"name\": \"request_number_960\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Document Number\",\n    \"name\": \"document_number_5673\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Tgl Req\",\n    \"name\": \"tgl_req_6488\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Tgl Signed\",\n    \"name\": \"tgl_signed_1782\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging\",\n    \"name\": \"aging_1985\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Status Sitac\",\n    \"name\": \"status_sitac\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Request Number\",\n    \"name\": \"request_number_9256\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Document Number\",\n    \"name\": \"document_number_2932\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Tgl Req\",\n    \"name\": \"tgl_req_7675\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Tgl Signed\",\n    \"name\": \"tgl_signed_6460\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging\",\n    \"name\": \"aging_8584\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Status Design\",\n    \"name\": \"status_design\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Request Number\",\n    \"name\": \"request_number_5741\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Document Number\",\n    \"name\": \"document_number_8193\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Tgl Req\",\n    \"name\": \"tgl_req_5903\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Tgl Signed\",\n    \"name\": \"tgl_signed_6999\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging\",\n    \"name\": \"aging_8221\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Status Operation\",\n    \"name\": \"status_operation\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Request Number\",\n    \"name\": \"request_number_5937\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Document Number\",\n    \"name\": \"document_number_6306\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Tgl Req\",\n    \"name\": \"tgl_req_3847\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Tgl Signed\",\n    \"name\": \"tgl_signed_436\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging\",\n    \"name\": \"aging_315\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Status GM & VP\",\n    \"name\": \"status_gm_&_vp\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Tgl Request\",\n    \"name\": \"tgl_request\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"PR Submit\",\n    \"name\": \"pr_submit\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"PSS PR Number\",\n    \"name\": \"pss_pr_number\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"PO Released\",\n    \"name\": \"po_released\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Aging\",\n    \"name\": \"aging_6298\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  },\n  {\n    \"label\": \"Status PR-PO\",\n    \"name\": \"status_pr_po\",\n    \"editable\": true,\n    \"autosize\": true,\n    \"edittype\": \"text\"\n  }\n]', '2023-02-11 09:09:32', '2023-08-13 22:41:54')");
        DB::statement($data);
        return true;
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
        // remove . from $data['po_in']
        $data['po_in'] = str_replace('.', '', @$data['po_in']);
        // calculate po_in with top_1 % and save to amount_top_1
        if (@$data['po_in'] && @strpos($data['top_1'], '%')) {
            $data['amount_top_1'] = (int) $data['po_in'] * str_replace('%', '', $data['top_1']) / 100;
        }
        if (@$data['po_in'] && @strpos($data['top_2'], '%')) {
            $data['amount_top_2'] = (int) $data['po_in'] * str_replace('%', '', $data['top_2']) / 100;
        }
        if (@$data['po_in'] && @strpos($data['top_3'], '%')) {
            $data['amount_top_3'] = (int) $data['po_in'] * str_replace('%', '', $data['top_3']) / 100;
        }
        if (@$data['po_in'] && @strpos($data['top_4'], '%')) {
            $data['amount_top_4'] = (int) $data['po_in'] * str_replace('%', '', $data['top_4']) / 100;
        }
        if (@$data['po_in'] && @strpos($data['top_5'], '%')) {
            $data['amount_top_5'] = (int) $data['po_in'] * str_replace('%', '', $data['top_5']) / 100;
        }
        if (@$data['po_in'] && @strpos($data['top_6'], '%')) {
            $data['amount_top_6'] = (int) $data['po_in'] * str_replace('%', '', $data['top_6']) / 100;
        }
        if (@$data['po_in'] && @strpos($data['term_1'], '%')) {
            $data['invoice_amount_term_1'] = (int) $data['po_in'] * str_replace('%', '', $data['term_1']) / 100;
        }
        if (@$data['po_in'] && @strpos($data['term_2'], '%')) {
            $data['invoice_amount_term_2'] = (int) $data['po_in'] * str_replace('%', '', $data['term_2']) / 100;
        }
        if (@$data['po_in'] && @strpos($data['term_3'], '%')) {
            $data['invoice_amount_term_3'] = (int) $data['po_in'] * str_replace('%', '', $data['term_3']) / 100;
        }
        if (@$data['po_in'] && @strpos($data['term_4'], '%')) {
            $data['invoice_amount_term_4'] = (int) $data['po_in'] * str_replace('%', '', $data['term_4']) / 100;
        }
        if (@$data['po_in'] && @strpos($data['term_5'], '%')) {
            $data['invoice_amount_term_5'] = (int) $data['po_in'] * str_replace('%', '', $data['term_5']) / 100;
        }
        if (@$data['po_in'] && @strpos($data['term_6'], '%')) {
            $data['invoice_amount_term_6'] = (int) $data['po_in'] * str_replace('%', '', $data['term_6']) / 100;
        }

        $this->log_row($id_project, $system_id, $data, $project_data->data);
        $project_data->data = json_encode($data);
        $project_data->save();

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
        $data = ProjectsData::where('id_project', 2)
        ->orwhere('id_project', 1)
        ->limit($limit)
        ->offset($offset)
        ->orderBy('id', 'desc')
        ->get();
        foreach ($data as $item) {
            $item->data = json_decode($item->data);
            $item->task = ProjectsTask::where([
                'system_id' => $item->system_id,
                'status' => 'INPROGRESS'
            ])->first();
            // decline
        }
        $total_data = ProjectsData::where('id_project', 2)->orwhere('id_project', 1)->count();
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
}
