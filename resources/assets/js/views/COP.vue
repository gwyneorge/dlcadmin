<template>
  <div>
    <b-form @submit="onSubmit">
      <b-form-group id="floor"
                    label="Go to floor:"
                    label-for="floor">
        <b-form-input id="floor"
                      type="number"
                      v-model="form.floor"
                      min=0
                      max=63
                      required>
        </b-form-input>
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
	    		floor: null
	  		}
		}
	},
	methods: {
		onSubmit (evt) {
		  	evt.preventDefault();
		  	if (this.form.floor != null) {
			  	var params = {
					action: this.form.floor,
				};
			  	axios.post('/api/lift-action', params).then(response => {
				    
				});
		  	}
		}
	}
}
</script>