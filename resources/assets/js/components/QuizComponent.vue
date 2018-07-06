<template>
    <div>
        <div v-if="!loading && showOverview" class="card overview">
            <div class="card-section">
                <div class="card-content">
                    <h3 style="margin: 0px;">Alla frågor</h3>
                    <div v-on:click="overview()"><feather-x class="close-overview"></feather-x></div>
                </div>
            </div>
            <div v-for="(question, i) in questions">
                <div class="card-section">
                    <div v-on:click="goToQuestion(i)" class="card-content goto">
                        <div class="goto-question">
                            <img class="d-none d-sm-block" :src="'/images/quiz/'+question.image" alt="">
                            <h4 style="margin-top: 10px;">{{ question.question }}</h4>
                        </div>
                        <div class="goto-status">
                            <feather-check v-if="answers[i]" class="status-icon done"></feather-check>
                            <feather-minus v-if="!answers[i]" class="status-icon"></feather-minus>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div id="test" v-if="!done && !loading && !showOverview" class="row con">
            <div class="col-sm-6 col-6">
                <h4 class="quiz-header">{{ language.question_text }} <b>{{ questionIndex + 1 }}</b> {{ language.of_text }} <b>{{ questions.length }}</b></h4>
            </div>
            <div class="col-sm-6 col-6 text-right">
                <h4 class="quiz-header">{{ language.time_text }} {{ displayTime }}</h4>
            </div>
            <div class="col-sm-12">
                <div class="progress">
                    <div v-for="(question, i) in questions" :style="{ width: progress() + '%' }" :class="{'bar-done': answers[i]}" class="bar"></div>
                </div>
            </div>
            <div class="col-12">
                <button :disabled="loading" v-on:click="overview()" class="btn btn-alt">Översikt
                    <div v-show="loading" class="loading"><i class="icon" data-feather="loader"></i></div>
                </button>
                <br><br>
            </div>
            <div class="col-lg-6">
                <div class="card card-slim image">
                    <img :src="'/images/quiz/'+questions[questionIndex].image" alt="" unselectable="on">
                </div>
            </div>
            <div class="col-lg-6">
                <h3 class="question-text" unselectable="on">{{ questions[questionIndex].question }}</h3>
                <div class="card card-slim">
                    <div v-for="(option, index) in questions[questionIndex].options" class="card-question">
                        <input class="question-input"
                               v-model="answers[questionIndex]"
                               :id="option.id"
                               :value="option.id"
                               name="input"
                               type="radio">
                        <label :for="option.id"
                                class="question"
                                unselectable="on">
                                {{ option.option }}
                        </label>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <button :disabled="loading || !questionIndex" v-on:click="previousQuestion()" class="btn btn-alt"><feather-chevron-left class="btn-icon btn-icon-left"></feather-chevron-left>Föregående fråga
                            <div v-show="loading" class="loading"><i class="icon" data-feather="loader"></i></div>
                        </button>
                        <button :disabled="loading || !(questionIndex < questions.length - 1)" v-on:click="nextQuestion()" class="btn btn-alt">Nästa fråga
                            <feather-chevron-right class="btn-icon btn-icon-right"></feather-chevron-right>
                            <div v-show="loading" class="loading"><i class="icon" data-feather="loader"></i></div>
                        </button>
                    </div>
                    <div class="col-12">
                        <br>
                        <button :disabled="loading" v-on:click="" class="btn btn-gradient">Slutför test
                            <div v-show="loading" class="loading"><i class="icon" data-feather="loader"></i></div>
                        </button>
                    </div>
                </div>
                
            </div>
        </div>
        <!--div v-else class="row">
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
        </div-->
    </div>
</template>

