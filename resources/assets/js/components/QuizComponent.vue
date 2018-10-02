<template>
    <div>
        <div v-if="!loading && showOverview" class="card overview">
            <div class="card-section">
                <div class="card-content">
                    <h3 style="margin: 0px;">{{ translations.allQuestions ? translations.allQuestions : 'Alla frågor' }}</h3>
                    <div v-on:click="overview()"><feather-x class="close-overview"></feather-x></div>
                </div>
            </div>
            <div v-for="(question, i) in questions">
                <div class="card-section">
                    <div v-on:click="goToQuestion(i)" class="card-content goto" :class="{'question-done' : answers[i], 'question-marked' : marks[i]}">
                        <div class="goto-question">
                            <img class="d-none d-sm-block" :src="'/storage/questions/'+(question.image ? question.image : quiz.image)" alt="">
                            <h4 style="margin-top: 10px;">{{ question.question }}</h4>
                        </div>
                        <div class="goto-status">
                            <feather-check v-if="answers[i]" class="status-icon done"></feather-check>
                            <feather-minus v-if="!answers[i]" class="status-icon"></feather-minus>
                            <feather-flag v-if="marks[i]" class="status-icon status-flagged"></feather-flag>
                            <feather-flag v-if="!marks[i]" class="status-icon"></feather-flag>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div id="test" v-if="!done && !loading && !showOverview" class="row con">
            <div class="col-12">
                <p class="meaning"><span class="block block-current"></span>{{ translations.currentQuestion ? translations.currentQuestion : 'Nuvarande fråga' }}</p>
                <p class="meaning"><span class="block block-answered"></span>{{ translations.answered ? translations.answered : 'Svarad' }}</p>
                <p class="meaning"><span class="block block-marked"></span>{{ translations.marked ? translations.marked : 'Markerad' }}</p>
            </div>
            <div class="col-sm-6 col-6">
                <h4 class="quiz-header">
                    {{ translations.question ? translations.question : 'Fråga' }}
                    <b>{{ questionIndex + 1 }}</b>
                    {{ translations.of ? translations.of : 'av' }}
                    <b>{{ questions.length }}</b>
                </h4>
            </div>
            <div v-if="displayTime" class="col-sm-6 col-6 text-right">
                <h4 class="quiz-header">{{ displayTime }} <feather-clock class="time-icon"></feather-clock></h4>
            </div>
            <div class="col-sm-12">
                <div class="progress">
                    <div v-for="(question, i) in questions"
                         :style="{ width: progress() + '%' }"
                         :class="{'bar-done': answers[i], 'bar-warning': marks[i]}"
                         v-on:click="goToQuestion(i)"
                         class="bar">
                        <feather-arrow-up v-if="i === questionIndex" class="bar-current" stroke-width="4"></feather-arrow-up>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                <button :disabled="loading" v-on:click="overview()" class="btn btn-alt">{{ translations.overview ? translations.overview : 'Översikt' }}
                    <div v-show="loading" class="loading"><i class="icon" data-feather="loader"></i></div>
                </button>
                <br><br>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-6 text-right">
                <div class="mark" :class="{marked: marks[questionIndex]}">
                    <input class="mark-checkbok" :disabled="markLoading" v-model="marks[questionIndex]" id="mark" :value="marks[questionIndex]" type="checkbox">
                    <label for="mark">
                        <span v-if="marks[questionIndex]">{{ translations.marked ? translations.marked : 'Markerad' }}</span>
                        <span v-else>{{ translations.markquestion ? translations.markquestion : 'Markera fråga' }}</span>
                        <feather-flag class="flag-icon"></feather-flag>
                        <div v-if="markLoading" class="question-loading"></div>
                    </label>
                </div>
                <br><br>
            </div>
            
            <div class="col-lg-6">
                <div class="card card-slim image">
                    <img :src="'/storage/questions/'+(questions[questionIndex].image ? questions[questionIndex].image : quiz.image)" v-on:click="bigImage = 1" alt="" unselectable="on">
                    <div v-if="bigImage" v-on:click="bigImage = 0" class="image-big">
                        <feather-x class="x" stroke-width="2"></feather-x>
                        <img :src="'/storage/questions/'+(questions[questionIndex].image ? questions[questionIndex].image : quiz.image)" alt="" unselectable="on">
                    </div>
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
                               :disabled="questionLoading"
                               name="input"
                               type="radio">
                        <label :for="option.id"
                                class="question"
                                unselectable="on">
                                {{ option.option }}
                                <div v-if="questionLoading" class="question-loading"></div>
                        </label>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <button :disabled="loading || !questionIndex" v-on:click="previousQuestion()" class="btn btn-alt"><feather-chevron-left class="btn-icon btn-icon-left"></feather-chevron-left>
                            <div v-show="loading" class="loading"><i class="icon" data-feather="loader"></i></div>
                        </button>
                        <button :disabled="loading || !(questionIndex < questions.length - 1)" v-on:click="nextQuestion()" class="btn btn-alt">
                            <feather-chevron-right class="btn-icon btn-icon-right"></feather-chevron-right>
                            <div v-show="loading" class="loading"><i class="icon" data-feather="loader"></i></div>
                        </button>
                    </div>
                    <div class="col-12">
                        <br>
                        <button :disabled="loading" v-on:click="endTestConfirm()" class="btn btn-gradient">{{ translations.endTest ? translations.endTest : 'Slutför test' }}
                            <div v-show="loading" class="loading"><i class="icon" data-feather="loader"></i></div>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div v-if="done" class="row">
            <div class="col-sm-12 text-center">
                <div class="card">
                    <div class="card-content">
                        <h1>{{ message }}</h1>
                        <p>{{ translations.testDoneMessage ? translations.testDoneMessage : 'Alla dina resultat kan du hitta under sidan resultat' }}</p>
                        <a :href="'/resultat/' + quiz.resultId" class="btn btn-gradient">{{ translations.showResult ? translations.showResult : 'VISA RESULTAT' }}</a>
                        <br><br>
                        <a href="/teoritester" class="btn btn-alt">{{ translations.backToQuizzes ? translations.backToQuizzes : 'TILLBAKS TILL TEORITESTER' }}</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="quit" tabindex="-1" role="dialog" aria-labelledby="quit" aria-hidden="true">
           <div class="modal-dialog modal-dialog-centered" role="document">
              <div class="modal-content">
                 <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLongTitle">{{ translations.endTest ? translations.endTest : 'Slutför test' }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                 </div>
                 <div class="modal-body">
                    {{ translations.sureEndTest ? translations.sureEndTest : 'Är du säker på att du vill avsluta testet?' }}
                    <div v-if="!loading">
                        {{ translations.youHaveAnswered ? translations.youHaveAnswered : 'Du har svarat på' }}
                        <b>{{ answeredCount }}</b>
                         {{ translations.of ? translations.of : 'av' }}
                         <b>{{ questions.length }}</b>
                         {{ translations.questionsAndMarked ? translations.questionsAndMarked : 'frågor och markerat' }}
                         <b>{{ markCount }}</b>
                    </div>
                 </div>
                 <div class="modal-footer">
                    <button class="btn btn-default" data-dismiss="modal">{{ translations.close ? translations.close : 'Stäng' }}</button>
                    <a v-on:click="endTest(translations.testDone ? translations.testDone : 'Provet är klart')" data-dismiss="modal" class="btn btn-primary">{{ translations.endTest ? translations.endTest : 'Slutför test' }}</a>
                 </div>
              </div>
           </div>
        </div>
    </div>
