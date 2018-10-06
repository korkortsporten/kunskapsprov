<template>
    <div>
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
            <div v-if="quizzes.length" v-for="quiz in quizzes" class="col-lg-4 col-md-6">
                <a>
                    <div v-on:click="startQuiz(quiz)" class="card card-primary card-clickable">
                        <div class="card-content">
                            <p class="card-title"><b>{{ quiz.title }}</b></p>
                            <div class="row">
                                <div class="col-6">
                                    <p class="card-small-info">{{ quiz.question_count.count }} {{ quiz.translations.questions ? quiz.translations.questions : 'Frågor' }}</p>
                                </div>
                                <div class="col-6 text-right">
                                    <p v-if="quiz.time" class="card-small-info">{{ (quiz.time / 60) }} {{ quiz.translations.minutes ? quiz.translations.minutes : 'Minuter' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div v-if="!quizzes.length" class="col-lg-12">
                <h4>Hittade inga teoritester</h4>
            </div>
        </div>
        <div v-if="!loading" class="modal fade" id="resumequiz" tabindex="-1" role="dialog" aria-labelledby="resumequiz" aria-hidden="true">
           <div class="modal-dialog modal-dialog-centered" role="document">
              <div class="modal-content">
                 <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLongTitle">{{ modal.title ? modal.title : 'Återuppta test' }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                 </div>
                 <div v-if="!modal.message" class="modal-body">
                    Det finns redan ett påbörjatt teoritest. Vill du öppna det teoritest eller starta ett nytt? <br>
                    <b>Obs</b> startar du ett nytt teoritest kommer det pågående testet tas bort.
                 </div>
                 <div v-else v-html="modal.message" class="modal-body">
                    
                 </div>
                 <div class="modal-footer">
                    <div class="d-none d-sm-block">
                        <button class="btn btn-default" data-dismiss="modal">{{ modal.close ? modal.close : 'Stäng' }}</button>
                        <a :href="'/teoritester/'+resume.slug" class="btn btn-alt">{{ modal.new ? modal.new : 'Nytt test' }}</a>
                        <a :href="'/teoritester/'+resume.slug+'/'+resume.resultId" class="btn btn-primary">{{ modal.title ? modal.title : 'Återuppta test' }}</a>
                    </div>
                    <div class="d-block d-sm-none mr-auto">
                        <div>
                            <a :href="'/teoritester/'+resume.slug+'/'+resume.resultId" class="btn btn-primary">Återuppta test</a>
                            <hr>
                        </div>
                        <div>
                            <a :href="'/teoritester/'+resume.slug" class="btn btn-alt">Nytt test</a>
                            <hr>
                        </div>
                        <div>
                            <button class="btn btn-default" data-dismiss="modal">Stäng</button>
                        </div>
                    </div>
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
                    if(!response.data.quizzes.length) {
                        this.loading = false;
                        this.quizzes = [];
                        return;
                    };
                    this.startedQuizzes = response.data.startedQuizzes;
                    this.quizzes = response.data.quizzes;
                    this.loading = false;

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

@import "../../sass/variables";

</style>