<template>
	<div class="info-card">
		<div class="header">
			<span class="title">系统信息</span>
		</div>
		<a-spin :spinning="loading">
			<a-descriptions bordered :column="1">
				<a-descriptions-item v-for="(item, index) in sysInfo" :key="index" :label="item.label">
					{{ item.values }}
				</a-descriptions-item>
			</a-descriptions>
		</a-spin>
	</div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import systemApi from '@/api/system'

// 定义组件名称
defineOptions({
	name: 'InfoWidget',
})

const loading = ref(true)
const sysInfo = ref([])

const getSystemList = async () => {
	try {
		const res = await systemApi.info.get()
		if (res.code === 1) {
			sysInfo.value = res.data
		}
	} catch (error) {
		console.error('获取系统信息失败:', error)
	} finally {
		loading.value = false
	}
}

onMounted(() => {
	getSystemList()
})
</script>

<style scoped lang="scss">
.info-card {
	background-color: #ffffff;
	padding: 16px;
	border-radius: 10px;
	margin: 16px 0;
	.header{
		padding-bottom: 10px;
		.title{
			font-size: 18px;
		}
	}
	:deep(.ant-descriptions-item-label) {
		width: 140px;
		font-weight: 500;
	}
}
</style>
