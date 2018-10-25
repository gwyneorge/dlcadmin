<template>
	<div>
		<b-form @submit="onSubmit">

			<h3>Landing operating panel calls</h3>
			
		  	<b-form-group id="floor"
				label="Call car to floor:"
		        label-for="floor">
		    	<b-form-input id="floor"
		        	type="number"
		            v-model="form.floor"
		            min=0
		            max=63
		            required>
		    	</b-form-input>
		  	</b-form-group>

		  	<b-form-group label="Select your destination direction">
      			<b-form-radio-group id="radios" v-model="form.direction" name="radioComponent">
	        		<b-form-radio value="up">Up</b-form-radio>
	        		<b-form-radio value="down">Down</b-form-radio>
      			</b-form-radio-group>
    		</b-form-group>

		  	<b-button type="submit" variant="primary">Submit</b-button>
		</b-form>
	</div>
</template>
<script>
import axios from 'axios';
export default {
	data () {
		return {
	  		form: {
	    		floor: null,
	    		direction: "up"
	  		}
		}
	},
	methods: {
		onSubmit (evt) {
		  	evt.preventDefault();
		  	if (this.form.floor != null) {
			  	var params = {
					action: this.form.direction+"-"+this.form.floor,
				};
			  	axios.post('/api/lift-action', params).then(response => {
				    
				});
		  	}
		}
	}
}
</script>