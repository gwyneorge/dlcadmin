<template>
    <b-form @submit="onSubmit">
        <h3>Time parameters (C)</h3>
        <div class="fixedElement">
            <b-button v-on:click="edit=true" v-show="!edit" variant="primary">Edit</b-button>
            <b-button v-on:click="edit=false" v-show="edit" variant="danger">Cancel</b-button>
            <b-button v-show="edit" type="submit" variant="success">Submit</b-button>
        </div>
        
        <b-form-group id="c01"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="C01 - Busy period"
            label-for="c01">
            <b-form-input id="c01"
                type="number"
                v-model="form.c01"
                min=20
                max=999
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>
        
        <b-form-group id="c02"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="C02 - Park wait time"
            label-for="c02">
            <b-form-input id="c02"
                type="number"
                v-model="form.c02"
                min=0
                max=9999
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>
        
        <b-form-group id="c03"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="C03 - Open wait period"
            label-for="c03">
            <b-form-input id="c03"
                type="number"
                v-model="form.c03"
                min=0
                max=500
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>
        
        <b-form-group id="c04"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="C04 - Door open period"
            label-for="c04">
            <b-form-input id="c04"
                type="number"
                v-model="form.c04"
                min=0
                max=999
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>
        
        <b-form-group id="c05"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="C05 - Door lock wait period"
            label-for="c05">
            <b-form-input id="c05"
                type="number"
                v-model="form.c05"
                min=0
                max=999
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>
        
        <b-form-group id="c06"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="C06 - In floor wait period"
            label-for="c06">
            <b-form-input id="c06"
                type="number"
                v-model="form.c06"
                min=20
                max=999
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>
        
        <b-form-group id="c07"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="C07 - Startup delay"
            label-for="c07">
            <b-form-input id="c07"
                type="number"
                v-model="form.c07"
                min=0
                max=100
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>
        
        <b-form-group id="c08"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="C08 - Fast maximum period"
            label-for="c08">
            <b-form-input id="c08"
                type="number"
                v-model="form.c08"
                min=0
                max=9999
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>
        
        <b-form-group id="c09"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="C09 - Slow speed maximum period"
            label-for="c09">
            <b-form-input id="c09"
                type="number"
                v-model="form.c09"
                min=0
                max=999
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>
        
        <b-form-group id="c10"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="C10 - Arch travel"
            label-for="c10">
            <b-form-input id="c10"
                type="number"
                v-model="form.c10"
                min=0
                max=999
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>
        
        <b-form-group id="c11"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="C11 - Group door open period"
            label-for="c11">
            <b-form-input id="c11"
                type="number"
                v-model="form.c11"
                min=6
                max=999
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>
        
        <b-form-group id="c12"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="C12 - Brake delay time"
            label-for="c12">
            <b-form-input id="c12"
                type="number"
                v-model="form.c12"
                min=0
                max=100
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>
        
        <b-form-group id="c13"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="C13 - Motor valve delay time"
            label-for="c13">
            <b-form-input id="c13"
                type="number"
                v-model="form.c13"
                min=0
                max=99
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>
        
        <b-form-group id="c14"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="C14 - Star delta switching period"
            label-for="c14">
            <b-form-input id="c14"
                type="number"
                v-model="form.c14"
                min=0
                max=99
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>
        
        <b-form-group id="c15"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="C01 - Valve motor delay time"
            label-for="c15">
            <b-form-input id="c15"
                type="number"
                v-model="form.c15"
                min=0
                max=99
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>
        
        <b-form-group id="c16"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="C16 - Maximum busy time"
            label-for="c16">
            <b-form-input id="c16"
                type="number"
                v-model="form.c16"
                min=0
                max=30000
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>
        
        <b-form-group id="c17"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="C17 - Pawl motion up"
            label-for="c17">
            <b-form-input id="c17"
                type="number"
                v-model="form.c17"
                min=0
                max=999
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>
        
        <b-form-group id="c18"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="C18 - Pawl lock wait"
            label-for="c18">
            <b-form-input id="c18"
                type="number"
                v-model="form.c18"
                min=0
                max=999
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>
        
        <b-form-group id="c19"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="C19 - Pawl pressure wait"
            label-for="c19">
            <b-form-input id="c19"
                type="number"
                v-model="form.c19"
                min=0
                max=999
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>
        
        <b-form-group id="c20"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="C20 - DTS Button relay"
            label-for="c20">
            <b-form-input id="c20"
                type="number"
                v-model="form.c20"
                min=0
                max=150
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>
        
        <b-form-group id="c21"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="C21 - Maximum motion wait period"
            label-for="c21">
            <b-form-input id="c21"
                type="number"
                v-model="form.c21"
                min=0
                max=100
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>
        
        <b-form-group id="c22"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="C22 - Retiring cam delay"
            label-for="c22">
            <b-form-input id="c22"
                type="number"
                v-model="form.c22"
                min=0
                max=160
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>
        
        <b-form-group id="c23"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="C23 - Level overflow"
            label-for="c23">
            <b-form-input id="c23"
                type="number"
                v-model="form.c23"
                min=0
                max=500
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>
        
        <b-form-group id="c24"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="C24 - Door open delay"
            label-for="c24">
            <b-form-input id="c24"
                type="number"
                v-model="form.c24"
                min=0
                max=35
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>
        
        <b-form-group id="c25"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="C25 - Maximum ERS period"
            label-for="c25">
            <b-form-input id="c25"
                type="number"
                v-model="form.c25"
                min=600
                max=5000
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>
        
        <b-form-group id="c26"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="C26 - Fast delay timer"
            label-for="c26">
            <b-form-input id="c26"
                type="number"
                v-model="form.c26"
                min=0
                max=99
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>
        
        <b-form-group id="c27"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="C27 - Direction delay"
            label-for="c27">
            <b-form-input id="c27"
                type="number"
                v-model="form.c27"
                min=0
                max=110
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>
        
        <b-form-group id="c28"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="C28 - Maximum motor time"
            label-for="c28">
            <b-form-input id="c28"
                type="number"
                v-model="form.c28"
                min=200
                max=3000
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>
        
        <b-form-group id="c29"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="C29 - ERS door open period"
            label-for="c29">
            <b-form-input id="c29"
                type="number"
                v-model="form.c29"
                min=20
                max=300
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>
        
        <b-form-group id="c30"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="C30 - K20 period"
            label-for="c30">
            <b-form-input id="c30"
                type="number"
                v-model="form.c30"
                min=6
                max=200
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>
        
        <b-form-group id="c31"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="C31 - K22 period"
            label-for="c31">
            <b-form-input id="c31"
                type="number"
                v-model="form.c31"
                min=6
                max=200
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>
        
        <b-form-group id="c32"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="C32 - Loading period"
            label-for="c32">
            <b-form-input id="c32"
                type="number"
                v-model="form.c32"
                min=0
                max=9999
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>
        
        <b-form-group id="c33"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="C33 - Encoder control"
            label-for="c33">
            <b-form-input id="c33"
                type="number"
                v-model="form.c33"
                min=20
                max=99
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>
        
        <b-form-group id="c34"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="C34 - Contactor delay"
            label-for="c34">
            <b-form-input id="c34"
                type="number"
                v-model="form.c34"
                min=0
                max=10
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>
        
        <b-form-group id="c35"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="C35 - Priority period"
            label-for="c35">
            <b-form-input id="c35"
                type="number"
                v-model="form.c35"
                min=300
                max=3000
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>
        
        <b-form-group id="c36"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="C36 - Cam delay"
            label-for="c36">
            <b-form-input id="c36"
                type="number"
                v-model="form.c36"
                min=0
                max=60
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>
        
        <b-form-group id="c37"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="C37 - UPS ERS delay"
            label-for="c37">
            <b-form-input id="c37"
                type="number"
                v-model="form.c37"
                min=20
                max=200
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>
        
        <b-form-group id="c38"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="C38 - AGS delay"
            label-for="c38">
            <b-form-input id="c38"
                type="number"
                v-model="form.c38"
                min=100
                max=9999
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>
        
        <b-form-group id="c39"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="C39 - Early door delay"
            label-for="c39">
            <b-form-input id="c39"
                type="number"
                v-model="form.c39"
                min=0
                max=50
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>
        
        <b-form-group id="c40"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="C40 - Maximum open state"
            label-for="c40">
            <b-form-input id="c40"
                type="number"
                v-model="form.c40"
                min=0
                max=3000
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>
        
        <b-form-group id="c41"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="C41 - Gong period"
            label-for="c41">
            <b-form-input id="c41"
                type="number"
                v-model="form.c41"
                min=10
                max=200
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>
        
        <b-form-group id="c42"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="C42 - Speed governor stop delay"
            label-for="c42">
            <b-form-input id="c42"
                type="number"
                v-model="form.c42"
                min=0
                max=80
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>
        
        <b-form-group id="c43"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="C43 - ERS start wit"
            label-for="c43">
            <b-form-input id="c43"
                type="number"
                v-model="form.c43"
                min=0
                max=200
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>
        
        <b-form-group id="c44"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="C44 - Photocell period"
            label-for="c44">
            <b-form-input id="c44"
                type="number"
                v-model="form.c44"
                min=20
                max=500
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>
        
        <b-form-group id="c45"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="C45 - MI run delay"
            label-for="c45">
            <b-form-input id="c45"
                type="number"
                v-model="form.c45"
                min=0
                max=30
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>
    </b-form>
