<template>
    <b-form @submit="onSubmit">
        <h3>Input parameters</h3>
        <div class="fixedElement">
            <b-button v-on:click="edit=true" v-show="!edit" variant="primary">Edit</b-button>
            <b-button v-on:click="edit=false" v-show="edit" variant="danger">Cancel</b-button>
            <b-button v-show="edit" type="submit" variant="success">Submit</b-button>
        </div>
        
        <b-form-group id="I0"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="I0"
            label-for="I0">
            <b-form-select id="I0"
                :options="inputs"
                required
                v-model="form.I0"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="I1"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="I1"
            label-for="I1">
            <b-form-select id="I1"
                :options="inputs"
                required
                v-model="form.I1"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="I2"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="I2"
            label-for="I2">
            <b-form-select id="I2"
                :options="inputs"
                required
                v-model="form.I2"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="I3"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="I3"
            label-for="I3">
            <b-form-select id="I3"
                :options="inputs"
                required
                v-model="form.I3"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="I4"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="I4"
            label-for="I4">
            <b-form-select id="I4"
                :options="inputs"
                required
                v-model="form.I4"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="I5"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="I5"
            label-for="I5">
            <b-form-select id="I5"
                :options="inputs"
                required
                v-model="form.I5"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="I6"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="I6"
            label-for="I6">
            <b-form-select id="I6"
                :options="inputs"
                required
                v-model="form.I6"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="I7"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="I7"
            label-for="I7">
            <b-form-select id="I7"
                :options="inputs"
                required
                v-model="form.I7"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="I8"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="I8"
            label-for="I8">
            <b-form-select id="I8"
                :options="inputs"
                required
                v-model="form.I8"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="I9"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="I9"
            label-for="I9">
            <b-form-select id="I9"
                :options="inputs"
                required
                v-model="form.I9"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="I10"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="I10"
            label-for="I10">
            <b-form-select id="I10"
                :options="inputs"
                required
                v-model="form.I10"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="I11"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="I11"
            label-for="I11">
            <b-form-select id="I11"
                :options="inputs"
                required
                v-model="form.I11"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="I12"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="I12"
            label-for="I12">
            <b-form-select id="I12"
                :options="inputs"
                required
                v-model="form.I12"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="K1"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="K1"
            label-for="K1">
            <b-form-select id="K1"
                :options="inputs"
                required
                v-model="form.K1"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="K2"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="K2"
            label-for="K2">
            <b-form-select id="K2"
                :options="inputs"
                required
                v-model="form.K2"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="K3"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="K3"
            label-for="K3">
            <b-form-select id="K3"
                :options="inputs"
                required
                v-model="form.K3"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="K4"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="K4"
            label-for="K4">
            <b-form-select id="K4"
                :options="inputs"
                required
                v-model="form.K4"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="K5"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="K5"
            label-for="K5">
            <b-form-select id="K5"
                :options="inputs"
                required
                v-model="form.K5"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="K6"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="K6"
            label-for="K6">
            <b-form-select id="K6"
                :options="inputs"
                required
                v-model="form.K6"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="K7"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="K7"
            label-for="K7">
            <b-form-select id="K7"
                :options="inputs"
                required
                v-model="form.K7"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="K8"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="K8"
            label-for="K8">
            <b-form-select id="K8"
                :options="inputs"
                required
                v-model="form.K8"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="K9"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="K9"
            label-for="K9">
            <b-form-select id="K9"
                :options="inputs"
                required
                v-model="form.K9"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="K10"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="K10"
            label-for="K10">
            <b-form-select id="K10"
                :options="inputs"
                required
                v-model="form.K10"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="K11"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="K11"
            label-for="K11">
            <b-form-select id="K11"
                :options="inputs"
                required
                v-model="form.K11"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="K12"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="K12"
            label-for="K12">
            <b-form-select id="K12"
                :options="inputs"
                required
                v-model="form.K12"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="K13"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="K13"
            label-for="K13">
            <b-form-select id="K13"
                :options="inputs"
                required
                v-model="form.K13"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="K14"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="K14"
            label-for="K14">
            <b-form-select id="K14"
                :options="inputs"
                required
                v-model="form.K14"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="K15"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="K15"
            label-for="K15">
            <b-form-select id="K15"
                :options="inputs"
                required
                v-model="form.K15"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="K16"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="K16"
            label-for="K16">
            <b-form-select id="K16"
                :options="inputs"
                required
                v-model="form.K16"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="I13"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="I13"
            label-for="I13">
            <b-form-select id="I13"
                :options="inputs"
                required
                v-model="form.I13"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="I14"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="I14"
            label-for="I14">
            <b-form-select id="I14"
                :options="inputs"
                required
                v-model="form.I14"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="I15"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="I15"
            label-for="I15">
            <b-form-select id="I15"
                :options="inputs"
                required
                v-model="form.I15"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
    </b-form>
