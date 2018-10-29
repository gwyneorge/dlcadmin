<template>
    <b-form @submit="onSubmit">
        <h3>Auxilary parameters (B)</h3>
        <div class="fixedElement">
            <b-button v-on:click="edit=true" v-show="!edit" variant="primary">Edit</b-button>
            <b-button v-on:click="edit=false" v-show="edit" variant="danger">Cancel</b-button>
            <b-button v-show="edit" type="submit" variant="success">Submit</b-button>
        </div>
    	
        <b-form-group id="afterLockFailure"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B01 - After lock failure"
            label-for="afterLockFailure">
            <b-form-select id="afterLockFailure"
                :options="afterLockFailures"
                required
                v-model="form.afterLockFailure"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="errorReport"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B02 - Error report"
            label-for="errorReport">
            <b-form-select id="errorReport"
                :options="errorReports"
                required
                v-model="form.errorReport"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="parkDefinition"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B03 - Park definition"
            label-for="parkDefinition">
            <b-form-select id="parkDefinition"
                :options="parkDefinitions"
                required
                v-model="form.parkDefinition"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="parkFloor"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B04 - Park floor"
            label-for="parkFloor">
            <b-form-input id="parkFloor"
                type="number"
                v-model="form.parkFloor"
                min=0
                max=63
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>

        <b-form-group id="fireFloor1"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B05 - Fire floor 1"
            label-for="fireFloor1">
            <b-form-input id="fireFloor1"
                type="number"
                v-model="form.fireFloor1"
                min=0
                max=63
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>

        <b-form-group id="maximumCabinCalls"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B06 - Maximum cabin calls"
            label-for="maximumCabinCalls">
            <b-form-input id="maximumCabinCalls"
                type="number"
                v-model="form.maximumCabinCalls"
                min=1
                max=64
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>

        <b-form-group id="breakpointCode"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B07 - Breakpoint code"
            label-for="breakpointCode">
            <b-form-select id="breakpointCode"
                :options="breakpointCodes"
                required
                v-model="form.breakpointCode"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="continueOnError"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B08 - Continue on error"
            label-for="continueOnError">
            <b-form-select id="continueOnError"
                :options="continueOnErrors"
                required
                v-model="form.continueOnError"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="waitDoorOpen"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B09 - Wait door open"
            label-for="waitDoorOpen">
            <b-form-select id="waitDoorOpen"
                :options="waitDoorOpens"
                required
                v-model="form.waitDoorOpen"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="remoteReporting"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B10 - Remote reporting"
            label-for="remoteReporting">
            <b-form-select id="remoteReporting"
                :options="remoteReportings"
                required
                v-model="form.remoteReporting"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="language"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B11 - Language"
            label-for="language">
            <b-form-select id="language"
                :options="languages"
                required
                v-model="form.language"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="maximumErrorRepeat"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B12 - Maximum error repeat"
            label-for="maximumErrorRepeat">
            <b-form-input id="maximumErrorRepeat"
                type="number"
                v-model="form.maximumErrorRepeat"
                min=4
                max=100
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>

        <b-form-group id="serialPort1"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B13 - Serial port 1"
            label-for="serialPort1">
            <b-form-select id="serialPort1"
                :options="serialPorts"
                required
                v-model="form.serialPort1"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="serialPort2"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B14 - Serial port 2"
            label-for="serialPort2">
            <b-form-select id="serialPort2"
                :options="serialPorts"
                required
                v-model="form.serialPort2"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="serialPort3"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B15 - Serial port 3"
            label-for="serialPort3">
            <b-form-select id="serialPort3"
                :options="serialPorts"
                required
                v-model="form.serialPort3"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="serialPort4"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B16 - Serial port 4"
            label-for="serialPort4">
            <b-form-select id="serialPort4"
                :options="serialPorts"
                required
                v-model="form.serialPort4"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="hallCallsInhibit"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B17 - Hall calls inhibit"
            label-for="hallCallsInhibit">
            <b-form-select id="hallCallsInhibit"
                :options="hallCallsInhibits"
                required
                v-model="form.hallCallsInhibit"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="twoDoorsSelection"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B18 - Two doors selection"
            label-for="twoDoorsSelection">
            <b-form-select id="twoDoorsSelection"
                :options="twoDoorsSelections"
                required
                v-model="form.twoDoorsSelection"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="afterStopFailure"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B19 - After stop failure"
            label-for="afterStopFailure">
            <b-form-select id="afterStopFailure"
                :options="afterStopFailures"
                required
                v-model="form.afterStopFailure"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="inspectionSpeed"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B20 - Inspection speed"
            label-for="inspectionSpeed">
            <b-form-select id="inspectionSpeed"
                :options="inspectionSpeeds"
                required
                v-model="form.inspectionSpeed"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="thermometer"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B21 - Thermometer"
            label-for="thermometer">
            <b-form-select id="thermometer"
                :options="thermometers"
                required
                v-model="form.thermometer"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="inspectionSwitch"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B22 - Inspection switch"
            label-for="inspectionSwitch">
            <b-form-select id="inspectionSwitch"
                :options="inspectionSwitches"
                required
                v-model="form.inspectionSwitch"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="ptcControl"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B23 - PTC control"
            label-for="ptcControl">
            <b-form-select id="ptcControl"
                :options="ptcControls"
                required
                v-model="form.ptcControl"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="phaseControl"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B24 - Phase control"
            label-for="phaseControl">
            <b-form-select id="phaseControl"
                :options="phaseControls"
                required
                v-model="form.phaseControl"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="hydraulicStopStyle"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B25 - Hydraulic stop style"
            label-for="hydraulicStopStyle">
            <b-form-select id="hydraulicStopStyle"
                :options="hydraulicStopStyles"
                required
                v-model="form.hydraulicStopStyle"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="ersMotorInverter"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B26 - ERS motor inverter"
            label-for="ersMotorInverter">
            <b-form-select id="ersMotorInverter"
                :options="ersMotorInverters"
                required
                v-model="form.ersMotorInverter"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="backlight"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B27 - Backlight"
            label-for="backlight">
            <b-form-select id="backlight"
                :options="backlights"
                required
                v-model="form.backlight"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="halfLoadCurrent"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B29 - Half load current (ERS)"
            label-for="halfLoadCurrent">
            <b-form-input id="halfLoadCurrent"
                type="number"
                v-model="form.halfLoadCurrent"
                min=1
                max=60
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>

        <b-form-group id="maximumCurrent"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B30 - Maximum load current (ERS)"
            label-for="maximumCurrent">
            <b-form-input id="maximumCurrent"
                type="number"
                v-model="form.maximumCurrent"
                min=2
                max=100
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>

        <b-form-group id="idControl"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B31 - ID control"
            label-for="idControl">
            <b-form-select id="idControl"
                :options="idControls"
                required
                v-model="form.idControl"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="gongSelection"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B32 - Gong selection"
            label-for="gongSelection">
            <b-form-select id="gongSelection"
                :options="gongSelections"
                required
                v-model="form.gongSelection"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="doorAtStop"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B33 - Door at stop"
            label-for="doorAtStop">
            <b-form-select id="doorAtStop"
                :options="doorAtStops"
                required
                v-model="form.doorAtStop"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="mkSwitch"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B34 - MK switch"
            label-for="mkSwitch">
            <b-form-select id="mkSwitch"
                :options="mkSwitches"
                required
                v-model="form.mkSwitch"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="mkDelay"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B35 - MK delay"
            label-for="mkDelay">
            <b-form-input id="mkDelay"
                type="number"
                v-model="form.mkDelay"
                min=0
                max=50
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>

        <b-form-group id="blockingControl"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B36 - Blocking control"
            label-for="blockingControl">
            <b-form-select id="blockingControl"
                :options="blockingControls"
                required
                v-model="form.blockingControl"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="encoderRatio"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B37 - Encoder ratio"
            label-for="encoderRatio">
            <b-form-input id="encoderRatio"
                type="number"
                v-model="form.encoderRatio"
                min=0
                max=100
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>

        <b-form-group id="carDisplayOutput"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B38 - Car display output"
            label-for="carDisplayOutput">
            <b-form-select id="carDisplayOutput"
                :options="carDisplayOutputs"
                required
                v-model="form.carDisplayOutput"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="hallDisplayOutput"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B39 - Hall display output"
            label-for="hallDisplayOutput">
            <b-form-select id="hallDisplayOutput"
                :options="hallDisplayOutputs"
                required
                v-model="form.hallDisplayOutput"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="fireFloor2"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B40 - Fire floor 2"
            label-for="fireFloor2">
            <b-form-input id="fireFloor2"
                type="number"
                v-model="form.fireFloor2"
                min=0
                max=63
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>

        <b-form-group id="prioritySystem"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B41 - Priority system"
            label-for="prioritySystem">
            <b-form-select id="prioritySystem"
                :options="prioritySystems"
                required
                v-model="form.prioritySystem"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="machineRoomMinimumTemperature"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B42 - Machine room minimum temperature"
            label-for="machineRoomMinimumTemperature">
            <b-form-input id="machineRoomMinimumTemperature"
                type="number"
                v-model="form.machineRoomMinimumTemperature"
                min=0
                max=10
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>

        <b-form-group id="machineRoomMaximumTemperature"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B43 - Machine room maximum temperature"
            label-for="machineRoomMaximumTemperature">
            <b-form-input id="machineRoomMaximumTemperature"
                type="number"
                v-model="form.machineRoomMaximumTemperature"
                min=30
                max=60
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>

        <b-form-group id="dateAndTime"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B44 - Date and time"
            label-for="dateAndTime">
            <b-form-select id="dateAndTime"
                :options="dateAndTimes"
                required
                v-model="form.dateAndTime"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="ersMkDelay"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B45 - ERS MK delay"
            label-for="ersMkDelay">
            <b-form-input id="ersMkDelay"
                type="number"
                v-model="form.ersMkDelay"
                min=0
                max=120
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>

        <b-form-group id="firemanLift"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B46 - Fireman lift"
            label-for="firemanLift">
            <b-form-select id="firemanLift"
                :options="firemanLifts"
                required
                v-model="form.firemanLift"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="can0OutputSelection"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B47 - CAN0 output selection"
            label-for="can0OutputSelection">
            <b-form-select id="can0OutputSelection"
                :options="can0OutputSelections"
                required
                v-model="form.can0OutputSelection"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="can1OutputSelection"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B48 - CAN1 output selection"
            label-for="can1OutputSelection">
            <b-form-select id="can1OutputSelection"
                :options="can1OutputSelections"
                required
                v-model="form.can1OutputSelection"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="can2OutputSelection"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B49 - CAN2 output selection"
            label-for="can2OutputSelection">
            <b-form-select id="can2OutputSelection"
                :options="can2OutputSelections"
                required
                v-model="form.can2OutputSelection"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="motionInInspection"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B50 - Motion in inspection"
            label-for="motionInInspection">
            <b-form-select id="motionInInspection"
                :options="motionInInspections"
                required
                v-model="form.motionInInspection"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="buttonFaultControl"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B51 - Button fault control"
            label-for="buttonFaultControl">
            <b-form-select id="buttonFaultControl"
                :options="buttonFaultControls"
                required
                v-model="form.buttonFaultControl"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="vvvfLevelSpeed"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B52 - VVVF level speed"
            label-for="vvvfLevelSpeed">
            <b-form-select id="vvvfLevelSpeed"
                :options="vvvfLevelSpeeds"
                required
                v-model="form.vvvfLevelSpeed"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="directionArrow"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B53 - Direction arrows"
            label-for="directionArrow">
            <b-form-select id="directionArrow"
                :options="directionArrows"
                required
                v-model="form.directionArrow"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="hydraulicTopStopFault"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B54 - Hydraulic top stop fault"
            label-for="hydraulicTopStopFault">
            <b-form-select id="hydraulicTopStopFault"
                :options="hydraulicTopStopFaults"
                required
                v-model="form.hydraulicTopStopFault"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="vipFloor1"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B55 - VIP floor 1"
            label-for="vipFloor1">
            <b-form-input id="vipFloor1"
                type="number"
                v-model="form.vipFloor1"
                min=0
                max=63
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>

        <b-form-group id="vipFloor2"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B56 - VIP floor 2"
            label-for="vipFloor2">
            <b-form-input id="vipFloor2"
                type="number"
                v-model="form.vipFloor2"
                min=0
                max=63
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>

        <b-form-group id="vipFloor3"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B57 - VIP floor 3"
            label-for="vipFloor3">
            <b-form-input id="vipFloor3"
                type="number"
                v-model="form.vipFloor3"
                min=0
                max=63
                required
                :disabled="!edit">
            </b-form-input>
        </b-form-group>

        <b-form-group id="speedGovernorCoil"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B58 - Speed governor coil"
            label-for="speedGovernorCoil">
            <b-form-select id="speedGovernorCoil"
                :options="speedGovernorCoils"
                required
                v-model="form.speedGovernorCoil"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="ucmCheckType"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B59 - UCM check type"
            label-for="ucmCheckType">
            <b-form-select id="ucmCheckType"
                :options="ucmCheckTypes"
                required
                v-model="form.ucmCheckType"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="doorRelayOutput"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B60 - Door relay output (KA, KK relays on mainboard)"
            label-for="doorRelayOutput">
            <b-form-select id="doorRelayOutput"
                :options="doorRelayOutputs"
                required
                v-model="form.doorRelayOutput"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="ressetingShalter"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B61 - Resseting shalter"
            label-for="ressetingShalter">
            <b-form-select id="ressetingShalter"
                :options="ressetingShalters"
                required
                v-model="form.ressetingShalter"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="ersLastStep"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B62 - ERS last step"
            label-for="ersLastStep">
            <b-form-select id="ersLastStep"
                :options="ersLastSteps"
                required
                v-model="form.ersLastStep"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="lcd2ndCharSet"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B63 - LCD 2nd char set"
            label-for="lcd2ndCharSet">
            <b-form-select id="lcd2ndCharSet"
                :options="lcd2ndCharSets"
                required
                v-model="form.lcd2ndCharSet"
                :disabled="!edit">
            </b-form-select>
        </b-form-group>

        <b-form-group id="ucmErrorBlock"
            horizontal
            :label-cols="4"
            breakpoint="md"
            label="B64 - UCM error block"
            label-for="ucmErrorBlock">
            <b-form-select id="ucmErrorBlock"
                :options="ucmErrorBlocks"
                required
                v-model="form.ucmErrorBlock"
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
            	afterLockFailure: null,
            	errorReport:null,
            	parkDefinition: null,
            	parkFloor: null,
            	fireFloor1: null,
            	maximumCabinCalls: null,
            	breakpointCode: null,
            	continueOnError: null,
            	waitDoorOpen: null,
            	remoteReporting: null,
            	language: null,
            	maximumErrorRepeat: null,
                serialPort1: null,
                serialPort2: null,
                serialPort3: null,
                serialPort4: null,
                hallCallsInhibit: null,
                twoDoorsSelection: null,
                afterStopFailure: null,
                inspectionSpeed: null,
                thermometer: null,
                inspectionSwitch: null,
                ptcControl: null,
                phaseControl: null,
                hydraulicStopStyle: null,
                ersMotorInverter: null,
                backlight: null,
                halfLoadCurrent: null,
                maximumCurrent: null,
                idControl: null,
                gongSelection: null,
                doorAtStop: null,
                mkSwitch: null,
                mkDelay: null,
                blockingControl: null,
                encoderRatio: null,
                carDisplayOutput: null,
                hallDisplayOutput: null,
                fireFloor2: null,
                prioritySystem: null,
                machineRoomMinimumTemperature: null,
                machineRoomMaximumTemperature: null,
                dateAndTime: null,
                ersMkDelay: null,
                firemanLift: null,
                can0OutputSelection: null,
                can1OutputSelection: null,
                can2OutputSelection: null,
                motionInInspection: null,
                buttonFaultControl: null,
                vvvfLevelSpeed: null,
                directionArrow: null,
                hydraulicTopStopFault: null,
                vipFloor1: null,
                vipFloor2: null,
                vipFloor3: null,
                speedGovernorCoil: null,
                ucmCheckType: null,
                doorRelayOutput: null,
                ressetingShalter: null,
                ersLastStep: null,
                lcd2ndCharSet: null,
                ucmErrorBlock: null
            },
            ucmErrorBlocks:[
                { text: "Blocking Allowed", value: 0 },
                { text: "Blocking Inhibited", value: 1 },
            ],
            lcd2ndCharSets:[
                { text: "JAPANESE (Standard)", value: 0 },
                { text: "RUSSIAN (Cyrillic))", value: 1 },
            ],
            ersLastSteps:[
                { text: "DOOR OPENING", value: 0 },
                { text: "DOOR CLOSING", value: 1 },
            ],
            ressetingShalters:[
                { text: "Not Used", value: 0 },
                { text: "Terminal Input", value: 1 },
            ],
            doorRelayOutputs:[
                { text: "Door Relays (drives 1 Door)", value: 0 },
                { text: "Programmable", value: 1 },
            ],
            ucmCheckTypes:[
                { text: "Starting Count", value: 1 },
                { text: "Daily Control", value: 2 },
            ],
            speedGovernorCoils: [
                { text: "On In Motion", value: 1 },
                { text: "Always On", value: 2 },
                { text: "Always On + Sleep", value: 3 }
            ],
            hydraulicTopStopFaults:[
                { text: "Activated", value: 0 },
                { text: "Not Activated", value: 1 },
            ],
            directionArrows:[
                { text: "Direction", value: 0 },
                { text: "Next Direction", value: 1 },
            ],
            vvvfLevelSpeeds:[
                { text: "Slow Speed", value: 0 },
                { text: "Special", value: 1 },
            ],
            buttonFaultControls:[
                { text: "Not Activated", value: 0 },
                { text: "Activated", value: 1 },
            ],
            motionInInspections:[
                { text: "High Speed Limit", value: 0 },
                { text: "Floor Level", value: 1 },
            ],
            can0OutputSelections: [
                { text: "Shaft Communication", value: 0 },
                { text: "Input Board CIN", value: 1 },
                { text: "Output Board EOR", value: 2 }
            ],
            can1OutputSelections: [
                { text: "Group Communication", value: 0 },
                { text: "Input Board CIN", value: 1 },
                { text: "Output Board EOR", value: 2 }
            ],
            can2OutputSelections: [
                { text: "CAN Communication", value: 0 },
                { text: "Input Board CIN", value: 1 },
                { text: "Output Board EOR", value: 2 }
            ],
            firemanLifts: [
                { text: "EN 81‐73", value: 0 },
                { text: "EN 81‐72", value: 1 },
                { text: "EN 81‐72 Car Key", value: 2 },
                { text: "EN81‐72 Russian Standard", value: 3 }
            ],
            dateAndTimes:[
                { text: "Not Activated", value: 0 },
                { text: "Activated", value: 1 },
            ],
            prioritySystems:[
                { text: "Not Activated", value: 0 },
                { text: "Activated", value: 1 },
            ],
            hallDisplayOutputs: [
                { text: "7 Segment Display", value: 0 },
                { text: "Gray Code", value: 1 },
                { text: "Binary Code", value: 2 },
                { text: "Floor Signal", value: 3 }
            ],
            carDisplayOutputs: [
                { text: "7 Segment Display", value: 0 },
                { text: "Gray Code", value: 1 },
                { text: "Binary Code", value: 2 }
            ],
            blockingControls:[
                { text: "Blocking Allowed", value: 0 },
                { text: "Blocking Inhibited", value: 1 },
            ],
            mkSwitches:[
                { text: "Open at Floor", value: 0 },
                { text: "Closed at Floor", value: 1 },
            ],
            doorAtStops:[
                { text: "Doors Active", value: 0 },
                { text: "Door Passive", value: 1 },
            ],
            gongSelections:[
                { text: "Gong When Stopped", value: 0 },
                { text: "Gong on Slow Speed", value: 1 },
            ],
            idControls:[
                { text: "Not Used", value: 0 },
                { text: "Cabin", value: 1 },
                { text: "Cabin+Controller", value: 2 },
                { text: "Cabin+Cont+RS232", value: 3 },
            ],
            backlights: [
                { text: "Auto Off", value: 0 },
                { text: "Always On", value: 1 },
                { text: "Always Off", value: 2 }
            ],
            ersMotorInverters:[
                { text: "Not Activated", value: 0 },
                { text: "Activated", value: 1 },
                { text: "Activated‐All Direction", value: 2 },
                { text: "APS+EMD", value: 3 },
            ],
            hydraulicStopStyles:[
                { text: "Valve‐Motor Delay", value: 0 },
                { text: "Motor‐Valve Delay", value: 1 },
            ],
            phaseControls: [
                { text: "OFF", value: 0 },
                { text: "Onboard", value: 1 },
                { text: "FKI Input", value: 2 }
            ],
            ptcControls:[
                { text: "OFF", value: 0 },
                { text: "ON", value: 1 },
            ],
            inspectionSwitches:[
                { text: "Closed In Inspection", value: 0 },
                { text: "Open In Inspection", value: 1 },
            ],
            thermometers: [
                { text: "No Temp. Control", value: 0 },
                { text: "Onboard Detector", value: 1 },
                { text: "THR Input", value: 2 }
            ],
            inspectionSpeeds: [
                { text: "Fast (Hydraulic)", value: 0 },
                { text: "Slow", value: 1 },
                { text: "Only Direction", value: 2 }
            ],
            afterStopFailures:[
                { text: "Continue", value: 0 },
                { text: "Clear Registers", value: 1 },
            ],
            twoDoorsSelections:[
                { text: "Not Used", value: 0 },
                { text: "Terminal Input", value: 1 },
            ],
            hallCallsInhibits:[
                { text: "Hall Calls Allowed", value: 0 },
                { text: "Hall Calls Inhibited", value: 1 },
            ],
            serialPorts:[
                { text: "Closed", value: 0 },
                { text: "PC Communication", value: 1 },
                { text: "GSM MODEM", value: 2 },
                { text: "ERS", value: 3 },
            ],
            languages: [
            	{ text: "English", value: 1 },
            	{ text: "German", value: 2 },
            	{ text: "Greek", value: 3 },
            	{ text: "Russian", value: 4 },
            	{ text: "French", value: 5 },
            ],
            remoteReportings: [
            	{ text: "Not Activated", value: 0 },
            	{ text: "PC", value: 1 },
            	{ text: "GSM SMS", value: 2 },
            	{ text: "GSM CALL", value: 3 },
            	{ text: "ERR > CALL ALR > SMS", value: 4 },
            	{ text: "ERR > SMS ALR > CALL", value: 5 },
            ],
            waitDoorOpens: [
            	{ text: "Wait With Open Door", value: 0 },
            	{ text: "Wait With Closed Door", value: 1 },
            ],
            continueOnErrors: [
            	{ text: "No", value: 0 },
            	{ text: "Yes", value: 1 },
            ],
            breakpointCodes: [
            	{ text: "Do not change", value: 0 }
            ],
            parkDefinitions: [
            	{ text: "No Park Floor", value: 0 },
            	{ text: "Park Floor Door Closed", value: 1 },
            	{ text: "Park Floor Door Opened", value: 2 }
            ],
            errorReports: [
            	{ text: "Single Line Report", value: 0 },
            	{ text: "Full Screen Report", value: 1 },
            ],
            afterLockFailures: [
            	{ text: "Continue", value: 0 },
            	{ text: "Block When Repeated", value: 1 },
            	{ text: "Clear Registers", value: 2 },
            	{ text: "BLOCK + TRY AGAIN", value: 3 }
            ],
            error: null,
            interval: null,
            edit: false
        };
    },
    methods: {
        setFormFromResponse(data) {
            if (!this.edit) {
                this.form.afterLockFailure = parseInt(data.auxilary_params.substring(8,10));
                this.form.errorReport = parseInt(data.auxilary_params.substring(10,12));
                this.form.parkDefinition = parseInt(data.auxilary_params.substring(12,14));
                this.form.parkFloor = parseInt(data.auxilary_params.substring(14,16), 16);
                this.form.fireFloor1 = parseInt(data.auxilary_params.substring(16,18), 16);
                this.form.maximumCabinCalls = parseInt(data.auxilary_params.substring(18,20), 16);
                this.form.breakpointCode = parseInt(data.auxilary_params.substring(20,22));
                this.form.continueOnError = parseInt(data.auxilary_params.substring(22,24));
                this.form.waitDoorOpen = parseInt(data.auxilary_params.substring(24,26));
                this.form.remoteReporting = parseInt(data.auxilary_params.substring(26,28));
                this.form.language = parseInt(data.auxilary_params.substring(28,30));
                this.form.maximumErrorRepeat = parseInt(data.auxilary_params.substring(30,32), 16);
                this.form.serialPort1 = parseInt(data.auxilary_params.substring(32,34));
                this.form.serialPort2 = parseInt(data.auxilary_params.substring(34,36));
                this.form.serialPort3 = parseInt(data.auxilary_params.substring(36,38));
                this.form.serialPort4 = parseInt(data.auxilary_params.substring(38,40));
                this.form.hallCallsInhibit = parseInt(data.auxilary_params.substring(40,42));
                this.form.twoDoorsSelection = parseInt(data.auxilary_params.substring(42,44));
                this.form.afterStopFailure = parseInt(data.auxilary_params.substring(44,46));
                this.form.inspectionSpeed = parseInt(data.auxilary_params.substring(46,48));
                this.form.thermometer = parseInt(data.auxilary_params.substring(48,50));
                this.form.inspectionSwitch = parseInt(data.auxilary_params.substring(50,52));
                this.form.ptcControl = parseInt(data.auxilary_params.substring(52,54));
                this.form.phaseControl = parseInt(data.auxilary_params.substring(54,56));
                this.form.hydraulicStopStyle = parseInt(data.auxilary_params.substring(56,58));
                this.form.ersMotorInverter = parseInt(data.auxilary_params.substring(58,60));
                this.form.backlight = parseInt(data.auxilary_params.substring(60,62));
                this.form.halfLoadCurrent = parseInt(data.auxilary_params.substring(64,66), 16);
                this.form.maximumCurrent = parseInt(data.auxilary_params.substring(66,68), 16);
                this.form.idControl = parseInt(data.auxilary_params.substring(68,70));
                this.form.gongSelection = parseInt(data.auxilary_params.substring(70,72));
                this.form.doorAtStop = parseInt(data.auxilary_params.substring(72,74));
                this.form.mkSwitch = parseInt(data.auxilary_params.substring(74,76));
                this.form.mkDelay = parseInt(data.auxilary_params.substring(76,78), 16);
                this.form.blockingControl = parseInt(data.auxilary_params.substring(78,80));
                this.form.encoderRatio = parseInt(data.auxilary_params.substring(80,82), 16);
                this.form.carDisplayOutput = parseInt(data.auxilary_params.substring(82,84));
                this.form.hallDisplayOutput = parseInt(data.auxilary_params.substring(84,86));
                this.form.fireFloor2 = parseInt(data.auxilary_params.substring(86,88));
                this.form.prioritySystem = parseInt(data.auxilary_params.substring(88,90));
                this.form.machineRoomMinimumTemperature = parseInt(data.auxilary_params.substring(90,92), 16);
                this.form.machineRoomMaximumTemperature = parseInt(data.auxilary_params.substring(92,94), 16);
                this.form.dateAndTime = parseInt(data.auxilary_params.substring(94,96));
                this.form.ersMkDelay = parseInt(data.auxilary_params.substring(96,98), 16);
                this.form.firemanLift = parseInt(data.auxilary_params.substring(98,100));
                this.form.can0OutputSelection = parseInt(data.auxilary_params.substring(100,102));
                this.form.can1OutputSelection = parseInt(data.auxilary_params.substring(102,104));
                this.form.can2OutputSelection = parseInt(data.auxilary_params.substring(104,106));
                this.form.motionInInspection = parseInt(data.auxilary_params.substring(106,108));
                this.form.buttonFaultControl = parseInt(data.auxilary_params.substring(108,110));
                this.form.vvvfLevelSpeed = parseInt(data.auxilary_params.substring(110,112));
                this.form.directionArrow = parseInt(data.auxilary_params.substring(112,114));
                this.form.hydraulicTopStopFault = parseInt(data.auxilary_params.substring(114,116));
                this.form.vipFloor1 = parseInt(data.auxilary_params.substring(116,118), 16);
                this.form.vipFloor2 = parseInt(data.auxilary_params.substring(118,120), 16);
                this.form.vipFloor3 = parseInt(data.auxilary_params.substring(120,122), 16);
                this.form.speedGovernorCoil = parseInt(data.auxilary_params.substring(122,124));
                this.form.ucmCheckType = parseInt(data.auxilary_params.substring(124,126));
                this.form.doorRelayOutput = parseInt(data.auxilary_params.substring(126,128));
                this.form.ressetingShalter = parseInt(data.auxilary_params.substring(128,130));
                this.form.ersLastStep = parseInt(data.auxilary_params.substring(130,132));
                this.form.lcd2ndCharSet = parseInt(data.auxilary_params.substring(132,134));
                this.form.ucmErrorBlock = parseInt(data.auxilary_params.substring(134,136));
            }

        },
        fetchData() {
            axios.get('/api/lift-status').then(response => {
                this.setFormFromResponse(response.data);
            });
        },
        onSubmit (evt) {
            evt.preventDefault();
            
            var value = this.form.afterLockFailure + "," +
                this.form.errorReport + "," +
                this.form.parkDefinition + "," +
                this.form.parkFloor + "," +
                this.form.fireFloor1 + "," +
                this.form.maximumCabinCalls + "," +
                this.form.breakpointCode + "," +
                this.form.continueOnError + "," +
                this.form.waitDoorOpen + "," +
                this.form.remoteReporting + "," +
                this.form.language + "," +
                this.form.maximumErrorRepeat + "," +
                this.form.serialPort1 + "," +
                this.form.serialPort2 + "," +
                this.form.serialPort3 + "," +
                this.form.serialPort4 + "," +
                this.form.hallCallsInhibit + "," +
                this.form.twoDoorsSelection + "," +
                this.form.afterStopFailure + "," +
                this.form.inspectionSpeed + "," +
                this.form.thermometer + "," +
                this.form.inspectionSwitch + "," +
                this.form.ptcControl + "," +
                this.form.phaseControl + "," +
                this.form.hydraulicStopStyle + "," +
                this.form.ersMotorInverter + "," +
                this.form.backlight + ",0," +
                this.form.halfLoadCurrent + "," +
                this.form.maximumCurrent + "," +
                this.form.idControl + "," +
                this.form.gongSelection + "," +
                this.form.doorAtStop + "," +
                this.form.mkSwitch + "," +
                this.form.mkDelay + "," +
                this.form.blockingControl + "," +
                this.form.encoderRatio + "," +
                this.form.carDisplayOutput + "," +
                this.form.hallDisplayOutput + "," +
                this.form.fireFloor2 + "," +
                this.form.prioritySystem + "," +
                this.form.machineRoomMinimumTemperature + "," +
                this.form.machineRoomMaximumTemperature + "," +
                this.form.dateAndTime + "," +
                this.form.ersMkDelay + "," +
                this.form.firemanLift + "," +
                this.form.can0OutputSelection + "," +
                this.form.can1OutputSelection + "," +
                this.form.can2OutputSelection + "," +
                this.form.motionInInspection + "," +
                this.form.buttonFaultControl + "," +
                this.form.vvvfLevelSpeed + "," +
                this.form.directionArrow + "," +
                this.form.hydraulicTopStopFault + "," +
                this.form.vipFloor1 + "," +
                this.form.vipFloor2 + "," +
                this.form.vipFloor3 + "," +
                this.form.speedGovernorCoil + "," +
                this.form.ucmCheckType + "," +
                this.form.doorRelayOutput + "," +
                this.form.ressetingShalter + "," +
                this.form.ersLastStep + "," +
                this.form.lcd2ndCharSet + "," +
                this.form.ucmErrorBlock;
;

            var params = {
                'value': value,
                'parameterType' : 'auxilary_params'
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