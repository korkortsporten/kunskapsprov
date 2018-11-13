<template>
    <div class="card">
        <div @click="toggleOpen()" class="card-header">
            <p class="card-title">{{ level.name }}</p>
            <div class="actions">
                <feather-chevron-up v-if="open" class="arrow"></feather-chevron-up>
                <feather-chevron-down v-else class="arrow"></feather-chevron-down>
            </div>
        </div>
        <expand-transition>
            <div v-if="open">
                <div v-if="locked && false" class="card-body locked border-bottom">
                    <p class="no-m">För at låsa upp den här nivån måste du ha klarat följande:</p>
                    <p class="no-m">Nivå 1</p>
                </div>
                <div v-if="level.description" v-html="level.description" class="card-body border-bottom tinymce no-m"></div>
                <div class="card-body no-m-bottom">
                    <div v-if="locked && false" class="overlay"></div>
                    <slot />
                </div>
            </div>
        </expand-transition>
    </div>
</template>

<script>
    import ExpandTransition from '../transitions/ExpandTransition';

    export default {
        components: {
            ExpandTransition,
        },

        props: ['level'],

        methods: {
            toggleOpen() {
                this.open = !this.open;
            }
        },

        data() {
            return {
                open: false,
                locked: true,
            }
        }
    }
</script>

<style scoped lang="scss">
    @import "../../../sass/variables";

    * {
        will-change: height;
        transform: translateZ(0);
        backface-visibility: hidden;
        perspective: 1000px;
    }

    .border-bottom {
        border-bottom: 1px solid $gray1;
    }

    .overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        z-index: 2;
        background: rgba(255, 255, 255, 0.8);
    }

    .locked {
        background: $warning-light;
    }

    .actions {
        position: absolute;
        top: 50%;
        right: 20px;
        transform: translateY(-50%);
        line-height: 0px;
    }

    .arrow {
        color: $text1;
        stroke: $text1;
    }

    .card-header {
        cursor: pointer;
        margin-bottom: -1px;
    }

    .card-title {
        padding: 0px;
    }

    .no-m-bottom {
        padding-bottom: 0px;
    }

</style>