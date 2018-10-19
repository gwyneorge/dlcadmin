<template>
	<div>
        <h3>Time parameters (C)</h3>
    </div>
</template>
<script>
import axios from 'axios';
export default {
    data() {
        return {
            form: {
            },
            error: null,
            interval: null,
        };
    },
    methods: {
        setFormFromResponse(data) {
        },
        fetchData() {
            axios.get('/api/lift-status').then(response => {
                this.setFormFromResponse(response.data);
            });
        },
        onSubmit (evt) {
            evt.preventDefault();
            alert(JSON.stringify(this.form));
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