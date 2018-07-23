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
            <div class="col-12">
                <h3>Välj språk</h3>
                <hr>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 col-6" v-for="(language, i) in languages">
                <div v-on:click="selectLanguage(i)" class="language" v-bind:class="{ active: language.active }">
                    <div class="image">
                        <img :src="'/storage/' + language.image" :alt="language.language">
                    </div>
                </div>
            </div>
            <div v-if="!languages.length" class="col-sm-12">
                <h4>Hittade inga teoritester</h4>
            </div>
        </div>
        <div v-if="!loading && languages.length" class="row">
            <div class="col-lg-12">
                <br>
                <h3 id="teoritester">Teoritester</h3>
                <hr>
            </div>
            <div v-if="quiz.question_count" v-for="quiz in showQuizzes()" class="col-lg-4 col-md-6">
                <a>
                    <div v-on:click="startQuiz(quiz)" class="card card-primary card-clickable">
                        <div class="card-content">
                            <p class="card-title"><b>{{ quiz.title }}</b></p>
                            <div class="row">
                                <div class="col-6">
                                    <p class="card-small-info">{{ quiz.question_count.count }} Frågor</p>
                                </div>
                                <div class="col-6 text-right">
                                    <p v-if="quiz.time" class="card-small-info">{{ (quiz.time / 60) }} Minuter</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-lg-12" v-if="!showQuizzes().length">
                <h4>Hittade inga teoritester på {{ selectedLanguage() }}</h4>
            </div>
        </div>
        <div class="modal fade" id="resumequiz" tabindex="-1" role="dialog" aria-labelledby="resumequiz" aria-hidden="true">
           <div class="modal-dialog modal-dialog-centered" role="document">
              <div class="modal-content">
                 <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLongTitle">Återuppta teoritest</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                 </div>
                 <div class="modal-body">
                    Det finns redan ett påbörjatt <b>{{ resume.title }}</b> teoritest. Vill du öppna det teoritest eller starta ett nytt? <br>
                    <b>Obs</b> startar du ett nytt teoritest kommer det pågående testet tas bort.
                 </div>
                 <div class="modal-footer">
                    <div class="d-none d-sm-block">
                        <button class="btn btn-default" data-dismiss="modal">Stäng</button>
                        <a :href="'/teoritester/'+resume.slug" class="btn btn-alt">Nytt test</a>
                        <a :href="'/teoritester/'+resume.slug+'/'+resume.resultId" class="btn btn-primary">Återuppta test</a>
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
                    $('#resumequiz').modal('show');
                    return;
                }
                window.location.href = '/teoritester/'+quiz.slug;
            },
            getQuizzes() {
                axios.get('/teoritester/get')
                .then( (response) => {
                    console.log(response);
                    if(!response.data.languages.length) {
                        this.loading = false;
                        this.languages = [];
                        return;
                    };
                    this.startedQuizzes = response.data.startedQuizzes;
                    this.languages = response.data.languages;
                    this.setActive(0);
                    this.loading = false;
                    console.log(this.languages);
                })
                .catch( (error) => {
                    console.log(error);
                    this.loading = false;
                });
            },
            setActive(index) {
                for(let i = 0; i < this.languages.length; i++) {
                    if(this.languages[i].active === undefined) {
                        Vue.set(this.languages[i], 'active', false);
                    }
                    this.languages[i].active = false;
                }
                this.languages[index].active = true;
            },
            selectLanguage(index) {
                this.setActive(index);
                window.location.hash = '';
                window.location.hash = '#teoritester';
            },
            selectedLanguage() {
                return this.languages.filter( language => language.active)[0].language;
            },
            showQuizzes() {
                return this.languages.filter( language => language.active)[0].quizzes;
            },
        },
        data() {
            return {
                languages: [],
                loading: true,
                startedQuizzes: [],
                resume: {
                    title: '',
                    slug: '',
                    resultId: null
                }
            }
        }
    }
</script>

<style scoped lang="scss">

@import "../../sass/variables";

.language {
    width: 100%;
    border-radius: 4px;
    border: 1px solid $gray1;
    overflow: hidden;
    opacity: .2;
    cursor: pointer;
    margin-bottom: 30px;

    &:hover {
        opacity: .9;
    }

    .image {
        position: relative;
        width: 100%;

        img {
            width: 100%;
        }
    }
}

.active {
    opacity: 1;
}

</style>