import Vue from 'vue';
import axios from 'axios';
import QuizScreen from './features/quiz/QuizScreen';
import Quizzes from './features/quiz/Quizzes';
import Level from './features/quiz/Level';
import VueFeatherIcon from 'vue-feather-icon';

Vue.use(VueFeatherIcon);
Vue.component('quiz-screen', QuizScreen);
Vue.component('quizzes', Quizzes);
Vue.component('level', Level);
Vue.component('payment', require('./features/checkout/PaymentComponent.vue'));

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