</template>
<script>
import axios from 'axios';
export default {
    data() {
        return {
            form: {
                I0: null,
                I1: null,
                I2: null,
                I3: null,
                I4: null,
                I5: null,
                I6: null,
                I7: null,
                I8: null,
                I9: null,
                I10: null,
                I11: null,
                I12: null,
                K1: null,
                K2: null,
                K3: null,
                K4: null,
                K5: null,
                K6: null,
                K7: null,
                K8: null,
                K9: null,
                K10: null,
                K11: null,
                K12: null,
                K13: null,
                K14: null,
                K15: null,
                K16: null,
                I13: null,
                I14: null,
                I15: null,
            },
            inputs: [
                { text: "Not set", value: 0},
                { text: "M0_", value: 1},
                { text: "M1_", value: 2},
                { text: "869", value: 3},
                { text: "K20", value: 4},
                { text: "DTS", value: 5},
                { text: "FOT", value: 6},
                { text: "804", value: 7},
                { text: "FR1", value: 8},
                { text: "805", value: 9},
                { text: "WTM", value: 10},
                { text: "FR2", value: 11},
                { text: "500", value: 12},
                { text: "501", value: 13},
                { text: "RUN", value: 14},
                { text: "DL1", value: 15},
                { text: "DL2", value: 16},
                { text: "K22", value: 17},
                { text: "DT2", value: 18},
                { text: "FT2", value: 19},
                { text: "DOB", value: 20},
                { text: "DOA", value: 21},
                { text: "SIF", value: 22},
                { text: "SIS", value: 23},
                { text: "DER", value: 24},
                { text: "FDT", value: 25},
                { text: "HD", value: 26},
                { text: "HU", value: 27},
                { text: "EMA", value: 28},
                { text: "LDB", value: 29},
                { text: "802", value: 30},
                { text: "FRM", value: 31},
                { text: "ERS", value: 32},
                { text: "M2", value: 33},
                { text: "M3", value: 34},
                { text: "M4", value: 35},
                { text: "DIK", value: 36},
                { text: "THR", value: 37},
                { text: "FKI", value: 38},
                { text: "DPM", value: 39},
                { text: "555", value: 40},
                { text: "FRC", value: 41},
                { text: "AGS", value: 42},
                { text: "RDY", value: 43},
                { text: "CAL", value: 44},
                { text: "UCM", value: 45},
                { text: "MKU", value: 46},
                { text: "VP1", value: 47},
                { text: "VP2", value: 48},
                { text: "VP3", value: 49},
                { text: "BR1", value: 50},
                { text: "BR2", value: 51},
                { text: "SGC", value: 52},
                { text: "SGO", value: 53},
                { text: "WM2", value: 54},
                { text: "DSB", value: 55},
                { text: "917", value: 56},
                { text: "918", value: 57},
                { text: "BAT", value: 58},
            ],
            error: null,
            interval: null,
            edit: false
        };
    },
    methods: {
        setFormFromResponse(data) {
            if (!this.edit) {
                this.form.I0 = parseInt(data.input_params.substring(8,10), 16);
                this.form.I1 = parseInt(data.input_params.substring(10,12), 16);
                this.form.I2 = parseInt(data.input_params.substring(12,14), 16);
                this.form.I3 = parseInt(data.input_params.substring(14,16), 16);
                this.form.I4 = parseInt(data.input_params.substring(16,18), 16);
                this.form.I5 = parseInt(data.input_params.substring(18,20), 16);
                this.form.I6 = parseInt(data.input_params.substring(20,22), 16);
                this.form.I7 = parseInt(data.input_params.substring(22,24), 16);
                this.form.I8 = parseInt(data.input_params.substring(24,26), 16);
                this.form.I9 = parseInt(data.input_params.substring(26,28), 16);
                this.form.I10 = parseInt(data.input_params.substring(28,30), 16);
                this.form.I11 = parseInt(data.input_params.substring(30,32), 16);
                this.form.I12 = parseInt(data.input_params.substring(32,34), 16);
                this.form.K1 = parseInt(data.input_params.substring(34,36), 16);
                this.form.K2 = parseInt(data.input_params.substring(36,38), 16);
                this.form.K3 = parseInt(data.input_params.substring(38,40), 16);
                this.form.K4 = parseInt(data.input_params.substring(40,42), 16);
                this.form.K5 = parseInt(data.input_params.substring(42,44), 16);
                this.form.K6 = parseInt(data.input_params.substring(44,46), 16);
                this.form.K7 = parseInt(data.input_params.substring(46,48), 16);
                this.form.K8 = parseInt(data.input_params.substring(48,50), 16);
                this.form.K9 = parseInt(data.input_params.substring(50,52), 16);
                this.form.K10 = parseInt(data.input_params.substring(52,54), 16);
                this.form.K11 = parseInt(data.input_params.substring(54,56), 16);
                this.form.K12 = parseInt(data.input_params.substring(56,58), 16);
                this.form.K13 = parseInt(data.input_params.substring(58,60), 16);
                this.form.K14 = parseInt(data.input_params.substring(60,62), 16);
                this.form.K15 = parseInt(data.input_params.substring(62,64), 16);
                this.form.K16 = parseInt(data.input_params.substring(64,66), 16);
                this.form.I13 = parseInt(data.input_params.substring(66,68), 16);
                this.form.I14 = parseInt(data.input_params.substring(68,70), 16);
                this.form.I15 = parseInt(data.input_params.substring(70,72), 16);
            }
        },
        fetchData() {
            axios.get('/api/lift-status').then(response => {
                this.setFormFromResponse(response.data);
            });
        },
        onSubmit (evt) {
            evt.preventDefault();
            var value = this.form.I0 + "," +
                this.form.I1 + "," +
                this.form.I2 + "," +
                this.form.I3 + "," +
                this.form.I4 + "," +
                this.form.I5 + "," +
                this.form.I6 + "," +
                this.form.I7 + "," +
                this.form.I8 + "," +
                this.form.I9 + "," +
                this.form.I10 + "," +
                this.form.I11 + "," +
                this.form.I12 + "," +
                this.form.K1 + "," +
                this.form.K2 + "," +
                this.form.K3 + "," +
                this.form.K4 + "," +
                this.form.K5 + "," +
                this.form.K6 + "," +
                this.form.K7 + "," +
                this.form.K8 + "," +
                this.form.K9 + "," +
                this.form.K10 + "," +
                this.form.K11 + "," +
                this.form.K12 + "," +
                this.form.K13 + "," +
                this.form.K14 + "," +
                this.form.K15 + "," +
                this.form.K16 + "," +
                this.form.I13 + "," +
                this.form.I14 + "," +
                this.form.I15;

            var params = {
                'value': value,
                'parameterType' : 'input_params'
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