<template>
	<div class="work-page">
		<MyApp />
	</div>
</template>

<script setup>
import MyApp from './components/myapp.vue'

// 定义组件名称
defineOptions({
	name: 'WorkPage',
})
</script>

<style scoped lang="scss">
.work-page {
	width: 100%;
	height: 100%;
}
</style>
