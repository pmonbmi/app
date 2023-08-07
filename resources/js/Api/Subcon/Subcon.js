import Api from "../Api";
import Csrf from "../Csrf";

export default {
    get(role) {
        return Api.get("/subcon", { params: { role: role } })
    },
    saveSubcon(system_id, data, role, type = '') {
        return Api.post("/subcon", { system_id: system_id, data: data, role: role, type: type })
    }
};