</template>

<script>
    import Lang from 'lang.js';
    import VueFeatherIcon from 'vue-feather-icon';
    Vue.use(VueFeatherIcon);
    import axios from 'axios';
    export default {
        mounted() {
            this.slug = window.location.pathname.split('/')[2];
            this.resultId = window.location.pathname.split('/')[3];
            this.startQuiz();
        },
        watch: {
            answers(answer) {
                this.saveQuestion(answer[this.questionIndex], this.questions[this.questionIndex].id, this.questionIndex);
            },
            marks(mark) {
                this.saveMark(mark[this.questionIndex], this.questions[this.questionIndex].id, this.questionIndex);
            }
        },
        computed: {
            currentBar() {
                if(this.questions[this.questionIndex] === this.answers[this.questionIndex]) {
                    return true;
                }
                return false;
            },
            answeredCount() {
                let count = 0;
                for(let i = 0; i < this.answers.length; i++) {
                    if(this.answers[i]) {
                        count++;
                    }
                }
                return count;
            },
            markCount() {
                return this.marks.filter( m => m).length;
            },
        },
        methods: {
            endTestConfirm() {
                console.log(this.marks);
                $('#quit').modal('show');
            },
            progress() {
                return Math.round( (100 / this.questions.length) * 100 );//Math.round( (this.currentQuestion / this.quiz.questionCount) * 100 );
            },
            overview() {
                if(this.showOverview) {
                    this.showOverview = false;
                } else {
                    this.showOverview = true;
                }
            },
            startQuiz() {
                axios.post('/teoritester/start-quiz', {
                    slug: this.slug,
                    resultId: this.resultId
                })
                .then( (response) => {
                    console.log(response);
                    let quiz;
                    let answers = [];
                    if(response.data.resume) {
                        quiz = response.data.result.quiz;
                        answers = response.data.result.answers;
                    } else {
                        quiz = response.data.quiz;
                    }
                    this.language = response.data.language;
                    let tempQuiz = {
                        id: quiz.id,
                        title: quiz.title,
                        image: quiz.image,
                        slug: quiz.slug,
                        resultId: response.data.quizResultId,
                        time: response.data.result.time,
                    };
                    this.quiz = tempQuiz;
                    console.log(this.quiz);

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
                    if(response.data.resume) {
                        for(let i = 0; i < this.questions.length; i++) {
                            
                            let answer = answers.find(x => x.question_id === this.questions[i].id);
                            if(answer) {
                                this.answers.push(answer.option_id);
                                this.marks.push(answer.marked);
                            } else {
                                this.answers.push(undefined);
                                this.marks.push(false);
                            }
                        }
                    } else {
                        this.answers = Array(this.questions.length).fill(undefined);
                        this.marks = Array(this.questions.length).fill(false);
                    }
                    if(this.quiz.time) {
                        this.countDown(this.quiz.time);
                    }

                    const getArray = ['markquestion'];
                    
                    this.language.translations.map( t => {
                        switch(t.column_name) {
                            case 'markquestion':
                                this.translations.markquestion = t.value;
                                break;
                            case 'currentQuestion':
                                this.translations.currentQuestion = t.value;
                                break;
                            case 'answered':
                                this.translations.answered = t.value;
                                break;
                            case 'marked':
                                this.translations.marked = t.value;
                                break;
                            case 'overview':
                                this.translations.overview = t.value;
                                break;
                            case 'endTest':
                                this.translations.endTest = t.value;
                                break;
                            case 'allQuestions':
                                this.translations.allQuestions = t.value;
                                break;
                            case 'close':
                                this.translations.close = t.value;
                                break;
                            case 'sureEndTest':
                                this.translations.sureEndTest = t.value;
                                break;
                            case 'timeEnded':
                                this.translations.timeEnded = t.value;
                                break;
                            case 'testDone':
                                this.translations.testDone = t.value;
                                break;
                            case 'testDoneMessage':
                                this.translations.testDoneMessage = t.value;
                                break;
                            case 'showResult':
                                this.translations.showResult = t.value;
                                break;
                            case 'backToQuizzes':
                                this.translations.backToQuizzes = t.value;
                                break;
                            case 'question':
                                this.translations.question = t.value;
                                break;
                            case 'of':
                                this.translations.of = t.value;
                                break;
                            case 'youHaveAnswered':
                                this.translations.youHaveAnswered = t.value;
                                break;
                            case 'questionsAndMarked':
                                this.translations.questionsAndMarked = t.value;
                                break;
                        }
                    })

                    this.loading = false;
                })
                .catch(function (error) {
                    console.log(error);
                });
            },
            saveQuestion(optionId, questionId, index) {
                if(!optionId) {return;}
                if(this.questionLoading) {return;}
                let answerIndex = index;
                this.questionLoading = true;
                axios.post('/teoritester/store', {
                    time: this.quiz.time,
                    resultId: this.quiz.resultId,
                    questionId: questionId,
                    optionId: optionId
                })
                .then( (response) => {
                    this.questionLoading = false;
                })
                .catch( (error) => {
                    console.log(error);
                    delete this.answers[answerIndex];
                    this.questionLoading = false;
                });
            },
            saveMark(value, questionId, index) {
                let markIndex = index;
                this.markLoading = true;
                axios.post('/teoritester/store-mark', {
                    resultId: this.quiz.resultId,
                    questionId: questionId,
                    value: value,
                    time: this.quiz.time
                })
                .then( (response) => {
                    this.markLoading = false;
                })
                .catch( (error) => {
                    console.log(error);
                    this.marks[markIndex] = false;
                    this.markLoading = false;
                });
            },
            previousQuestion() {
                if(this.questionIndex == 0) { return; }
                this.questionIndex--;
            },
            endTest(message = '') {
                if(message) {
                    this.message = message;
                }
                axios.post('/teoritester/done', {
                    resultId: this.quiz.resultId,
                    time: this.quiz.time
                })
                .then( (response) => {
                    console.log(response);
                    this.done = true;
                })
                .catch(function (error) {
                    console.log(error);
                });
            },
            nextQuestion() {
                if(this.questionIndex < this.questions.length - 1) {
                    this.questionIndex++;
                }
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
                        if(this.done) {return;}
                        this.message = this.translations.timeEnded ? this.translations.timeEnded : 'Tiden tog slut';
                        this.endTest();
                        return;
                    }
                    timer--;
                }, 1000);
            }
        },
        data() {
            return {
                bigImage: false,
                questionLoading: false,
                markLoading: false,
                questions: [],
                quiz: {},
                language: {},
                loading: true,
                displayTime: '',
                input: undefined,
                done: false,
                slug: '',
                questionIndex: 0,
                message: '',
                showOverview: false,
                answers: [],
                marks: [],
                translations: {}
            }
        }
    }
