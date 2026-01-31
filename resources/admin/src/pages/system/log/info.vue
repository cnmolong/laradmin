<template>
	<a-modal :open="visible" :title="'日志详情'" :width="700" :footer="null" @cancel="handleCancel">
		<a-descriptions :column="1" bordered size="small">
			<a-descriptions-item label="操作人">{{ data.user?.nickname || '-' }}</a-descriptions-item>
			<a-descriptions-item label="客户端IP">{{ data.client_ip || '-' }}</a-descriptions-item>
			<a-descriptions-item label="请求接口">{{ data.url || '-' }}</a-descriptions-item>
			<a-descriptions-item label="请求方法">
				<a-tag :color="getMethodColor(data.method)">{{ data.method }}</a-tag>
			</a-descriptions-item>
			<a-descriptions-item label="状态代码">
				<a-tag :color="getStatusColor(data.status)">{{ data.status }}</a-tag>
			</a-descriptions-item>
			<a-descriptions-item label="日志名">{{ data.title || '-' }}</a-descriptions-item>
			<a-descriptions-item label="日志时间">{{ data.created_at || '-' }}</a-descriptions-item>
		</a-descriptions>
		<a-collapse v-model:activeKey="activeNames" style="margin-top: 20px" ghost>
			<a-collapse-panel key="1" header="请求参数">
				<div class="code">{{ data.data || '无' }}</div>
			</a-collapse-panel>
			<a-collapse-panel key="2" header="浏览器信息">
				<div class="code">{{ data.browser || '-' }}</div>
			</a-collapse-panel>
		</a-collapse>
	</a-modal>
</template>

<script setup>
import { ref, reactive } from 'vue'

const emit = defineEmits(['closed'])

const visible = ref(false)
const activeNames = ref(['1'])

const data = reactive({
	user: {},
	client_ip: '',
	url: '',
	method: '',
	status: '',
	title: '',
	created_at: '',
	data: '',
	browser: ''
})

// 获取请求方法颜色
const getMethodColor = (method) => {
	const colorMap = {
		'GET': 'green',
		'POST': 'blue',
		'PUT': 'orange',
		'DELETE': 'red'
	}
	return colorMap[method] || 'default'
}

// 获取状态码颜色
const getStatusColor = (status) => {
	if (!status) return 'default'
	if (status >= 200 && status < 300) return 'success'
	if (status >= 300 && status < 400) return 'warning'
	if (status >= 400 && status < 500) return 'error'
	if (status >= 500) return 'error'
	return 'default'
}

// 显示对话框
const open = () => {
	visible.value = true
	return {
		setData,
		open,
		close
	}
}

// 关闭对话框
const close = () => {
	visible.value = false
}

// 处理取消
const handleCancel = () => {
	emit('closed')
	visible.value = false
}

// 设置数据
const setData = (logData) => {
	Object.assign(data, logData)
}

// 暴露方法给父组件
defineExpose({
	open,
	setData,
	close
})
</script>

<style scoped lang="scss">
.code {
	background: #2d2d2d;
	padding: 15px;
	color: #fff;
	font-size: 12px;
	border-radius: 4px;
	white-space: pre-wrap;
	word-break: break-all;
	max-height: 300px;
	overflow-y: auto;
}
</style>
