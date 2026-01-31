<template>
	<a-card :bordered="true" title="进度环">
		<div class="progress">
			<a-progress type="dashboard" :percent="85.5" :width="160">
				<template #format="percent">
					<div class="percentage-value">{{ percent }}%</div>
					<div class="percentage-label">当前进度</div>
				</template>
			</a-progress>
		</div>
	</a-card>
</template>

<script setup>
// 定义组件名称
defineOptions({
	name: 'ProgressWidget',
})
</script>

<style scoped lang="scss">
.progress {
	text-align: center;

	.percentage-value {
		font-size: 28px;
		font-weight: 500;
	}

	.percentage-label {
		font-size: 12px;
		margin-top: 10px;
		color: #999;
	}
}
</style>
