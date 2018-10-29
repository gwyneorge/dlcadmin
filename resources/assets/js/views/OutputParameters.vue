<template>
    <b-form @submit="onSubmit">
        <h3>Output parameters</h3>
        <div class="fixedElement">
            <b-button v-on:click="edit=true" v-show="!edit" variant="primary">Edit</b-button>
            <b-button v-on:click="edit=false" v-show="edit" variant="danger">Cancel</b-button>
            <b-button v-show="edit" type="submit" variant="success">Submit</b-button>
        </div>
        
        
        <b-form-group id="S1"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="S1"
            label-for="S1">
            <b-form-select id="S1"
                :options="inputs"
                required
                v-model="form.S1"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="S2"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="S2"
            label-for="S2">
            <b-form-select id="S2"
                :options="inputs"
                required
                v-model="form.S2"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="S3"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="S3"
            label-for="S3">
            <b-form-select id="S3"
                :options="inputs"
                required
                v-model="form.S3"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="S4"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="S4"
            label-for="S4">
            <b-form-select id="S4"
                :options="inputs"
                required
                v-model="form.S4"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="O1"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="O1"
            label-for="O1">
            <b-form-select id="O1"
                :options="inputs"
                required
                v-model="form.O1"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="O2"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="O2"
            label-for="O2">
            <b-form-select id="O2"
                :options="inputs"
                required
                v-model="form.O2"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="O3"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="O3"
            label-for="O3">
            <b-form-select id="O3"
                :options="inputs"
                required
                v-model="form.O3"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="O4"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="O4"
            label-for="O4">
            <b-form-select id="O4"
                :options="inputs"
                required
                v-model="form.O4"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="O5"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="O5"
            label-for="O5">
            <b-form-select id="O5"
                :options="inputs"
                required
                v-model="form.O5"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="O6"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="O6"
            label-for="O6">
            <b-form-select id="O6"
                :options="inputs"
                required
                v-model="form.O6"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="O7"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="O7"
            label-for="O7">
            <b-form-select id="O7"
                :options="inputs"
                required
                v-model="form.O7"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="O8"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="O8"
            label-for="O8">
            <b-form-select id="O8"
                :options="inputs"
                required
                v-model="form.O8"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="O9"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="O9"
            label-for="O9">
            <b-form-select id="O9"
                :options="inputs"
                required
                v-model="form.O9"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="OA"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="OA"
            label-for="OA">
            <b-form-select id="OA"
                :options="inputs"
                required
                v-model="form.OA"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="OB"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="OB"
            label-for="OB">
            <b-form-select id="OB"
                :options="inputs"
                required
                v-model="form.OB"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="OC"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="OC"
            label-for="OC">
            <b-form-select id="OC"
                :options="inputs"
                required
                v-model="form.OC"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="R1"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="R1"
            label-for="R1">
            <b-form-select id="R1"
                :options="inputs"
                required
                v-model="form.R1"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="R2"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="R2"
            label-for="R2">
            <b-form-select id="R2"
                :options="inputs"
                required
                v-model="form.R2"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="R3"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="R3"
            label-for="R3">
            <b-form-select id="R3"
                :options="inputs"
                required
                v-model="form.R3"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="R4"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="R4"
            label-for="R4">
            <b-form-select id="R4"
                :options="inputs"
                required
                v-model="form.R4"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="R5"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="R5"
            label-for="R5">
            <b-form-select id="R5"
                :options="inputs"
                required
                v-model="form.R5"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="R6"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="R6"
            label-for="R6">
            <b-form-select id="R6"
                :options="inputs"
                required
                v-model="form.R6"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="R7"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="R7"
            label-for="R7">
            <b-form-select id="R7"
                :options="inputs"
                required
                v-model="form.R7"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="E1"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="E1"
            label-for="E1">
            <b-form-select id="E1"
                :options="inputs"
                required
                v-model="form.E1"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="E2"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="E2"
            label-for="E2">
            <b-form-select id="E2"
                :options="inputs"
                required
                v-model="form.E2"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="E3"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="E3"
            label-for="E3">
            <b-form-select id="E3"
                :options="inputs"
                required
                v-model="form.E3"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="E4"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="E4"
            label-for="E4">
            <b-form-select id="E4"
                :options="inputs"
                required
                v-model="form.E4"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="E5"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="E5"
            label-for="E5">
            <b-form-select id="E5"
                :options="inputs"
                required
                v-model="form.E5"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="E6"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="E6"
            label-for="E6">
            <b-form-select id="E6"
                :options="inputs"
                required
                v-model="form.E6"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="E7"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="E7"
            label-for="E7">
            <b-form-select id="E7"
                :options="inputs"
                required
                v-model="form.E7"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="E8"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="E8"
            label-for="E8">
            <b-form-select id="E8"
                :options="inputs"
                required
                v-model="form.E8"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="ES1"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="ES1"
            label-for="ES1">
            <b-form-select id="ES1"
                :options="inputs"
                required
                v-model="form.ES1"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="KK"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="KK"
            label-for="KK">
            <b-form-select id="KK"
                :options="inputs"
                required
                v-model="form.KK"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>
        
        <b-form-group id="KA"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="KA"
            label-for="KA">
            <b-form-select id="KA"
                :options="inputs"
                required
                v-model="form.KA"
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
                S1: null,
                S2: null,
                S3: null,
                S4: null,
                O1: null,
                O2: null,
                O3: null,
                O4: null,
                O5: null,
                O6: null,
                O7: null,
                O8: null,
                O9: null,
                OA: null,
                OB: null,
                OC: null,
                R1: null,
                R2: null,
                R3: null,
                R4: null,
                R5: null,
                R6: null,
                R7: null,
                E1: null,
                E2: null,
                E3: null,
                E4: null,
                E5: null,
                E6: null,
                E7: null,
                E8: null,
                ES1: null,
                KK: null,
                KA: null,
            },
            inputs: [
                { text: "Not set", value: 0},
                { text: "STOP CLOSED", value: 1},
                { text: "STOP OPEN", value: 2},
                { text: "INSPECTION", value: 3},
                { text: "NORMAL OPERATION", value: 4},
                { text: "FAULT OCCURANCE", value: 5},
                { text: "NO FAULT", value: 6},
                { text: "SLOW MOTION", value: 7},
                { text: "NO SLOW MOTION", value: 8},
                { text: "NO MOTION", value: 9},
                { text: "MOTION", value: 10},
                { text: "FAST MOTION", value: 11},
                { text: "FAST/HIGH MOTION", value: 12},
                { text: "DOOR LOCK CLOSED", value: 13},
                { text: "DOOR LOCK OPEN", value: 14},
                { text: "AT FLOOR LEVEL", value: 15},
                { text: "AT FLOOR LEVEL NO MOTION", value: 16},
                { text: "DIRECTION UP", value: 17},
                { text: "DIRECTION DOWN", value: 18},
                { text: "BUSY ON", value: 19},
                { text: "START OR MOTION", value: 20},
                { text: "VVVF BRAKE", value: 21},
                { text: "LEVELING UP", value: 22},
                { text: "LEVELING MOTION", value: 23},
                { text: "PARK TIME", value: 24},
                { text: "MOTION+BRAKE", value: 25},
                { text: "RETIRING CAM", value: 26},
                { text: "MOTION+BRAKE(INS)", value: 27},
                { text: "HIGH SPEED", value: 28},
                { text: "PAWL DEVICE", value: 29},
                { text: "START AND LOCK", value: 30},
                { text: "NO CALLS", value: 31},
                { text: "ZERO SPEED", value: 32},
                { text: "JOG SPEED", value: 33},
                { text: "M0 SIMULATOR", value: 34},
                { text: "MK SIMULATOR", value: 35},
                { text: "817 SIMULATOR", value: 36},
                { text: "HYDRAULIC UP", value: 37},
                { text: "HYDRAULIC DOWN", value: 38},
                { text: "DEVICE RESET", value: 39},
                { text: "M0", value: 40},
                { text: "M1", value: 41},
                { text: "M2", value: 42},
                { text: "M3", value: 43},
                { text: "M4", value: 44},
                { text: "CLOSE 2.DOOR", value: 45},
                { text: "OPEN 2.DOOR", value: 46},
                { text: "GONG", value: 47},
                { text: "LEVELING", value: 48},
                { text: "PREOPEN+LEVELING", value: 49},
                { text: "DOOR BRIDGING", value: 50},
                { text: "DOOR LOCK+BRAKE", value: 51},
                { text: "FAST DELAY", value: 52},
                { text: "DOWN SERVICE ARROW", value: 53},
                { text: "UP SERVICE ARROW", value: 54},
                { text: "MAX. START COUNTER", value: 55},
                { text: "ML OUTPUT", value: 56},
                { text: "HYDRAULIC MOTION", value: 57},
                { text: "ALARM FILTER", value: 58},
                { text: "PREOPEN+LEV. 2 DOOR", value: 59},
                { text: "FIRE DOOR ALARM", value: 60},
                { text: "NO FLR LEV.140", value: 61},
                { text: "PRIORITY CALL", value: 62},
                { text: "OUT OF SERVICE", value: 63},
                { text: "OVERLOAD", value: 64},
                { text: "OVERLOAD SIGNAL", value: 65},
                { text: "SLOW OR STOP", value: 66},
                { text: "POW. LINE OK", value: 67},
                { text: "POW. LINE FAILURE", value: 68},
                { text: "ERS is PASSIVE", value: 69},
                { text: "ERS is WORKING", value: 70},
                { text: "UPS ERS", value: 71},
                { text: "ERS FKK", value: 72},
                { text: "FIRE", value: 73},
                { text: "DOOR SIDE A", value: 74},
                { text: "DOOR SIDE B", value: 75},
                { text: "COUNTER M0", value: 76},
                { text: "NEXT DIRECTION DOWN", value: 77},
                { text: "NEXT DIRECTION UP", value: 78},
                { text: "NOT BUSY", value: 79},
                { text: "FAN", value: 80},
                { text: "SHORT FLOOR BOTTOM", value: 81},
                { text: "SHORT FLOOR TOP", value: 82},
                { text: "SPEED GOVERNER COIL", value: 83},
                { text: "HALL CALL SIGNAL", value: 84},
                { text: "DOWN IN FIRE", value: 85},
                { text: "UP IN FIRE", value: 86},
                { text: "HIGH TEMPERATURE", value: 87},
                { text: "DOOR INHIBITED", value: 88},
                { text: "BLOCKED", value: 89},
                { text: "ULTRA SPEED", value: 90},
                { text: "B0 BINARY CODE", value: 91},
                { text: "B1 BINARY CODE", value: 92},
                { text: "B2 BINARY CODE", value: 93},
                { text: "B3 BINARY CODE", value: 94},
                { text: "B4 BINARY CODE", value: 95},
                { text: "LOADING BUTTON", value: 96},
                { text: "SWITCH OFF UPS", value: 97},
                { text: "CAR STAYING AT 0 FLOOR", value: 100},
                { text: "CAR STAYING AT 1 FLOOR", value: 101},
                { text: "CAR STAYING AT 2 FLOOR", value: 102},
                { text: "CAR STAYING AT 3 FLOOR", value: 103},
                { text: "CAR STAYING AT 4 FLOOR", value: 104},
                { text: "CAR STAYING AT 5 FLOOR", value: 105},
                { text: "CAR STAYING AT 6 FLOOR", value: 106},
                { text: "CAR STAYING AT 7 FLOOR", value: 107},
                { text: "CAR STAYING AT 8 FLOOR", value: 108},
                { text: "CAR STAYING AT 9 FLOOR", value: 109},
                { text: "CAR STAYING AT 10 FLOOR", value: 110},
                { text: "CAR STAYING AT 11 FLOOR", value: 111},
                { text: "CAR STAYING AT 12 FLOOR", value: 112},
                { text: "CAR STAYING AT 13 FLOOR", value: 113},
                { text: "CAR STAYING AT 14 FLOOR", value: 114},
                { text: "CAR STAYING AT 15 FLOOR", value: 115},
                { text: "CAR STAYING AT 16 FLOOR", value: 116},
                { text: "CAR STAYING AT 17 FLOOR", value: 117},
                { text: "CAR STAYING AT 18 FLOOR", value: 118},
                { text: "CAR STAYING AT 19 FLOOR", value: 119},
                { text: "CAR STAYING AT 20 FLOOR", value: 120},
                { text: "CAR STAYING AT 21 FLOOR", value: 121},
                { text: "CAR STAYING AT 22 FLOOR", value: 122},
                { text: "CAR STAYING AT 23 FLOOR", value: 123},
                { text: "CAR STAYING AT 24 FLOOR", value: 124},
                { text: "CAR STAYING AT 25 FLOOR", value: 125},
                { text: "CAR STAYING AT 26 FLOOR", value: 126},
                { text: "CAR STAYING AT 27 FLOOR", value: 127},
                { text: "CAR STAYING AT 28 FLOOR", value: 128},
                { text: "CAR STAYING AT 29 FLOOR", value: 129},
                { text: "CAR STAYING AT 30 FLOOR", value: 130},
                { text: "CAR STAYING AT 31 FLOOR", value: 131},
                { text: "CAR STAYING AT 32 FLOOR", value: 132},
                { text: "CAR STAYING AT 33 FLOOR", value: 133},
                { text: "CAR STAYING AT 34 FLOOR", value: 134},
                { text: "CAR STAYING AT 35 FLOOR", value: 135},
                { text: "CAR STAYING AT 36 FLOOR", value: 136},
                { text: "CAR STAYING AT 37 FLOOR", value: 137},
                { text: "CAR STAYING AT 38 FLOOR", value: 138},
                { text: "CAR STAYING AT 39 FLOOR", value: 139},
                { text: "CAR STAYING AT 40 FLOOR", value: 140},
                { text: "CAR STAYING AT 41 FLOOR", value: 141},
                { text: "CAR STAYING AT 42 FLOOR", value: 142},
                { text: "CAR STAYING AT 43 FLOOR", value: 143},
                { text: "CAR STAYING AT 44 FLOOR", value: 144},
                { text: "CAR STAYING AT 45 FLOOR", value: 145},
                { text: "CAR STAYING AT 46 FLOOR", value: 146},
                { text: "CAR STAYING AT 47 FLOOR", value: 147},
                { text: "CAR STAYING AT 48 FLOOR", value: 148},
                { text: "CAR STAYING AT 49 FLOOR", value: 149},
                { text: "CAR STAYING AT 50 FLOOR", value: 150},
                { text: "CAR STAYING AT 51 FLOOR", value: 151},
                { text: "CAR STAYING AT 52 FLOOR", value: 152},
                { text: "CAR STAYING AT 53 FLOOR", value: 153},
                { text: "CAR STAYING AT 54 FLOOR", value: 154},
                { text: "CAR STAYING AT 55 FLOOR", value: 155},
                { text: "CAR STAYING AT 56 FLOOR", value: 156},
                { text: "CAR STAYING AT 57 FLOOR", value: 157},
                { text: "CAR STAYING AT 58 FLOOR", value: 158},
                { text: "CAR STAYING AT 59 FLOOR", value: 159},
                { text: "CAR STAYING AT 60 FLOOR", value: 160},
                { text: "CAR STAYING AT 61 FLOOR", value: 161},
                { text: "CAR STAYING AT 62 FLOOR", value: 162},
                { text: "CAR STAYING AT 63 FLOOR", value: 163},
                { text: "CAR IS AT 0 FLOOR", value: 200},
                { text: "CAR IS AT 1 FLOOR", value: 201},
                { text: "CAR IS AT 2 FLOOR", value: 202},
                { text: "CAR IS AT 3 FLOOR", value: 203},
                { text: "CAR IS AT 4 FLOOR", value: 204},
                { text: "CAR IS AT 5 FLOOR", value: 205},
                { text: "CAR IS AT 6 FLOOR", value: 206},
                { text: "CAR IS AT 7 FLOOR", value: 207},
                { text: "CAR IS AT 8 FLOOR", value: 208},
                { text: "CAR IS AT 9 FLOOR", value: 209},
                { text: "CAR IS AT 10 FLOOR", value: 210},
                { text: "CAR IS AT 11 FLOOR", value: 211},
                { text: "CAR IS AT 12 FLOOR", value: 212},
                { text: "CAR IS AT 13 FLOOR", value: 213},
                { text: "CAR IS AT 14 FLOOR", value: 214},
                { text: "CAR IS AT 15 FLOOR", value: 215},
                { text: "CAR IS AT 16 FLOOR", value: 216},
                { text: "CAR IS AT 17 FLOOR", value: 217},
                { text: "CAR IS AT 18 FLOOR", value: 218},
                { text: "CAR IS AT 19 FLOOR", value: 219},
                { text: "CAR IS AT 20 FLOOR", value: 220},
                { text: "CAR IS AT 21 FLOOR", value: 221},
                { text: "CAR IS AT 22 FLOOR", value: 222},
                { text: "CAR IS AT 23 FLOOR", value: 223},
                { text: "CAR IS AT 24 FLOOR", value: 224},
                { text: "CAR IS AT 25 FLOOR", value: 225},
                { text: "CAR IS AT 26 FLOOR", value: 226},
                { text: "CAR IS AT 27 FLOOR", value: 227},
                { text: "CAR IS AT 28 FLOOR", value: 228},
                { text: "CAR IS AT 29 FLOOR", value: 229},
                { text: "CAR IS AT 30 FLOOR", value: 230},
                { text: "CAR IS AT 31 FLOOR", value: 231},
                { text: "CAR IS AT 32 FLOOR", value: 232},
                { text: "CAR IS AT 33 FLOOR", value: 233},
                { text: "CAR IS AT 34 FLOOR", value: 234},
                { text: "CAR IS AT 35 FLOOR", value: 235},
                { text: "CAR IS AT 36 FLOOR", value: 236},
                { text: "CAR IS AT 37 FLOOR", value: 237},
                { text: "CAR IS AT 38 FLOOR", value: 238},
                { text: "CAR IS AT 39 FLOOR", value: 239},
                { text: "CAR IS AT 40 FLOOR", value: 240},
                { text: "CAR IS AT 41 FLOOR", value: 241},
                { text: "CAR IS AT 42 FLOOR", value: 242},
                { text: "CAR IS AT 43 FLOOR", value: 243},
                { text: "CAR IS AT 44 FLOOR", value: 244},
                { text: "CAR IS AT 45 FLOOR", value: 245},
                { text: "CAR IS AT 46 FLOOR", value: 246},
                { text: "CAR IS AT 47 FLOOR", value: 247},
                { text: "CAR IS AT 48 FLOOR", value: 248},
                { text: "CAR IS AT 49 FLOOR", value: 249},
            ],
            error: null,
            interval: null,
            edit: false
        };
    },
    methods: {
        setFormFromResponse(data) {
            if (!this.edit) {
                this.form.S1 = parseInt(data.output_params.substring(10,12), 16);
                this.form.S2 = parseInt(data.output_params.substring(12,14), 16);
                this.form.S3 = parseInt(data.output_params.substring(14,16), 16);
                this.form.S4 = parseInt(data.output_params.substring(16,18), 16);
                this.form.O1 = parseInt(data.output_params.substring(18,20), 16);
                this.form.O2 = parseInt(data.output_params.substring(20,22), 16);
                this.form.O3 = parseInt(data.output_params.substring(22,24), 16);
                this.form.O4 = parseInt(data.output_params.substring(24,26), 16);
                this.form.O5 = parseInt(data.output_params.substring(26,28), 16);
                this.form.O6 = parseInt(data.output_params.substring(28,30), 16);
                this.form.O7 = parseInt(data.output_params.substring(30,32), 16);
                this.form.O8 = parseInt(data.output_params.substring(32,34), 16);
                this.form.O9 = parseInt(data.output_params.substring(34,36), 16);
                this.form.OA = parseInt(data.output_params.substring(36,38), 16);
                this.form.OB = parseInt(data.output_params.substring(38,40), 16);
                this.form.OC = parseInt(data.output_params.substring(40,42), 16);
                this.form.R1 = parseInt(data.output_params.substring(42,44), 16);
                this.form.R2 = parseInt(data.output_params.substring(44,46), 16);
                this.form.R3 = parseInt(data.output_params.substring(46,48), 16);
                this.form.R4 = parseInt(data.output_params.substring(48,50), 16);
                this.form.R5 = parseInt(data.output_params.substring(50,52), 16);
                this.form.R6 = parseInt(data.output_params.substring(52,54), 16);
                this.form.R7 = parseInt(data.output_params.substring(54,56), 16);
                this.form.E1 = parseInt(data.output_params.substring(56,58), 16);
                this.form.E2 = parseInt(data.output_params.substring(58,60), 16);
                this.form.E3 = parseInt(data.output_params.substring(60,62), 16);
                this.form.E4 = parseInt(data.output_params.substring(62,64), 16);
                this.form.E5 = parseInt(data.output_params.substring(64,66), 16);
                this.form.E6 = parseInt(data.output_params.substring(66,68), 16);
                this.form.E7 = parseInt(data.output_params.substring(68,70), 16);
                this.form.E8 = parseInt(data.output_params.substring(70,72), 16);
                this.form.ES1 = parseInt(data.output_params.substring(72,74), 16);
                this.form.KK = parseInt(data.output_params.substring(74,76), 16);
                this.form.KA = parseInt(data.output_params.substring(76,78), 16);
            }
        },
        fetchData() {
            axios.get('/api/lift-status').then(response => {
                this.setFormFromResponse(response.data);
            });
        },
        onSubmit (evt) {
            evt.preventDefault();
            var value = this.form.S1 + "," +
                this.form.S2 + "," +
                this.form.S3 + "," +
                this.form.S4 + "," +
                this.form.O1 + "," +
                this.form.O2 + "," +
                this.form.O3 + "," +
                this.form.O4 + "," +
                this.form.O5 + "," +
                this.form.O6 + "," +
                this.form.O7 + "," +
                this.form.O8 + "," +
                this.form.O9 + "," +
                this.form.OA + "," +
                this.form.OB + "," +
                this.form.OC + "," +
                this.form.R1 + "," +
                this.form.R2 + "," +
                this.form.R3 + "," +
                this.form.R4 + "," +
                this.form.R5 + "," +
                this.form.R6 + "," +
                this.form.R7 + "," +
                this.form.E1 + "," +
                this.form.E2 + "," +
                this.form.E3 + "," +
                this.form.E4 + "," +
                this.form.E5 + "," +
                this.form.E6 + "," +
                this.form.E7 + "," +
                this.form.E8 + "," +
                this.form.ES1 + "," +
                this.form.KK + "," +
                this.form.KA;

            var params = {
                'value': value,
                'parameterType' : 'output_params'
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