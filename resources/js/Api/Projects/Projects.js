import Api from "../Api";
import Csrf from "../Csrf";

export default {
    get(id, template = false) {
        return Api.get("/projects", { params: { id: id, template: template} } )
    },
    column(id, template = false) {
        return Api.get("/projects/column", { params: { id: id, template: template} } )
    },
    addColumn(id, data) {
        return Api.post("/projects/column", { id: id, data: data })
    },
    deleteColumn(id, name) {
        return Api.delete("/projects/column", { params: { id: id, name: name} } )
    },
    updateColumn(id, name, data) {
        return Api.put("/projects/column", { id: id, name: name, data: data })
    },
    moveUp(id, name) {
        return Api.put("/projects/column/up", { id: id, name: name })
    },
    moveDown(id, name) {
        return Api.put("/projects/column/down", { id: id, name: name })
    },
    getLogs(id, sid, date) {
        return Api.get("/projects/logs", { params: { id: id, sid: sid, date: date} } )
    },
    getProjectLogs(id) {
        return Api.get("/projects/list", { params: { id: id} } )
    },
    getTemplate(id) {
        return Api.get("/projects/template", { params: { id: id} } )
    },
    saveTemplate(id, template, data) {
        return Api.post("/projects/template", { id: id, template: template, data: data })
    },
    NewTemplate(id, template_name, template) {
        return Api.post("/projects/new_template", { id: id, template_name: template_name, template: template })
    },
    deleteTemplate(id, template) {
        return Api.delete("/projects/template", { params: { id: id, template: template} } )
    },
    getProjectStatus(limit, offset, search, id_project) {
        return Api.get("/projects/status", { params: { limit: limit, offset: offset, search: search, id_project: id_project} } )
    },
    getTP() {
        return Api.get("/projects/tp")
    },
    getProjectType() {
        return Api.get("/projects/project_type")
    },
    getAchievement(id, id_project, date) {
        return Api.get("/projects/achievement", {
            params: {
                tp: id,
                id_project: id_project,
                date: date
            }
        })
    },
    getAcceptance(id, id_project, date) {
        return Api.get("/projects/acceptance", {
            params: {
                tp: id,
                id_project: id_project,
                date: date
            }
        })
    },
    filter(id, filter) {
        return Api.post("/projects/filter", { id: id, filter: filter })
    },
    saveFilter(id, value, filter) {
        return Api.post("/projects/save_filter", { id: id, value: value, filter: filter })
    },
};