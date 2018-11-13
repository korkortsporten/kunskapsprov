<template>
	<div class="card card-primary card-clickable">
		<div v-if="locked && false" :class="overlay">
			<div class="locked">
				<p style="font-size: 14px; margin: 0px;">För at låsa upp det här teoritestet måste du ha klarat följande:</p>
				<p style="font-size: 14px; margin: 0px;">
					Karat 70% av teoritest1<br />
					Karat 70% av teoritest2<br />
					Karat 70% av teoritest3
				</p>
			</div>
		</div>
		<div class="card-content">
			<p class="card-title"><b>{{ quiz.title }}</b></p>
			<div class="row">
				<div class="col-6">
					<p class="card-small-info">{{ quiz.questions_count }} {{ quiz.translations.questions ? quiz.translations.questions : 'Frågor' }}</p>
				</div>
				<div class="col-6 text-right">
					<p v-if="quiz.time" class="card-small-info">{{ (quiz.time / 60) }} {{ quiz.translations.minutes ? quiz.translations.minutes : 'Minuter' }}</p>
				</div>
			</div>
		</div>
	</div>
</template>

<script>
	export default {
		props: ['quiz', 'locked']
	}
</script>

<style scoped lang="scss">
	@import "../../../sass/variables";

	.overlay {
		position: absolute;
		top: 0;
		left: 0;
		right: 0;
		bottom: 0;
		background: rgba(255, 255, 255, 0.8);
		z-index: 2;
		overflow-y: scroll;
	}

	.locked {
		position: absolute;
		top: 0;
		left: 0;
		right: 0;
		background: $warning-light;
		padding: 10px;
		z-index: 3;
	}
</style>