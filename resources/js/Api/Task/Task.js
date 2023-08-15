import Api from "../Api";
import Csrf from "../Csrf";

export default {
    get(id, limit, offset, search) {
        return Api.get("/task", { params: { id: id, limit: limit, offset: offset, search: search} } )
    },
    detail(id) {
        return Api.get("/task/detail/"+ id)
    },
    accept(id) {
        return Api.post("/task/accept", { id: id })
    },
    decline(id, reason) {
        return Api.post("/task/decline", { id: id, reason: reason })
    },
    updatePlan(date, id) {
        return Api.post("/task/update_plan", { date: date, id: id })
    },
    updateTask(category, system_id) {
        return Api.post("/task/update_task", { category: category, system_id: system_id })
    },
    getActivities(system_id) {
        return Api.get("/task/activities", {
            params: {
                system_id: system_id
            }
        })
    }
};