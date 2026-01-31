<template>
	<a-card :bordered="true" title="关于项目" class="about-card">
		<p>高性能 / 精致 / 优雅。基于Vue3 + Ant Design Vue 的中后台前端解决方案，如果喜欢就点个星星支持一下。</p>
		<p>
			<a href="https://gitee.com/lolicode/scui" target="_blank">
				<img src="https://gitee.com/lolicode/scui/badge/star.svg?theme=dark" alt="star" style="vertical-align: middle;">
			</a>
		</p>
	</a-card>
</template>

<script setup>
// 定义组件名称
defineOptions({
	name: 'AboutWidget',
})
</script>

<style scoped lang="scss">
.about-card {
	p {
		color: #999;
		margin-top: 10px;
		line-height: 1.8;
	}
}
</style>
