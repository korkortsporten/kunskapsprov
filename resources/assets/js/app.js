
/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */
import axios from 'axios';

window.Vue = require('vue');


/**
 * Next, we will create a fresh Vue application instance and attach it to
 * the page. Then, you may begin adding components to this application
 * or customize the JavaScript scaffolding to fit your unique needs.
 */

Vue.component('example-component', require('./components/ExampleComponent.vue'));
Vue.component('quiz', require('./components/QuizComponent.vue'));
Vue.component('quizzes', require('./components/QuizzesComponent.vue'));
Vue.component('payment', require('./components/PaymentComponent.vue'));


const app = new Vue({
    el: '#app',
    methods: {
    	confirmDelete(e) {
    		if( e.target.value === 'ta bort mitt konto' ) {
				document.getElementById('delteUser').disabled = false;
			} else {
				document.getElementById('delteUser').disabled = true;
			}
    	},
    },
    data: {
        menuToggle: false,
        menu1: false,
        menu2: false
    }
});
