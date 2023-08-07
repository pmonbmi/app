<template>
    <div class="row">
        <div class="col-xs-12">
            <div class="invisible">
                <button data-target="#sidebar2" type="button" class="pull-left menu-toggler navbar-toggle">
                    <span class="sr-only">Toggle sidebar</span>
                    <i class="ace-icon fa fa-dashboard white bigger-125"></i>
                </button>
                <div id="sidebar2" class="sidebar responsive menu-min ace-save-state">
                    <ul class="nav nav-list">
                        <!-- looping dynamic -->
                        <li v-for="(item, index) in items" :key="index">
                            <a href="javascript:void(0)" @click="action(item.action, item.params)" v-if="!item.dropdown">
                                <i class="menu-icon" :class=" item.icon "></i>
                                <span class="menu-text"> {{ item.text }} </span>
                            </a>
                            <a class="dropdown-toggle" href="javascript:void(0)" v-if="item.dropdown">
                                <i class="menu-icon" :class=" item.icon "></i>
                                <span class="menu-text"> {{ item.text }} </span>
                            </a>
                            <b class="arrow"></b>
                            <ul class="submenu can-scroll ace-scroll scroll-disabled" v-if="item.dropdown">
                                <li v-for="(item2, index2) in item.dropdown" :key="index2">
                                    <a  href="javascript:void(0)" @click="action(item2.action, item2.params)">
                                        <i class="menu-icon fa fa-caret-right"></i>
                                        {{ item2.text }}
                                    </a>

                                    <b class="arrow"></b>
                                </li>
                            </ul>
                        </li>
                    </ul><!-- /.nav-list -->

                    <div class="sidebar-toggle sidebar-collapse">
                        <i id="sidebar3-toggle-icon" class="ace-icon fa fa-angle-double-right ace-save-state"
                            data-icon1="ace-icon fa fa-angle-double-left"
                            data-icon2="ace-icon fa fa-angle-double-right"></i>
                    </div>
                </div><!-- .sidebar -->
            </div>
        </div><!-- /.col -->
    </div><!-- /.row -->
</template>
<script>
export default {
    props: ['items'],
    name: 'Toolbar',
    data() {
        return {
        }
    },
    methods: {
        action(action, params = null) {
            this.$emit('').$parent[action](params);
        }
    },
    beforeDestroy() {
        $('#sidebar2').remove();
    },
    mounted() {
        $('#sidebar2').insertBefore('.page-content');
        $('.page-content').addClass('main-content');
    },
}
</script>