<script>
    import VueFeatherIcon from 'vue-feather-icon';
    Vue.use(VueFeatherIcon);
    import axios from 'axios';
    export default {
        mounted() {
            feather.replace();
            this.slug = window.location.pathname.split('/')[2];
            this.startQuiz();
        },
        watch: {
            answers(answer) {
                this.saveQuestion(answer[this.questionIndex]);
                console.log('answer changed');
            }
        },
        methods: {
            progress() {
                return Math.round( (100 / this.questions.length) * 100 );//Math.round( (this.currentQuestion / this.quiz.questionCount) * 100 );
                return 0;
            },
            overview() {
                if(this.showOverview) {
                    this.showOverview = false;
                } else {
                    this.showOverview = true;
                }
            },
            startQuiz() {
                axios.post('/teori/start-quiz', {
                    slug: this.slug
                })
                .then( (response) => {
                    let quiz = response.data.quiz;
                    this.language = response.data.language;
                    this.quiz = {
                        id: quiz.id,
                        title: quiz.title,
                        slug: quiz.slug,
                        resultId: response.data.quizResultId,
                        time: quiz.time * 60,
                    };
                    for(let i = 0; i < quiz.questions.length; i++) {
                        let question = {
                            id: quiz.questions[i].id,
                            question: quiz.questions[i].question,
                            image: quiz.questions[i].image,
                            options: []
                        }
                        for(let j = 0; j < quiz.questions[i].options.length; j++) {
                            let option = {
                                option: quiz.questions[i].options[j].option,
                                id: quiz.questions[i].options[j].id
                            }
                            question.options.push(option);
                        }
                        this.questions.push(question);
                    }
                    this.answers = Array(this.questions.length).fill(undefined);
                    this.countDown(this.quiz.time);
                    this.loading = false;
                })
                .catch(function (error) {
                    console.log(error);
                });
            },
            saveQuestion(i) {
                if(!i) {return;}
                console.log('save: '+ i);
                axios.post('/teori/start-quiz', {
                    slug: this.slug
                    // time
                    // 
                })
                .then( (response) => {
                    
                })
                .catch(function (error) {
                    console.log(error);
                });
            },
            previousQuestion() {
                //this.saveQuestion(this.questionIndex);
                if(this.questionIndex == 0) { return; }
                this.questionIndex--;
            },
            endTest() {
                this.done = true;
            },
            nextQuestion() {
                //this.saveQuestion(this.questionIndex);
                if(this.questionIndex < this.questions.length - 1) {
                    this.questionIndex++;
                }
                return;
                    




                // this.loading = true;
                // axios.post('/teori/store', {
                //     quiz_id: this.quiz.id,
                //     input: this.input,
                //     result_id: this.quiz.result_id,
                //     question_id: this.question.id,
                //     time: this.quiz.time
                // })
                // .then( (response) => {
                //     if(response.status == 204) {
                //         this.endTest();
                //         return;
                //     }

                //     this.input = undefined;
                //     this.currentQuestion++;
                //     this.question = {
                //         id: response.data.id,
                //         question: response.data.question,
                //         image: response.data.image,
                //         options: []
                //     }
                //     for( let i = 0; i < response.data.options.length; i++ ) {
                //         let option = {
                //             option: response.data.options[i].option,
                //             id: response.data.options[i].id,
                //         }
                //         this.question.options.push(option);
                //     }
                //     this.loading = false;
                // })
                // .catch(function (error) {
                //     console.log(error);
                // });
            },
            goToQuestion(index) {
                if(index < 0 || index > this.questions.length - 1) {
                    return;
                }
                this.questionIndex = index;
                this.showOverview = false;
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
                        this.endTest();
                        if(this.done) {return;}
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
                questions: [],
                quiz: {},
                language: {},
                loading: true,
                displayTime: '',
                input: undefined,
                done: false,
                slug: '',
                questionIndex: 0,
                message: 'Provet är klart',
                showOverview: false,
                answers: [],
                save: undefined
            }
        }
    }
</script>

<style scoped lang="scss">

@import "../../sass/variables";

.card-content {
    position: relative;
}

.close-overview {
    position: absolute;
    stroke: $danger;
    top: 50%;
    right: 20px;
    transform: translateY(-50%);
    cursor: pointer;
}

.goto {
    width: 100%;
    border-bottom: 1px solid $gray2;
    overflow: hidden;
    cursor: pointer;

    &:hover {
        background: $gray2;
        p {
            color: $alt;    
        }
    }

    .goto-question {
        width: calc(100% - 45px);
        float: left;

        img {
            height: 90px;
            width: 120px;
            float: left;
            margin-right: 15px;
        }
    }

    .goto-status {
        width: 30px;
        float: right;
        height: 30px;
        margin-left: 15px;
        margin-top: 10px;
        text-align: end;

        .status-icon {
            line-height: 30px !important;
            height: 30px;
            width: 30px;
            padding: 2px;
            vertical-align: middle;
            border: 2px solid darken($gray2, 20);
            border-radius: 50%;
            color: darken($gray1, 20);
            stroke: darken($gray1, 20);
        }
        .done {
            border-color: $alt;
            color: $alt;
            stroke: $alt;
        }
    }
}

.card-title {
    padding: 0px;
}

.overview {
    background: rgba(255,255,255,0.98);
    border: 2px solid $gray2;
    z-index: 5;
}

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
        background: $gray2;
        height: 5px;
        float: left;
        border-radius: 0 !important;
    }

    .bar-done {
        background: $alt;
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