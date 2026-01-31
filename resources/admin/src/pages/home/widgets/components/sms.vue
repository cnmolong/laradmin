<template>
	<a-row :gutter="10">
		<a-col :span="4">
			<a-card :bordered="true" title="今日数量">
				<a-statistic :value="count.today" :formatter="formatNumber" />
			</a-card>
		</a-col>
		<a-col :span="4">
			<a-card :bordered="true" title="昨日数量">
				<a-statistic :value="count.yesterday" :formatter="formatNumber" />
			</a-card>
		</a-col>
		<a-col :span="4">
			<a-card :bordered="true" title="本周数量">
				<a-statistic :value="count.week" :formatter="formatNumber" />
			</a-card>
		</a-col>
		<a-col :span="4">
			<a-card :bordered="true" title="上周数量">
				<a-statistic :value="count.last_week" :formatter="formatNumber" />
			</a-card>
		</a-col>
		<a-col :span="4">
			<a-card :bordered="true" title="今年数量">
				<a-statistic :value="count.year" :formatter="formatNumber" />
			</a-card>
		</a-col>
		<a-col :span="4">
			<a-card :bordered="true" title="总数量">
				<a-statistic :value="count.all" :formatter="formatNumber" />
			</a-card>
		</a-col>
	</a-row>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import systemApi from '@/api/system'

// 定义组件名称
defineOptions({
	name: 'SmsWidget',
})

const count = ref({})

const getSmsCount = async () => {
	try {
		// 注意：API中可能没有短信统计接口，这里使用模拟数据
		// 如果有接口，请取消注释以下代码
		// const res = await systemApi.sms.count.get()
		// if (res.code === 1) {
		// 	count.value = res.data
		// }

		// 模拟数据
		count.value = {
			today: 1234,
			yesterday: 5678,
			week: 45678,
			last_week: 43210,
			year: 567890,
			all: 1234567
		}
	} catch (error) {
		console.error('获取短信统计失败:', error)
	}
}

const formatNumber = (value) => {
	return value.toLocaleString()
}

onMounted(() => {
	getSmsCount()
})
</script>

<style scoped lang="scss">
:deep(.ant-card-head-title) {
	padding: 12px 0;
	font-size: 14px;
}

:deep(.ant-card-body) {
	padding: 20px;
}

:deep(.ant-statistic-content) {
	font-size: 24px;
	font-weight: 500;
}
</style>
