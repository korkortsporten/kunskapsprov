<template>
    <div>
        <div v-if="loading" class="row">
            <h1 class="col-sm-12 text-center">Hämtar teoritester...</h1>
        </div>
        <div v-if="!loading" class="row">
            <div class="col-12">
                <h3>Välj språk</h3>
                <hr>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 col-6" v-for="(language, i) in languages">
                <div v-on:click="selectLanguage(i)" class="language" v-bind:class="{ active: language.active }">
                    <div class="image">
                        <img :src="'http://127.0.0.1:8000/images/' + language.image" :alt="language.language">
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
            <div v-for="quiz in showQuizzes()" class="col-lg-4 col-md-6">
                <a :href="'/teori/'+quiz.slug">
                    <div class="card card-primary card-clickable">
                        <div class="card-content">
                            <p class="card-title"><b>{{ quiz.title }}</b></p>
                            <div class="row">
                                <div class="col-6">
                                    <p class="card-small-info">{{ quiz.question_count.count }} Frågor</p>
                                </div>
                                <div class="col-6 text-right">
                                    <p class="card-small-info">{{ quiz.time }} Minuter</p>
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
    </div>
</template>

<script>
    import axios from 'axios';
    export default {
        mounted() {
            this.getQuizzes();
        },
        methods: {
            getQuizzes() {
                axios.get('http://127.0.0.1:8000/teori/get')
                .then( (response) => {
                    if(!response.data.length) {
                        this.loading = false;
                        this.languages = [];
                        return;
                    };
                    this.languages = response.data;
                    this.setActive(0);
                    this.loading = false;
                })
                .catch( (error) => {
                    console.log(error);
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
                loading: true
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