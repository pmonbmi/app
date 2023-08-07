<template>
    <footer class="footer">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    {{ date }} © BMI (Bach Multi Infrastruktur)
                </div>
                <div class="col-sm-6">
                    <div class="text-sm-end d-none d-sm-block">
                        Version : <router-link to="/changelog" class="text-primary">1.0.1-alpha</router-link>
                    </div>
                </div>
            </div>
        </div>
    </footer>
</template>
<script>
export default {
    name: 'Footer',
    data() {
        return {
            date: new Date().getFullYear()
        }
    },
    methods: {
        //
    },
    mounted() {
    }
}
</script>