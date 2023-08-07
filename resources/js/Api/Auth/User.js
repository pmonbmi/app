import Api from "../Api";
import Csrf from "../Csrf";

export default {
    getPersonalData(id) {
        return Api.get("/user/"+ id)
    },
    getAdmin() {
        return Api.get("/user/admin/list")
    },
    savePersonalData(id, data) {
        return Api.post("/user/save/"+ id, data)
    },
    changePassword(id, data) {
        return Api.post("/user/change-password/"+ id, data)
    },
    addNew(data) {
        return Api.post("/user/admin/add", data)
    },
    deleteUser(id) {
        return Api.delete("/user/admin/delete/"+ id)
    }


};