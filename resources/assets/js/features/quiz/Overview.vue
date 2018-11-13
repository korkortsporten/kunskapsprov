<template>
	<div class="card overview">
		<div class="card-section">
			<div class="card-content">
				<h3 style="margin: 0px;">{{ translations.allQuestions ? translations.allQuestions : 'Alla frågor' }}</h3>
				<div v-on:click="$emit('toggle-overview')"><feather-x class="close-overview"></feather-x></div>
			</div>
		</div>
		<div v-for="(question, i) in questions">
			<div class="card-section">
				<div v-on:click="$emit('go-to-question', i)" class="card-content goto" :class="{'question-done' : answers[i], 'question-marked' : marks[i]}">
					<div class="goto-question">
						<img v-on:contextmenu="disableRightClick($event)" class="d-none d-sm-block disable-drag" :src="'/storage/questions/'+(question.image ? question.image : quiz.image)" alt="">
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
</template>

<script>
	export default {
		props: [
			'translations',
			'questions',
			'answers',
			'marks',
			'quiz'
		]
	}
</script>

<style lang="scss" scoped>
	@import '../../../sass/app';

	.overview {
	    background: rgba(255,255,255,0.98);
	    border: 2px solid $gray2;
	    z-index: 5;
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
</style>