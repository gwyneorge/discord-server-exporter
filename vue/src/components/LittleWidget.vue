<template>
    <div class="row justify-content-center parent">
        <div class="">
            <div class="card">
                <div class="card-header">{{title}}</div>
                <div class="card-body">
                    <slot></slot>
                </div>
            </div>
        </div>
    </div>
</template>
<style scoped>
    .card {
        width: 100%;
        max-width: 500px;
        margin: auto;
        height: 100%;
        /* position: relative; */
        /* display: flex; */
        /* flex-direction: column; */
        min-width: 150px;
        /* max-width: 32vw; */
        word-wrap: break-word;
        /* background-color: #2b2b2b; */
        background: var(--bg-color);
        /* background: -moz-linear-gradient(126deg, rgba(0,0,0,1) 0%, rgba(57,57,57,1) 100%, rgba(77,77,77,1) 100%);
        background: -webkit-linear-gradient(126deg, rgba(0,0,0,1) 0%, rgba(57,57,57,1) 100%, rgba(77,77,77,1) 100%);
        background: linear-gradient(126deg, rgba(0,0,0,1) 0%, rgba(57,57,57,1) 100%, rgba(77,77,77,1) 100%);
        filter: progid:DXImageTransform.Microsoft.gradient(startColorstr="#000000",endColorstr="#4d4d4d",GradientType=1); */
        background-clip: border-box;
        border: 1px solid rgba(255, 255, 255, 0.125);
        border-radius: 0.5rem;
       color: var(--font-color);
       box-shadow: inset 5px 5px 5px rgba(0, 0, 0, 0.2),  /*Inside Upper Left */
              inset -5px -5px 15px rgba(0, 0, 0, 0.1),  /*Inside Bottom  Right */
              5px 5px 15px rgba(12, 8, 236, 0.3), /*Outside Bottom Right*/
              -5px -5px 15px rgba(0, 0, 0, 0.1); /*Outside Upper Left */
              /* horizontal, vertical, blur, spread, colour */
    }
    .parent {
        margin-top: 2em;
        margin-bottom: 1em;
        width: 100%;
    }
    .row {
        margin-right: 0px;
        margin-left: 0px;
    }
    .card-header{
        border-bottom: 1px solid rgba(12, 8, 236, 0.125)
    }
</style>
<script>
export default {
    props: {
        title:  {
            required: true,
            type: String,
        }
    },
    data(){
        return {

        }
    }
}
</script>
