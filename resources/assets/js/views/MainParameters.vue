<template>
    <b-form @submit="onSubmit">
        <h3>Main parameters (A)</h3>
        <div class="fixedElement">
            <b-button v-on:click="edit=true" v-show="!edit" variant="primary">Edit</b-button>
            <b-button v-on:click="edit=false" v-show="edit" variant="danger">Cancel</b-button>
            <b-button v-show="edit" type="submit" variant="success">Submit</b-button>
        </div>
        <b-form-group id="noOfStops"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="A01 - Number of stops"
            label-for="noOfStops">
            <b-form-input id="noOfStops"
                type="number"
                v-model="form.noOfStops"
                min=1
                max=64
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>

        <b-form-group id="commandSystem"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="A02 - Command system"
            label-for="commandSystem">
            <b-form-select id="commandSystem"
                :options="commandSystems"
                required
                v-model="form.commandSystem"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="liftType"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="A03 - Lift type"
            label-for="liftType">
            <b-form-select id="liftType"
                :options="liftTypes"
                required
                v-model="form.liftType"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="doorType"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="A04 - Door type"
            label-for="doorType">
            <b-form-select id="doorType"
                :options="doorTypes"
                required
                v-model="form.doorType"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="floorSelectorSystem"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="A05 - Floor selector system"
            label-for="floorSelectorSystem">
            <b-form-select id="floorSelectorSystem"
                :options="floorSelectorSystems"
                required
                v-model="form.floorSelectorSystem"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="preopeningDoor"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="A06 - Preopening doors"
            label-for="preopeningDoor">
            <b-form-select id="preopeningDoor"
                :options="preopeningDoors"
                required
                v-model="form.preopeningDoor"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="leveling"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="A07 - Leveling"
            label-for="leveling">
            <b-form-select id="leveling"
                :options="levelings"
                required
                v-model="form.leveling"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="noOfAutomaticDoorsInCabin"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="A08 - Number of automatic doors in cabin"
            label-for="noOfAutomaticDoorsInCabin">
            <b-form-select id="noOfAutomaticDoorsInCabin"
                :options="noOfAutomaticDoorsInCabins"
                required
                v-model="form.noOfAutomaticDoorsInCabin"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="controllerShaftCommunication"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="A09 - Controller - Shaft communication"
            label-for="controllerShaftCommunication">
            <b-form-select id="controllerShaftCommunication"
                :options="controllerShaftCommunications"
                required
                v-model="form.controllerShaftCommunication"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="noOfStoppers"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="A10 - Number of stoppers"
            label-for="noOfStoppers">
            <b-form-select id="noOfStoppers"
                :options="noOfStoppers"
                required
                v-model="form.noOfStoppers"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="highSpeed"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="A11 - High speed"
            label-for="highSpeed">
            <b-form-select id="highSpeed"
                :options="highSpeeds"
                required
                v-model="form.highSpeed"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="group"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="A12 - Simplex - Group"
            label-for="group">
            <b-form-select id="group"
                :options="groups"
                required
                v-model="form.group"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="groupNo"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="A13 - Group number"
            label-for="groupNo">
            <b-form-input id="groupNo"
                type="number"
                v-model="form.groupNo"
                min=0
                max=7
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>

        <b-form-group id="missingFloorBelow"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="A14 - Missing floor below"
            label-for="missingFloorBelow">
            <b-form-input id="missingFloorBelow"
                type="number"
                v-model="form.missingFloorBelow"
                min=0
                max=5
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>

        <b-form-group id="missingFloorAbove"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="A15 - Missing floor above"
            label-for="missingFloorAbove">
            <b-form-input id="missingFloorAbove"
                type="number"
                v-model="form.missingFloorAbove"
                min=0
                max=5
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>

        <b-form-group id="entranceFloor"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="A16 - Entrance floor"
            label-for="entranceFloor">
            <b-form-input id="entranceFloor"
                type="number"
                v-model="form.entranceFloor"
                min=0
                max=8
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>

        <b-form-group id="ucmController"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="A17 - UCM controller"
            label-for="ucmController">
            <b-form-select id="ucmController"
                :options="ucmControllers"
                required
                v-model="form.ucmController"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="targetDistance"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="A18 - Target distance"
            label-for="targetDistance">
            <b-form-select id="targetDistance"
                :options="targetDistances"
                required
                v-model="form.targetDistance"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="homelift"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="A19 - Homelift"
            label-for="homelift">
            <b-form-select id="homelift"
                :options="homelifts"
                required
                v-model="form.homelift"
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
                noOfStops: null,
                commandSystem: null,
                liftType: null,
                doorType: null,
                floorSelectorSystem: null,
                preopeningDoor: null,
                leveling: null,
                noOfAutomaticDoorsInCabin: null,
                controllerShaftCommunication: null,
                noOfStoppers: null,
                highSpeed: null,
                group: null,
                groupNo: null,
                missingFloorBelow: null,
                missingFloorAbove: null,
                entranceFloor: null,
                ucmController: null,
                targetDistance: null,
                homelift: null
            },
            targetDistances: [
                { text: 'Floor Number', value: 0},
                { text: 'Distance', value: 1},
            ],
            homelifts: [
                { text: 'Normal lift', value: 0},
                { text: 'Homelift', value: 1},
            ],
            ucmControllers: [
                { text: 'Not Present', value: 0},
                { text: 'GMV NGV – A3', value: 1},
                { text: 'BUCHER DSV – A3', value: 2},
                { text: 'Gearless', value: 3},
                { text: 'Speed Governor 1 (Monitoring both SGO and SGC inputs)', value: 4},
                { text: 'BLAIN L10 – A3', value: 5},
                { text: 'Speed Governor 2 (Monitoring only SGO input)', value: 6},
                { text: 'GMV 3010 DLV – A3', value: 7},
                { text: 'BUCHER iValve', value: 8}
            ],
            groups: [
                { text: 'Simplex', value: 0},
                { text: 'Group', value: 1},
            ],
            highSpeeds: [
                { text: 'No', value: 0},
                { text: '3 Speed HIGH (Only in VVVF)', value: 1},
                { text: '4 Speed ULTRA (Only in VVVF)', value: 2}
            ],
            noOfStoppers: [
                { text: 'One Stopper (MK)', value: 0},
                { text: 'Two Stoppers (MKU and MKD)', value: 1}
            ],
            controllerShaftCommunications: [
                { text: 'Parallel', value: 0},
                { text: 'Car Serial', value: 1},
                { text: 'Serial', value: 2}
            ],
            noOfAutomaticDoorsInCabins:[
                { text: 'One Door', value: 1},
                { text: 'Two Doors', value: 2}
            ],
            commandSystems: [
                { text: 'Simple Push Button', value: 0},
                { text: 'Simple Collective', value: 1},
                { text: 'One Button Down Collective', value: 2},
                { text: 'One Button Up Collective', value: 3},
                { text: 'Two Buttons Full Collective', value: 4},
            ],
            liftTypes: [
                { text: 'One Speed Rope Lift', value: 1 },
                { text: 'Two Speed Rope Lift', value: 2 },
                { text: 'Hydraulic Lift', value: 3 },
                { text: 'VVVF1', value: 4 },
                { text: 'VVVF2', value: 5 },
                { text: 'FUJI Closed Loop', value: 6 },
                { text: 'RST', value: 7 },
                { text: 'VVVF3', value: 8 },
                { text: 'KEB', value: 9 },
                { text: 'DIETZ', value: 10 },
                { text: 'FUJILIFT', value: 11 },
            ],
            doorTypes: [
                {text: "Wing Door", value: 0},
                {text: "Wing+Cabin Door", value: 1},
                {text: "Full Automatic Door", value: 2}
            ],
            floorSelectorSystems: [
                {text: "Mono-stable Shalter", value: 0},
                {text: "Counter 1 Shalter (Only M0)", value: 1},
                {text: "Counter 2 Shalters (M0 and M1)", value: 2},
                {text: "Incremental Encoder", value: 3},
                {text: "Absolute Encoder", value: 4},
                {text: "Gray Code", value: 5}
            ],
            preopeningDoors: [
                {text: "No", value: 0},
                {text: "Yes", value: 1}
            ],
            levelings: [
                {text: "No", value: 0},
                {text: "Open Door/Mot+", value: 1},
                {text: "Closed Door/Mot+", value: 2},
                {text: "Open Door/Mot-", value: 3},
                {text: "Closed Door/Mot-", value: 4},
            ],
            error: null,
            interval: null,
            edit: false
        };
    },
    methods: {
        setFormFromResponse(data) {
            console.log(data.input_output.substring(120,122));
            console.log(("00000000" + (parseInt(data.input_output.substring(120,122), 16)).toString(2)).substr(-8));
            if (!this.edit) {
                this.form.noOfStops = parseInt(data.main_params.substring(8,10), 16);
                this.form.commandSystem = parseInt(data.main_params.substring(10,12)),
                this.form.liftType = parseInt(data.main_params.substring(12,14)),
                this.form.doorType = parseInt(data.main_params.substring(14,16)),
                this.form.floorSelectorSystem = parseInt(data.main_params.substring(16,18)),
                this.form.preopeningDoor = parseInt(data.main_params.substring(18,20)),
                this.form.leveling = parseInt(data.main_params.substring(20,22)),
                this.form.noOfAutomaticDoorsInCabin = parseInt(data.main_params.substring(22,24)),
                this.form.controllerShaftCommunication = parseInt(data.main_params.substring(24,26)),
                this.form.noOfStoppers = parseInt(data.main_params.substring(26,28)),
                this.form.highSpeed = parseInt(data.main_params.substring(28,30)),
                this.form.group = parseInt(data.main_params.substring(30,32)),
                this.form.groupNo = parseInt(data.main_params.substring(32,34)),
                this.form.missingFloorBelow = parseInt(data.main_params.substring(34,36)),
                this.form.missingFloorAbove = parseInt(data.main_params.substring(36,38)),
                this.form.entranceFloor = parseInt(data.main_params.substring(38,40)),
                this.form.ucmController = parseInt(data.main_params.substring(46,48)),
                this.form.targetDistance = parseInt(data.main_params.substring(48,50)),
                this.form.homelift = parseInt(data.main_params.substring(50,52))
            }
        },
        fetchData() {
            this.error = this.users = null;
            this.loading = true;
            axios.get('/api/lift-status').then(response => {
                this.setFormFromResponse(response.data);
            });
        },
        onSubmit (evt) {
            evt.preventDefault();
            var value = this.form.noOfStops + "," +
                this.form.commandSystem + "," +
                this.form.liftType + "," +
                this.form.doorType + "," +
                this.form.floorSelectorSystem + "," +
                this.form.preopeningDoor + "," +
                this.form.leveling + "," +
                this.form.noOfAutomaticDoorsInCabin + "," +
                this.form.controllerShaftCommunication + "," +
                this.form.noOfStoppers + "," +
                this.form.highSpeed + "," +
                this.form.group + "," +
                this.form.groupNo + "," +
                this.form.missingFloorBelow + "," +
                this.form.missingFloorAbove + "," +
                this.form.entranceFloor + "," +
                this.form.ucmController + "," +
                this.form.targetDistance + "," +
                this.form.homelift;

            var params = {
                'value': value,
                'parameterType' : 'main_params'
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