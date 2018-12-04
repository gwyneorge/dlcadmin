<template>
	<div>
		<b-alert show variant="success" v-if="state=='normal'">Your lift is on normal state</b-alert>
		<b-alert show variant="warning" v-if="state=='inspection'">Your lift is on inspection state</b-alert>
		<b-alert show variant="danger" v-if="state=='error'"">Your lift is out of service</b-alert>
		<div style="text-align: center;">
			<p style="font-size: 48px;">0</p>
		</div>
		</b-container>
		<div role="tablist">
			<b-card no-body class="mb-1">
				<b-card-header header-tag="header" class="p-1" role="tab">
					<b-btn block href="#" v-b-toggle.accordion1 variant="primary">IO Monitor</b-btn>
				</b-card-header>
				<b-collapse id="accordion1" visible accordion="my-accordion" role="tabpanel">
					<b-card-body>
				<b-container fluid class="text-light text-center">
					<b-row>
						<b-col v-bind:class="[ inputOutput['120'] ? 'bg-success' : 'bg-danger' ]">120</b-col>
						<b-col v-bind:class="[ inputOutput['130'] ? 'bg-success' : 'bg-danger' ]">130</b-col>
						<b-col v-bind:class="[ inputOutput['140'] ? 'bg-success' : 'bg-danger' ]">140</b-col>
						<b-col v-bind:class="[ inputOutput['817'] ? 'bg-success' : 'bg-danger' ]">817</b-col>
						<b-col v-bind:class="[ inputOutput['818'] ? 'bg-success' : 'bg-danger' ]">818</b-col>
						<b-col v-bind:class="[ inputOutput['869'] ? 'bg-success' : 'bg-danger' ]">869</b-col>
						<b-col v-bind:class="[ inputOutput['870'] ? 'bg-success' : 'bg-danger' ]">870</b-col>
						<b-col v-bind:class="[ inputOutput['CNT'] ? 'bg-success' : 'bg-danger' ]">CNT</b-col>
						<b-col v-bind:class="[ inputOutput['RUN'] ? 'bg-success' : 'bg-danger' ]">RUN</b-col>
						<b-col v-bind:class="[ inputOutput['FRM'] ? 'bg-success' : 'bg-danger' ]">FRM</b-col>
						<b-col v-bind:class="[ inputOutput['WTM'] ? 'bg-success' : 'bg-danger' ]">WTM</b-col>
						<b-col v-bind:class="[ inputOutput['PTC'] ? 'bg-success' : 'bg-danger' ]">PTC</b-col>
						<b-col v-bind:class="[ inputOutput['FKK'] ? 'bg-success' : 'bg-danger' ]">FKK</b-col>
						<b-col v-bind:class="[ inputOutput['EKS'] ? 'bg-success' : 'bg-danger' ]">EKS</b-col>
						<b-col v-bind:class="[ inputOutput['M4'] ? 'bg-success' : 'bg-danger' ]">M4</b-col>
						<b-col v-bind:class="[ inputOutput['M3'] ? 'bg-success' : 'bg-danger' ]">M3</b-col>
						<b-col v-bind:class="[ inputOutput['M2'] ? 'bg-success' : 'bg-danger' ]">M2</b-col>
						<b-col v-bind:class="[ inputOutput['THR'] ? 'bg-success' : 'bg-danger' ]">THR</b-col>
						<b-col v-bind:class="[ inputOutput['HU'] ? 'bg-success' : 'bg-danger' ]">HU</b-col>
						<b-col v-bind:class="[ inputOutput['HD'] ? 'bg-success' : 'bg-danger' ]">HD</b-col>
						<b-col v-bind:class="[ inputOutput['M1'] ? 'bg-success' : 'bg-danger' ]">M1</b-col>
						<b-col v-bind:class="[ inputOutput['M0'] ? 'bg-success' : 'bg-danger' ]">M0</b-col>
						<b-col v-bind:class="[ inputOutput['804'] ? 'bg-success' : 'bg-danger' ]">804</b-col>
						<b-col v-bind:class="[ inputOutput['DIK'] ? 'bg-success' : 'bg-danger' ]">DIK</b-col>
						<b-col v-bind:class="[ inputOutput['LDB'] ? 'bg-success' : 'bg-danger' ]">LDB</b-col>
						<b-col v-bind:class="[ inputOutput['802'] ? 'bg-success' : 'bg-danger' ]">802</b-col>
						<b-col v-bind:class="[ inputOutput['805'] ? 'bg-success' : 'bg-danger' ]">805</b-col>
						<b-col v-bind:class="[ inputOutput['FR2'] ? 'bg-success' : 'bg-danger' ]">FR2</b-col>
						<b-col v-bind:class="[ inputOutput['FR1'] ? 'bg-success' : 'bg-danger' ]">FR1</b-col>
						<b-col v-bind:class="[ inputOutput['DL2'] ? 'bg-success' : 'bg-danger' ]">DL2</b-col>
						<b-col v-bind:class="[ inputOutput['FT2'] ? 'bg-success' : 'bg-danger' ]">FT2</b-col>
						<b-col v-bind:class="[ inputOutput['DT2'] ? 'bg-success' : 'bg-danger' ]">DT2</b-col>
						<b-col v-bind:class="[ inputOutput['K22'] ? 'bg-success' : 'bg-danger' ]">K22</b-col>
						<b-col v-bind:class="[ inputOutput['DL1'] ? 'bg-success' : 'bg-danger' ]">DL1</b-col>
						<b-col v-bind:class="[ inputOutput['FOT'] ? 'bg-success' : 'bg-danger' ]">FOT</b-col>
						<b-col v-bind:class="[ inputOutput['DTS'] ? 'bg-success' : 'bg-danger' ]">DTS</b-col>
						<b-col v-bind:class="[ inputOutput['K20'] ? 'bg-success' : 'bg-danger' ]">K20</b-col>
						<b-col v-bind:class="[ inputOutput['551'] ? 'bg-success' : 'bg-danger' ]">551</b-col>
						<b-col v-bind:class="[ inputOutput['501'] ? 'bg-success' : 'bg-danger' ]">501</b-col>
						<b-col v-bind:class="[ inputOutput['550'] ? 'bg-success' : 'bg-danger' ]">550</b-col>
						<b-col v-bind:class="[ inputOutput['500'] ? 'bg-success' : 'bg-danger' ]">500</b-col>
						<b-col v-bind:class="[ inputOutput['ML2'] ? 'bg-success' : 'bg-danger' ]">ML2</b-col>
						<b-col v-bind:class="[ inputOutput['DER'] ? 'bg-success' : 'bg-danger' ]">DER</b-col>
						<b-col v-bind:class="[ inputOutput['FDT'] ? 'bg-success' : 'bg-danger' ]">FDT</b-col>
						<b-col v-bind:class="[ inputOutput['MKU'] ? 'bg-success' : 'bg-danger' ]">MKU</b-col>
						<b-col v-bind:class="[ inputOutput['MK'] ? 'bg-success' : 'bg-danger' ]">MK</b-col>
						<b-col v-bind:class="[ inputOutput['ML1'] ? 'bg-success' : 'bg-danger' ]">ML1</b-col>
						<b-col v-bind:class="[ inputOutput['RF'] ? 'bg-success' : 'bg-danger' ]">RF</b-col>
						<b-col v-bind:class="[ inputOutput['RH'] ? 'bg-success' : 'bg-danger' ]">RH</b-col>
						<b-col v-bind:class="[ inputOutput['RD'] ? 'bg-success' : 'bg-danger' ]">RD</b-col>
						<b-col v-bind:class="[ inputOutput['RU'] ? 'bg-success' : 'bg-danger' ]">RU</b-col>
						<b-col v-bind:class="[ inputOutput['KA'] ? 'bg-success' : 'bg-danger' ]">KA</b-col>
						<b-col v-bind:class="[ inputOutput['KK'] ? 'bg-success' : 'bg-danger' ]">KK</b-col>
						<b-col v-bind:class="[ inputOutput['2KA'] ? 'bg-success' : 'bg-danger' ]">2KA</b-col>
						<b-col v-bind:class="[ inputOutput['2KK'] ? 'bg-success' : 'bg-danger' ]">2KK</b-col>
						<b-col v-bind:class="[ inputOutput['R4'] ? 'bg-success' : 'bg-danger' ]">R4</b-col>
						<b-col v-bind:class="[ inputOutput['R3'] ? 'bg-success' : 'bg-danger' ]">R3</b-col>
						<b-col v-bind:class="[ inputOutput['R2'] ? 'bg-success' : 'bg-danger' ]">R2</b-col>
						<b-col v-bind:class="[ inputOutput['R1'] ? 'bg-success' : 'bg-danger' ]">R1</b-col>
						<b-col v-bind:class="[ inputOutput['O4'] ? 'bg-success' : 'bg-danger' ]">O4</b-col>
						<b-col v-bind:class="[ inputOutput['O3'] ? 'bg-success' : 'bg-danger' ]">O3</b-col>
						<b-col v-bind:class="[ inputOutput['O2'] ? 'bg-success' : 'bg-danger' ]">O2</b-col>
						<b-col v-bind:class="[ inputOutput['O1'] ? 'bg-success' : 'bg-danger' ]">O1</b-col>
						<b-col v-bind:class="[ inputOutput['S4'] ? 'bg-success' : 'bg-danger' ]">S4</b-col>
						<b-col v-bind:class="[ inputOutput['S3'] ? 'bg-success' : 'bg-danger' ]">S3</b-col>
						<b-col v-bind:class="[ inputOutput['S2'] ? 'bg-success' : 'bg-danger' ]">S2</b-col>
						<b-col v-bind:class="[ inputOutput['S1'] ? 'bg-success' : 'bg-danger' ]">S1</b-col>
						<b-col v-bind:class="[ inputOutput['CL'] ? 'bg-success' : 'bg-danger' ]">CL</b-col>
						<b-col v-bind:class="[ inputOutput['39'] ? 'bg-success' : 'bg-danger' ]">39</b-col>
						<b-col v-bind:class="[ inputOutput['35'] ? 'bg-success' : 'bg-danger' ]">35</b-col>
						<b-col v-bind:class="[ inputOutput['32'] ? 'bg-success' : 'bg-danger' ]">32</b-col>
						<b-col v-bind:class="[ inputOutput['31'] ? 'bg-success' : 'bg-danger' ]">31</b-col>
					</b-row>
				</b-container>

					</b-card-body>
				</b-collapse>
			</b-card>
			<b-card no-body class="mb-1">
				<b-card-header header-tag="header" class="p-1" role="tab">
					<b-btn block href="#" v-b-toggle.accordion2 variant="primary">Error log</b-btn>
				</b-card-header>
				<b-collapse id="accordion2" accordion="my-accordion" role="tabpanel">
					<b-card-body>
						<p class="card-text">
							Error log
						</p>
					</b-card-body>
				</b-collapse>
			</b-card>
			<b-card no-body class="mb-1">
				<b-card-header header-tag="header" class="p-1" role="tab">
					<b-btn block href="#" v-b-toggle.accordion3 variant="primary">Car call log</b-btn>
				</b-card-header>
				<b-collapse id="accordion3" accordion="my-accordion" role="tabpanel">
					<b-card-body>
						<p class="card-text">
							Car call log
						</p>
					</b-card-body>
				</b-collapse>
			</b-card>
			<b-card no-body class="mb-1">
				<b-card-header header-tag="header" class="p-1" role="tab">
					<b-btn block href="#" v-b-toggle.accordion4 variant="primary">Hall call log</b-btn>
				</b-card-header>
				<b-collapse id="accordion4" accordion="my-accordion" role="tabpanel">
					<b-card-body>
						<p class="card-text">
							Hall call log
						</p>
					</b-card-body>
				</b-collapse>
			</b-card>
		</div>
	</div>