</script>

<style scoped lang="scss">

@import "../../sass/variables";

.btn-primary {
    color: $text4 !important;
}

.block {
    display: inline-block;
    height: 14px;
    width: 14px;
    margin-right: 5px;
    border: 1px solid $gray2;
}

.block-current {
    background: $primary;
}
.block-answered {
    background: $alt;
}
.block-marked {
    background: $warning;
}

.mark {
    position: relative;
    padding: 0px;
    border: 2px solid $gray2;
    background: #FFF;
    border-radius: 4px;
    width: auto;
    float: right;
    cursor: pointer;

    .mark-checkbok {
        display: none;
    }

    label {
        margin: 0;
        padding: 10px 14px;
        cursor: pointer;
    }

    .flag-icon {
        vertical-align: middle;
        color: $text2;
        stroke: $text2;
    }

    &:hover {
        border-color: $warning;
    }
}

.marked {
    background: $warning;
    border-color: $warning;

    label {
        color: $text4;
    }
    .flag-icon {
        color: $text4;
        stroke: $text4;
    }
}

.time-icon {
    vertical-align: top;
    color: $text2;
    stroke: $text2;
}

.question-loading {
    position: absolute;
    top: 0;
    left: 0;
    bottom: 0;
    right: 0;
    background: rgba(255,255,255,0.3);
    cursor: wait;
    z-index: 5;
}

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

.question-done {
    background: rgba($alt, 0.2) !important;
}

.question-marked {
    background: rgba($warning, 0.2) !important;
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
            margin-bottom: 8px;
            width: 30px;
            padding: 2px;
            vertical-align: middle;
            border: 2px solid darken($gray2, 20);
            border-radius: 50%;
            color: darken($gray1, 20);
            stroke: darken($gray1, 20);
        }

        .status-flagged {
            border-color: $warning;
            color: $warning;
            stroke: $warning;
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
    height: 12px;
    background: $gray2;
    border-radius: 0 !important;
    margin-bottom: 30px;
    overflow: visible !important;

    .bar {
        position: relative;
        background: $gray2;
        height: 12px;
        float: left;
        border-radius: 0 !important;
        border-right: 1px solid #FFF;
        overflow: visible !important;
        cursor: pointer;

        &:last-child {
            border: none;
        }
    }

    .bar-done {
        background: $alt;
    }

    .bar-current {
        position: absolute;
        left: 50%;
        transform: translateX(-50%);
        bottom: -14px;
        height: 12px;
        width: 12px;
        border-radius: 50%;
        stroke: $primary;
        color: $primary;
    }

    .bar-warning {
        background: $warning;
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
        cursor: zoom-in;
    }
}



</style>