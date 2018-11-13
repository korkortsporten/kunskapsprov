<template>
    <div class="notranslate">
        <div v-if="loading" class="row">
            <h1 class="col-sm-12 text-center">Hämtar teoritester...</h1>
        </div>
        
        <div v-if="!loading" class="row">
            <div v-if="startedQuizzes.length" class="col-12">
                <h3>Påbörjade teoritester</h3>
                <hr>
                <div class="row">
                    <div v-for="startedQuiz in startedQuizzes" class="col-lg-4">
                        <a :href="'/teoritester/'+startedQuiz.quiz.slug+'/'+startedQuiz.id">
                            <div class="card card-primary card-clickable">
                                <div class="card-content">
                                    <p class="card-title"><b>{{ startedQuiz.quiz.title }}</b></p>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div v-if="!loading" class="row">
            <div class="col-lg-12">
                <br>
                <h3 id="teoritester">Teoritester</h3>
                <hr>
            </div>
            <div v-if="quizzes.length && quiz.questions_count" v-for="quiz in quizzes" class="col-lg-4 col-md-6">
                <a>
                    <quiz @click.native="startQuiz(quiz)" :quiz="quiz"></quiz>
                </a>
            </div>
            <div v-if="!quizzes.length && !levels.length" class="col-lg-12">
                <h4>Hittade inga teoritester</h4>
            </div>
        </div>
        <level v-if="!loading && level.quizzes.length" v-for="(level, i) in levels" :key="i" :level="level">
            <div class="row">
                <div v-if="quiz.questions_count" v-for="quiz in level.quizzes" class="col-lg-4 col-md-6">
                    <a>
                        <quiz @click.native="startQuiz(quiz)" :quiz="quiz"></quiz>
                    </a>
                </div>
            </div>
        </level>
        <resume-quiz-modal v-if="!loading" :modal="modal" :resume="resume"></resume-quiz-modal>
    </div>
</template>

<script>
    import axios from 'axios';
    import Quiz from './Quiz';
    import Level from './Level';
    import ResumeQuizModal from './ResumeQuizModal';
    
    export default {
        components: {
            quiz: Quiz,
            ResumeQuizModal: ResumeQuizModal,
            Level,
        },

        mounted() {
            this.getQuizzes();
        },

        methods: {
            startQuiz(quiz) {
                let restart = this.startedQuizzes.find(x => x.quiz_id === quiz.id);
                if(restart) {
                    this.resume.resultId = restart.id;
                    this.resume.slug = restart.quiz.slug;
                    this.resume.title = restart.quiz.title;

                    this.modal.title = quiz.translations.resumeTest;
                    this.modal.message = quiz.translations.resumeTestMessage;
                    this.modal.close = quiz.translations.close;
                    this.modal.new = quiz.translations.newTest;

                    $('#resumequiz').modal('show');
                    return;
                }
                window.location.href = '/teoritester/'+quiz.slug;
            },
            getQuizzes() {
                axios.get('/teoritester/get')
                .then( (response) => {
                    this.startedQuizzes = response.data.startedQuizzes;
                    this.quizzes = response.data.quizzes;
                    this.loading = false;
                    this.levels = response.data.levels;

                    this.levels.map(level => {
                        level.quizzes.map(q => {
                            q.translations = {};
                            q.language.translations.map( t => {
                                switch(t.column_name) {
                                    case 'close':
                                        q.translations.close = t.value;
                                        break;
                                    case 'resumeTest':
                                        q.translations.resumeTest = t.value;
                                        break;
                                    case 'newTest':
                                        q.translations.newTest = t.value;
                                        break;
                                    case 'resumeTestMessage':
                                        q.translations.resumeTestMessage = t.value;
                                        break;
                                    case 'questions':
                                        q.translations.questions = t.value;
                                        break;
                                    case 'minutes':
                                        q.translations.minutes = t.value;
                                        break;
                                }
                            });
                        });
                    })
                    
                    this.quizzes.map(q => {
                        q.translations = {};
                        q.language.translations.map( t => {
                            switch(t.column_name) {
                                case 'close':
                                    q.translations.close = t.value;
                                    break;
                                case 'resumeTest':
                                    q.translations.resumeTest = t.value;
                                    break;
                                case 'newTest':
                                    q.translations.newTest = t.value;
                                    break;
                                case 'resumeTestMessage':
                                    q.translations.resumeTestMessage = t.value;
                                    break;
                                case 'questions':
                                    q.translations.questions = t.value;
                                    break;
                                case 'minutes':
                                    q.translations.minutes = t.value;
                                    break;
                            }
                        });
                    });
                    
                    try {
                        this.quizzes.map( q => {
                            delete q.language;
                        });
                    } catch(e) {
                        console.log(e);
                    }

                })
                .catch( (error) => {
                    console.log(error);
                    this.loading = false;
                });
            },
        },
        data() {
            return {
                loading: true,
                startedQuizzes: [],
                levels: [],
                quizzes: [],
                resume: {
                    title: '',
                    slug: '',
                    resultId: null
                },
                modal: {
                    title: '',
                    message: '',
                    close: '',
                    new: '',
                }
            }
        }
    }
</script>

<style scoped lang="scss">
    @import "../../../sass/variables";
</style>