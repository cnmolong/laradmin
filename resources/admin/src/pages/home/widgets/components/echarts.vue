<template>
	<a-card :bordered="true" title="实时收入">
		<a-spin :spinning="loading">
			<div ref="chartRef" style="width: 100%; height: 300px;"></div>
		</a-spin>
	</a-card>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import * as echarts from 'echarts'

// 定义组件名称
defineOptions({
	name: 'EchartsWidget',
})

const chartRef = ref(null)
const loading = ref(true)
let chart = null
let timer = null

// 初始化图表
const initChart = () => {
	if (!chartRef.value) return

	chart = echarts.init(chartRef.value)

	// 生成初始数据
	const now = new Date()
	const xData = []
	const yData = []

	for (let i = 29; i >= 0; i--) {
		const time = new Date(now.getTime() - i * 2000)
		xData.unshift(time.toLocaleTimeString().replace(/^\D*/, ''))
		yData.push(Math.round(Math.random() * 0))
	}

	const option = {
		tooltip: {
			trigger: 'axis',
		},
		xAxis: {
			boundaryGap: false,
			type: 'category',
			data: xData,
		},
		yAxis: [
			{
				type: 'value',
				name: '价格',
				splitLine: {
					show: false,
				},
			},
		],
		series: [
			{
				name: '收入',
				type: 'line',
				symbol: 'none',
				lineStyle: {
					width: 1,
					color: '#409EFF',
				},
				areaStyle: {
					opacity: 0.1,
					color: '#79bbff',
				},
				data: yData,
			},
		],
	}

	chart.setOption(option)

	// 模拟实时更新
	timer = setInterval(() => {
		const newTime = new Date().toLocaleTimeString().replace(/^\D*/, '')
		const newValue = Math.round(Math.random() * 100)

		xData.shift()
		xData.push(newTime)

		yData.shift()
		yData.push(newValue)

		chart.setOption({
			xAxis: {
				data: xData,
			},
			series: [
				{
					data: yData,
				},
			],
		})
	}, 2100)
}

onMounted(() => {
	// 模拟加载延迟
	setTimeout(() => {
		loading.value = false
		initChart()
	}, 500)

	// 监听窗口大小变化
	window.addEventListener('resize', handleResize)
})

const handleResize = () => {
	if (chart) {
		chart.resize()
	}
}

onUnmounted(() => {
	if (timer) {
		clearInterval(timer)
	}
	if (chart) {
		chart.dispose()
	}
	window.removeEventListener('resize', handleResize)
})
</script>

<style scoped lang="scss">
// 样式根据需要添加
</style>