</template>
<script>
import axios from 'axios';
export default {
    data() {
        return {
            form: {
                c01: null,
                c02: null,
                c03: null,
                c04: null,
                c05: null,
                c06: null,
                c07: null,
                c08: null,
                c09: null,
                c10: null,
                c11: null,
                c12: null,
                c13: null,
                c14: null,
                c15: null,
                c16: null,
                c17: null,
                c18: null,
                c19: null,
                c20: null,
                c21: null,
                c22: null,
                c23: null,
                c24: null,
                c25: null,
                c26: null,
                c27: null,
                c28: null,
                c29: null,
                c30: null,
                c31: null,
                c32: null,
                c33: null,
                c34: null,
                c35: null,
                c36: null,
                c37: null,
                c38: null,
                c39: null,
                c40: null,
                c41: null,
                c42: null,
                c43: null,
                c44: null,
                c45: null,
            },
            error: null,
            interval: null,
            edit: false
        };
    },
    methods: {
        setFormFromResponse(data) {
            if (!this.edit) {
                this.form.c01 = parseInt(data.time_params.substring(8,12), 16);
                this.form.c02 = parseInt(data.time_params.substring(12,16), 16);
                this.form.c03 = parseInt(data.time_params.substring(16,20), 16);
                this.form.c04 = parseInt(data.time_params.substring(20,24), 16);
                this.form.c05 = parseInt(data.time_params.substring(24,28), 16);
                this.form.c06 = parseInt(data.time_params.substring(28,32), 16);
                this.form.c07 = parseInt(data.time_params.substring(32,36), 16);
                this.form.c08 = parseInt(data.time_params.substring(36,40), 16);
                this.form.c09 = parseInt(data.time_params.substring(40,44), 16);
                this.form.c10 = parseInt(data.time_params.substring(44,48), 16);
                this.form.c11 = parseInt(data.time_params.substring(48,52), 16);
                this.form.c12 = parseInt(data.time_params.substring(52,56), 16);
                this.form.c13 = parseInt(data.time_params.substring(56,60), 16);
                this.form.c14 = parseInt(data.time_params.substring(60,64), 16);
                this.form.c15 = parseInt(data.time_params.substring(64,68), 16);
                this.form.c16 = parseInt(data.time_params.substring(68,72), 16);
                this.form.c17 = parseInt(data.time_params.substring(72,76), 16);
                this.form.c18 = parseInt(data.time_params.substring(76,80), 16);
                this.form.c19 = parseInt(data.time_params.substring(80,84), 16);
                this.form.c20 = parseInt(data.time_params.substring(84,88), 16);
                this.form.c21 = parseInt(data.time_params.substring(88,92), 16);
                this.form.c22 = parseInt(data.time_params.substring(92,96), 16);
                this.form.c23 = parseInt(data.time_params.substring(96,100), 16);
                this.form.c24 = parseInt(data.time_params.substring(100,104), 16);
                this.form.c25 = parseInt(data.time_params.substring(104,108), 16);
                this.form.c26 = parseInt(data.time_params.substring(108,112), 16);
                this.form.c27 = parseInt(data.time_params.substring(112,116), 16);
                this.form.c28 = parseInt(data.time_params.substring(116,120), 16);
                this.form.c29 = parseInt(data.time_params.substring(120,124), 16);
                this.form.c30 = parseInt(data.time_params.substring(124,128), 16);
                this.form.c31 = parseInt(data.time_params.substring(128,132), 16);
                this.form.c32 = parseInt(data.time_params.substring(132,136), 16);
                this.form.c33 = parseInt(data.time_params.substring(136,140), 16);
                this.form.c34 = parseInt(data.time_params.substring(140,144), 16);
                this.form.c35 = parseInt(data.time_params.substring(144,148), 16);
                this.form.c36 = parseInt(data.time_params.substring(148,152), 16);
                this.form.c37 = parseInt(data.time_params.substring(152,156), 16);
                this.form.c38 = parseInt(data.time_params.substring(156,160), 16);
                this.form.c39 = parseInt(data.time_params.substring(160,164), 16);
                this.form.c40 = parseInt(data.time_params.substring(164,168), 16);
                this.form.c41 = parseInt(data.time_params.substring(168,172), 16);
                this.form.c42 = parseInt(data.time_params.substring(172,176), 16);
                this.form.c43 = parseInt(data.time_params.substring(176,180), 16);
                this.form.c44 = parseInt(data.time_params.substring(180,184), 16);
                this.form.c45 = parseInt(data.time_params.substring(184,188), 16);
            }
        },
        fetchData() {
            axios.get('/api/lift-status').then(response => {
                this.setFormFromResponse(response.data);
            });
        },
        onSubmit (evt) {
            evt.preventDefault();
            var value = this.form.c01 + "," +
                this.form.c02 + "," +
                this.form.c03 + "," +
                this.form.c04 + "," +
                this.form.c05 + "," +
                this.form.c06 + "," +
                this.form.c07 + "," +
                this.form.c08 + "," +
                this.form.c09 + "," +
                this.form.c10 + "," +
                this.form.c11 + "," +
                this.form.c12 + "," +
                this.form.c13 + "," +
                this.form.c14 + "," +
                this.form.c15 + "," +
                this.form.c16 + "," +
                this.form.c17 + "," +
                this.form.c18 + "," +
                this.form.c19 + "," +
                this.form.c20 + "," +
                this.form.c21 + "," +
                this.form.c22 + "," +
                this.form.c23 + "," +
                this.form.c24 + "," +
                this.form.c25 + "," +
                this.form.c26 + "," +
                this.form.c27 + "," +
                this.form.c28 + "," +
                this.form.c29 + "," +
                this.form.c30 + "," +
                this.form.c31 + "," +
                this.form.c32 + "," +
                this.form.c33 + "," +
                this.form.c34 + "," +
                this.form.c35 + "," +
                this.form.c36 + "," +
                this.form.c37 + "," +
                this.form.c38 + "," +
                this.form.c39 + "," +
                this.form.c40 + "," +
                this.form.c41 + "," +
                this.form.c42 + "," +
                this.form.c43 + "," +
                this.form.c44 + "," +
                this.form.c45;

            var params = {
                'value': value,
                'parameterType' : 'time_params'
            };
            axios.post('/api/lift-param-change', params).then(response => {
               this.edit = false; 
            });
        },
    },
    created() {
        this.fetchData();

        this.interval = setInterval(function () {
            this.fetchData();
        }.bind(this), 1000); 
    },
    beforeDestroy: function(){
        clearInterval(this.interval);
    }
}
</script>