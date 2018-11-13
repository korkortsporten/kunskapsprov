<template>
	<div class="progress">
		<div v-for="(question, i) in questions"
			:style="{ width: progress + '%' }"
			:class="{'bar-done': answers[i], 'bar-warning': marks[i]}"
			v-on:click="$emit('go-to-question', i)"
			class="bar">
			<feather-arrow-up v-if="i === questionIndex" class="bar-current" stroke-width="4"></feather-arrow-up>
		</div>
	</div>
</template>

<script>
	export default {
		props: [
			'questions',
			'answers',
			'marks',
			'questionIndex',
			'goToQuestion',
		],

		computed: {
			progress() {
                return Math.round( (100 / this.questions.length) * 100 );
            },
		},
	}
</script>

<style lang="scss" scoped>
	@import "../../../sass/variables";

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
</style>