</template>
<script>
	import axios from 'axios';
    export default {
	    data() {
	        return {
	        	inputOutput : {
	        		'120' : false,
	        		'130' : false,
	        		'140' : false,
	        		'817' : false,
	        		'818' : false,
	        		'869' : false,
	        		'870' : false,
	        		'CNT' : false,
	        		'RUN' : false,
	        		'FRM' : false,
	        		'WTM' : false,
	        		'PTC' : false,
	        		'FKK' : false,
	        		'EKS' : false,
	        		'M4' : false,
	        		'M3' : false,
	        		'M2' : false,
	        		'THR' : false,
	        		'HU' : false,
	        		'HD' : false,
	        		'M1' : false,
	        		'M0' : false,
	        		'804' : false,
	        		'DIK' : false,
	        		'LDB' : false,
	        		'802' : false,
	        		'805' : false,
	        		'FR2' : false,
	        		'FR1' : false,
	        		'DL2' : false,
	        		'FT2' : false,
	        		'DT2' : false,
	        		'K22' : false,
	        		'DL1' : false,
	        		'FOT' : false,
	        		'DTS' : false,
	        		'K20' : false,
	        		'551' : false,
	        		'501' : false,
	        		'550' : false,
	        		'500' : false,
	        		'ML2' : false,
	        		'DER' : false,
	        		'FDT' : false,
	        		'MKU' : false,
	        		'MK' : false,
	        		'ML1' : false,
	        		'RF' : false,
	        		'RH' : false,
	        		'RD' : false,
	        		'RU' : false,
	        		'KA' : false,
	        		'KK' : false,
	        		'2KA' : false,
	        		'2KK' : false,
	        		'R4' : false,
	        		'R3' : false,
	        		'R2' : false,
	        		'R1' : false,
	        		'O4' : false,
	        		'O3' : false,
	        		'O2' : false,
	        		'O1' : false,
	        		'S4' : false,
	        		'S3' : false,
	        		'S2' : false,
	        		'S1' : false,
	        		'CL' : false,
	        		'39' : false,
	        		'35' : false,
	        		'32' : false,
	        		'31' : false
	        	},
   	            interval: null,
   	            state: 'normal'
	        };
	    },
	    methods: {
	    	setBooleanFromString(data) {
	    		if (data == '1') 
	    			return true;
	    		else
	    			return false;
	    	},
	        setFromResponse(data) {
	        	var responseArray = data['input_output'].split(" ");
	        	var tmpByte = responseArray[33];
	        	this.inputOutput['120'] = this.setBooleanFromString(tmpByte.substring(0,1));
	        	this.inputOutput['130'] = this.setBooleanFromString(tmpByte.substring(1,2));
	        	this.inputOutput['140'] = this.setBooleanFromString(tmpByte.substring(2,3));
	        	this.inputOutput['817'] = this.setBooleanFromString(tmpByte.substring(3,4));
	        	this.inputOutput['818'] = this.setBooleanFromString(tmpByte.substring(4,5));
	        	this.inputOutput['870'] = this.setBooleanFromString(tmpByte.substring(5,6));
	        	this.inputOutput['CNT'] = this.setBooleanFromString(tmpByte.substring(6,7));
	        	tmpByte = responseArray[66];
	        	this.inputOutput['RUN'] = this.setBooleanFromString(tmpByte.substring(0,1));
	        	this.inputOutput['FRM'] = this.setBooleanFromString(tmpByte.substring(6,7));
	        	this.inputOutput['WTM'] = this.setBooleanFromString(tmpByte.substring(7,8));
	        	tmpByte = responseArray[67];
	        	this.inputOutput['PTC'] = this.setBooleanFromString(tmpByte.substring(0,1));
	        	this.inputOutput['FKK'] = this.setBooleanFromString(tmpByte.substring(1,2));
	        	this.inputOutput['EKS'] = this.setBooleanFromString(tmpByte.substring(2,3));
	        	this.inputOutput['M4'] = this.setBooleanFromString(tmpByte.substring(3,4));
	        	this.inputOutput['M3'] = this.setBooleanFromString(tmpByte.substring(4,5));
	        	this.inputOutput['M2'] = this.setBooleanFromString(tmpByte.substring(5,6));
	        	this.inputOutput['THR'] = this.setBooleanFromString(tmpByte.substring(6,7));
	        	tmpByte = responseArray[68];
	        	this.inputOutput['HU'] = this.setBooleanFromString(tmpByte.substring(3,4));
	        	this.inputOutput['HD'] = this.setBooleanFromString(tmpByte.substring(4,5));
	        	this.inputOutput['869'] = this.setBooleanFromString(tmpByte.substring(5,6));
	        	this.inputOutput['M1'] = this.setBooleanFromString(tmpByte.substring(6,7));
	        	this.inputOutput['M0'] = this.setBooleanFromString(tmpByte.substring(7,8));
	        	tmpByte = responseArray[69];
	        	this.inputOutput['804'] = this.setBooleanFromString(tmpByte.substring(0,1));
	        	this.inputOutput['DIK'] = this.setBooleanFromString(tmpByte.substring(2,3));
	        	this.inputOutput['LDB'] = this.setBooleanFromString(tmpByte.substring(3,4));
	        	this.inputOutput['802'] = this.setBooleanFromString(tmpByte.substring(4,5));
	        	this.inputOutput['805'] = this.setBooleanFromString(tmpByte.substring(5,6));
	        	this.inputOutput['FR2'] = this.setBooleanFromString(tmpByte.substring(6,7));
	        	this.inputOutput['FR1'] = this.setBooleanFromString(tmpByte.substring(7,8));
	        	tmpByte = responseArray[61];
	        	this.inputOutput['DL2'] = this.setBooleanFromString(tmpByte.substring(0,1));
	        	this.inputOutput['FT2'] = this.setBooleanFromString(tmpByte.substring(1,2));
	        	this.inputOutput['DT2'] = this.setBooleanFromString(tmpByte.substring(2,3));
	        	this.inputOutput['K22'] = this.setBooleanFromString(tmpByte.substring(3,4));
	        	this.inputOutput['DL1'] = this.setBooleanFromString(tmpByte.substring(4,5));
	        	this.inputOutput['FOT'] = this.setBooleanFromString(tmpByte.substring(5,6));
	        	this.inputOutput['DTS'] = this.setBooleanFromString(tmpByte.substring(6,7));
	        	this.inputOutput['K20'] = this.setBooleanFromString(tmpByte.substring(7,8));
	        	tmpByte = responseArray[62];
	        	this.inputOutput['551'] = this.setBooleanFromString(tmpByte.substring(4,5));
	        	this.inputOutput['501'] = this.setBooleanFromString(tmpByte.substring(5,6));
	        	this.inputOutput['550'] = this.setBooleanFromString(tmpByte.substring(6,7));
	        	this.inputOutput['500'] = this.setBooleanFromString(tmpByte.substring(7,8));
	        	tmpByte = responseArray[63];
	        	this.inputOutput['ML2'] = this.setBooleanFromString(tmpByte.substring(0,1));
	        	this.inputOutput['DER'] = this.setBooleanFromString(tmpByte.substring(1,2));
	        	this.inputOutput['FDT'] = this.setBooleanFromString(tmpByte.substring(2,3));
	        	this.inputOutput['MKU'] = this.setBooleanFromString(tmpByte.substring(5,6));
	        	this.inputOutput['MK'] = this.setBooleanFromString(tmpByte.substring(6,7));
	        	this.inputOutput['ML1'] = this.setBooleanFromString(tmpByte.substring(7,8));
	        	tmpByte = responseArray[59];
	        	this.inputOutput['RF'] = this.setBooleanFromString(tmpByte.substring(4,5));
	        	this.inputOutput['RH'] = this.setBooleanFromString(tmpByte.substring(5,6));
	        	this.inputOutput['RD'] = this.setBooleanFromString(tmpByte.substring(6,7));
	        	this.inputOutput['RU'] = this.setBooleanFromString(tmpByte.substring(7,8));
	        	tmpByte = responseArray[73];
	        	this.inputOutput['KA'] = this.setBooleanFromString(tmpByte.substring(0,1));
	        	this.inputOutput['KK'] = this.setBooleanFromString(tmpByte.substring(1,2));
	        	this.inputOutput['2KA'] = this.setBooleanFromString(tmpByte.substring(2,3));
	        	this.inputOutput['2KK'] = this.setBooleanFromString(tmpByte.substring(3,4));
	        	tmpByte = responseArray[65];
	        	this.inputOutput['R4'] = this.setBooleanFromString(tmpByte.substring(0,1));
	        	this.inputOutput['R3'] = this.setBooleanFromString(tmpByte.substring(1,2));
	        	this.inputOutput['R2'] = this.setBooleanFromString(tmpByte.substring(2,3));
	        	this.inputOutput['R1'] = this.setBooleanFromString(tmpByte.substring(3,4));
	        	this.inputOutput['O4'] = this.setBooleanFromString(tmpByte.substring(4,5));
	        	this.inputOutput['O3'] = this.setBooleanFromString(tmpByte.substring(5,6));
	        	this.inputOutput['O2'] = this.setBooleanFromString(tmpByte.substring(6,7));
	        	this.inputOutput['O1'] = this.setBooleanFromString(tmpByte.substring(7,8));
	        	tmpByte = responseArray[64];
	        	this.inputOutput['S4'] = this.setBooleanFromString(tmpByte.substring(4,5));
	        	this.inputOutput['S3'] = this.setBooleanFromString(tmpByte.substring(5,6));
	        	this.inputOutput['S2'] = this.setBooleanFromString(tmpByte.substring(6,7));
	        	this.inputOutput['S1'] = this.setBooleanFromString(tmpByte.substring(7,8));
	        	tmpByte = responseArray[60];
	        	this.inputOutput['CL'] = this.setBooleanFromString(tmpByte.substring(3,4));
	        	this.inputOutput['39'] = this.setBooleanFromString(tmpByte.substring(4,5));
	        	this.inputOutput['35'] = this.setBooleanFromString(tmpByte.substring(5,6));
	        	this.inputOutput['32'] = this.setBooleanFromString(tmpByte.substring(6,7));
	        	this.inputOutput['31'] = this.setBooleanFromString(tmpByte.substring(7,8));

	        	// change the state from IO
	        	if (!this.inputOutput['870'] && this.inputOutput['869']) {
	        		this.state = 'normal';
	        	} else {
	        		this.state = 'inspection';
	        	}
	        },
	        fetchData() {
	            axios.get('/lift-status').then(response => {
	                this.setFromResponse(response.data);
	            });
	        }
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