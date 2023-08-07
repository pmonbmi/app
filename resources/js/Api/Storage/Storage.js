import Api from "../Api";
import Csrf from "../Csrf";

export default {
    getProjects(id) {
        return Api.get("/storage/projects", { params: { id: id} } )
    },
    getInfo() {
        return Api.get("/storage/info")
    },
    getTask(id, system_id, task) {
        return Api.get("/storage/detail_task", { params: { 
            id: id,
            system_id: system_id,
            task: task
        } } )
    },
};