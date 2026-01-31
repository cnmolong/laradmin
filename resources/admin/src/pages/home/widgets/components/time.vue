<template>
	<a-card :bordered="true" title="时钟" class="time-card">
		<div class="time">
			<h2>{{ time }}</h2>
			<p>{{ day }}</p>
		</div>
	</a-card>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import tool from '@/utils/tool'

// 定义组件名称
defineOptions({
	name: 'TimeWidget',
})

const time = ref('')
const day = ref('')
let timer = null

const showTime = () => {
	time.value = tool.dateFormat(new Date(), 'hh:mm:ss')
	day.value = tool.dateFormat(new Date(), 'yyyy年MM月dd日')
}

onMounted(() => {
	showTime()
	timer = setInterval(() => {
		showTime()
	}, 1000)
})

onUnmounted(() => {
	if (timer) {
		clearInterval(timer)
	}
})
</script>

<style scoped lang="scss">
.time-card {
	background: linear-gradient(to right, #8e54e9, #4776e6);
	color: #fff;

	:deep(.ant-card-head-title) {
		color: #fff;
	}

	:deep(.ant-card-head) {
		border-color: rgba(255, 255, 255, 0.2);
	}

	:deep(.ant-card-body) {
		background: transparent;
	}
}

.time {
	h2 {
		font-size: 40px;
		margin: 0;
	}

	p {
		font-size: 14px;
		margin-top: 13px;
		opacity: 0.7;
	}
}
</style>
