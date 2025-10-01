<template>
    <div class="row justify-content-center parent">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header" @click="toggleExpand">{{title}}</div>
                <div class="card-body" v-if="this.show">
                    <slot></slot>
                </div>
            </div>
        </div>
    </div>
</template>
<style scoped>
    .card {
        width: 100%;
        margin: auto;
        position: relative;
        display: flex;
        flex-direction: column;
        min-width: 0;
        word-wrap: break-word;
        background-color: var(--bg-color);
        /* background-color: var(--color-pallete1); */
        background-clip: border-box;
        border: 1px solid rgba(255, 255, 255, 0.125);
        border-radius: 0.50rem;
        color: var(--font-color);
        box-shadow: inset 5px 5px 5px rgba(0, 0, 0, 0.2),  /*Inside Upper Left */
              inset -5px -5px 15px rgba(0, 0, 0, 0.1),  /*Inside Bottom  Right */
              5px 5px 15px rgba(0, 0, 0, 0.7), /*Outside Bottom Right*/
              -5px -5px 15px rgba(0, 0, 0, 0.1); /*Outside Upper Left */
              /* horizontal, vertical, blur, spread, colour */
    }
    .card-header {
        background: var(--doppler-green);
        color: white;
    }
    .parent {
        margin-top: 2em;
        margin-bottom: 1em;
        z-index: -2;
    }
    .row {
        margin-right: 0px !important;
        margin-left: 0px !important;
    }
    @media print{
        .no-print, .no-print *
        {
            display: none !important;
        }
        .card{
            background: white;
            color: black;
        }
        .card-header{
            color: black;
            font-size: 24px;
        }
        /* table, tr, th, td{
            border-color: black;
        } */
    }
</style>
<script>
export default {
    props: {
        title:  {
            required: true,
            type: String,
        },
        expand: {
            required: false,
            type: Boolean,
            default: true,
        },
        collapseAtClick: {
            required: false,
            type: Boolean,
            default: false,
        },
        defaultExpand: {
            required: false,
            type: Boolean,
            default: true,
        },

    },
    data(){
        return {
            show: false,
        }
    },
    computed: {
    },
    mounted() {
        this.show = this.defaultExpand
    },
    methods: {
        toggleExpand(){
            if(this.collapseAtClick){
                this.show = !this.show
            }
        }
    },

}
</script>
