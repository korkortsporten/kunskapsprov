<template>
    <div>
        <div id="test" v-if="!done" class="row con">
            <div class="col-sm-6 col-6">
                <h4 class="quiz-header">{{ language.question_text }} <b>{{ currentQuestion }}</b> {{ language.of_text }} <b>{{ quiz.questionCount }}</b></h4>
            </div>
            <div class="col-sm-6 col-6 text-right">
                <h4 class="quiz-header"><!-- <i class="fas fa-stopwatch"></i> --> {{ displayTime }} {{ language.time_text }}</h4>
            </div>
            <div class="col-sm-12">
                <div class="progress">
                    <div v-bind:style="{ width: progress() + '%' }" class="bar"></div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card card-slim image">
                    <img :src="'/images/quiz/'+question.image" alt="" unselectable="on">
                </div>
            </div>
            <div class="col-lg-6">
                <h3 class="question-text" unselectable="on">{{ question.question }}</h3>
                <div class="card card-slim">
                    <div v-for="(option, index) in question.options" class="card-question">
                        <input class="question-input" v-model="input" :id="option.id" :value="option.id" name="input" type="radio">
                        <label :for="option.id" class="question" unselectable="on">{{ option.option }}</label>
                    </div>
                </div>
                <button :disabled="input == undefined || loading" v-on:click="nextQuestion()" class="btn btn-alt">{{ language.next_question_text }}
                    <div v-show="loading" class="loading"><i class="icon" data-feather="loader"></i></div>
                </button>
            </div>
        </div>
        <div v-else class="row">
            <div class="col-sm-12 text-center">
                <div class="card">
                    <div class="card-content">
                        <h1>{{ message }}</h1>
                        <p>Alla dina resultat kan du hitta under sidan resultat</p>
                        <a :href="'/resultat/' + quiz.result_id" class="btn btn-gradient">VISA RESULTAT</a>
                        <br><br>
                        <a href="/teori" class="btn btn-alt">TILLBAKS TILL TEORITESTER</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    import axios from 'axios';
    export default {
        mounted() {
            feather.replace();
            window.onbeforeunload = function() {
                return true;
            };
            this.slug = window.location.pathname.split('/')[2];
            this.startQuiz();
        },
        methods: {
            progress() {
                return Math.round( (this.currentQuestion / this.quiz.questionCount) * 100 );
            },
            startQuiz() {
                axios.post('/teori/start-quiz', {
                    slug: this.slug
                })
                .then( (response) => {
                    console.log(response);
                    let quiz = response.data.quiz;
                    this.language = response.data.language[0];
                    console.log(this.language);
                    this.quiz = {
                        id: quiz.id,
                        title: quiz.title,
                        slug: quiz.slug,
                        result_id: response.data.quizResult,
                        time: quiz.time * 60,
                        questionCount: quiz.question_count.count
                    };
                    this.question = {
                        id: quiz.question.id,
                        question: quiz.question.question,
                        image: quiz.question.image,
                        options: []
                    }
                    for( let i = 0; i < quiz.question.options.length; i++ ) {
                        let option = {
                            option: quiz.question.options[i].option,
                            id: quiz.question.options[i].id,
                        }
                        this.question.options.push(option);
                    }
                    this.countDown(this.quiz.time);
                    this.loading = false;
                })
                .catch(function (error) {
                    console.log(error);
                });
            },
            nextQuestion() {
                this.loading = true;
                axios.post('/teori/store', {
                    quiz_id: this.quiz.id,
                    input: this.input,
                    result_id: this.quiz.result_id,
                    question_id: this.question.id,
                    time: this.quiz.time
                })
                .then( (response) => {
                    if(response.status == 204) {
                        this.done = true;
                        window.onbeforeunload = null;
                        return;
                    }

                    this.input = undefined;
                    this.currentQuestion++;
                    this.question = {
                        id: response.data.id,
                        question: response.data.question,
                        image: response.data.image,
                        options: []
                    }
                    for( let i = 0; i < response.data.options.length; i++ ) {
                        let option = {
                            option: response.data.options[i].option,
                            id: response.data.options[i].id,
                        }
                        this.question.options.push(option);
                    }
                    this.loading = false;
                })
                .catch(function (error) {
                    console.log(error);
                });
            },
            countDown(duration) {
                let timer = duration, minutes, seconds;
                setInterval( () => {
                    if(this.loading) {return;}
                    minutes = parseInt(timer / 60, 10);
                    seconds = parseInt(timer % 60, 10);

                    minutes = minutes < 10 ? "0" + minutes : minutes;
                    seconds = seconds < 10 ? "0" + seconds : seconds;

                    this.quiz.time = timer;
                    this.displayTime = minutes + ":" + seconds;

                    if(timer == 0) {
                        if(this.done) {return;}
                        window.onbeforeunload = null;
                        this.done = true;
                        this.message = 'Tiden tog slut';
                        axios.post('/teori/done', {
                            result_id: this.quiz.result_id,
                            time: this.quiz.time
                        })
                        .then( (response) => {
                            console.log('done');
                        })
                        .catch(function (error) {
                            console.log(error);
                        });
                        return;
                    }

                    timer--;
                }, 1000);
            }
        },
        data() {
            return {
                question: {},
                quiz: {},
                language: {},
                loading: true,
                displayTime: '',
                input: undefined,
                done: false,
                slug: '',
                currentQuestion: 1,
                message: 'Provet är klart'
            }
        }
    }
</script>

<style scoped lang="scss">

@import "../../sass/variables";

.con {
    position: relative;
}

.loading {
    position: absolute;
    top: 0;
    left: 0;
    bottom: 0;
    right: 0;
    background: rgba(255,255,255,0.7);
    z-index: 10;
    border-radius: 4px;

    .icon {
        position: absolute;
        color: #000;
        animation-name: spin;
        animation-duration: 2000ms;
        animation-iteration-count: infinite;
        animation-timing-function: linear;
        width: 39px;
        height: 39px;
        left: 62px;
        top: 2px;
    }
}

@keyframes spin {
    0% {
        transform:rotate(0deg);
    }
    100% {
        transform:rotate(360deg);
    }
}

* {
    -moz-user-select: -moz-none;
    -khtml-user-select: none;
    -webkit-user-select: none;
    -ms-user-select: none;
    user-select: none;
}

.progress {
    position: relative;
    width: 100%;
    height: 5px;
    background: $gray2;
    border-radius: 0 !important;
    margin-bottom: 30px;

    .bar {
        position: absolute;
        background: $alt;
        top: 0;
        left: 0;
        bottom: 0;
        border-radius: 0 !important;
    }
    margin-bottom: 20px;
}

.header {
    padding: 20px;
    background: #0076b8;
    margin-bottom: 15px;
}



.image {
    position: relative;
    width: 100%;
    border-radius: 4px;
    overflow: hidden;

    img {
        width: 100%;
    }
}



</style>