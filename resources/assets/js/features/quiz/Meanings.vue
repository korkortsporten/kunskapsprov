<template>
	<div>
		<p><span class="block block-current"></span>{{ translations.currentQuestion ? translations.currentQuestion : 'Nuvarande fråga' }}</p>
        <p><span class="block block-answered"></span>{{ translations.answered ? translations.answered : 'Svarad' }}</p>
        <p><span class="block block-marked"></span>{{ translations.marked ? translations.marked : 'Markerad' }}</p>
	</div>
</template>

<script>
	export default {
		props: ['translations']
	}
</script>

<style lang="scss" scoped>
	@import '../../../sass/app';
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
</style>