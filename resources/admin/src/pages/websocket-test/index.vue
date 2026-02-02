<template>
	<div class="websocket-test">
		<a-card title="WebSocket 测试" :bordered="false">
			<!-- 连接状态 -->
			<a-row :gutter="16" style="margin-bottom: 24px">
				<a-col :span="6">
					<a-statistic title="连接状态" :value="statusText">
						<template #prefix>
							<component :is="statusIcon" />
						</template>
					</a-statistic>
				</a-col>
				<a-col :span="6">
					<a-statistic title="消息数量" :value="wsStore.messages.length" />
				</a-col>
				<a-col :span="6">
					<a-statistic title="重连次数" :value="wsStore.reconnectAttempts" />
				</a-col>
				<a-col :span="6">
					<a-statistic title="发送次数" :value="sendCount" />
				</a-col>
			</a-row>

			<!-- 操作按钮 -->
			<a-space style="margin-bottom: 24px">
				<a-button type="primary" :loading="connecting" @click="handleConnect">
					<template #icon><PlayCircleOutlined /></template>
					连接
				</a-button>
				<a-button @click="handleDisconnect">
					<template #icon><StopOutlined /></template>
					断开
				</a-button>
				<a-button @click="handleSendPing">
					<template #icon><HeartOutlined /></template>
					发送心跳
				</a-button>
				<a-button @click="handleClearMessages">
					<template #icon><ClearOutlined /></template>
					清空消息
				</a-button>
			</a-space>

			<!-- 发送消息 -->
			<a-form layout="inline" style="margin-bottom: 24px">
				<a-form-item label="消息类型">
					<a-select v-model:value="eventType" style="width: 150px">
						<a-select-option value="broadcast">广播</a-select-option>
						<a-select-option value="send_to_user">发送给用户</a-select-option>
						<a-select-option value="send_to_users">发送给多用户</a-select-option>
					</a-select>
				</a-form-item>
				<a-form-item v-if="eventType === 'send_to_user'" label="用户ID">
					<a-input-number v-model:value="userId" :min="1" style="width: 150px" placeholder="请输入用户ID" />
				</a-form-item>
				<a-form-item v-if="eventType === 'send_to_users'" label="用户ID列表">
					<a-input v-model:value="userIds" placeholder="用逗号分隔，如: 1,2,3" style="width: 200px" />
				</a-form-item>
				<a-form-item label="消息内容">
					<a-input v-model:value="message" placeholder="请输入消息内容" style="width: 300px" />
				</a-form-item>
				<a-form-item>
					<a-button type="primary" @click="handleSendMessage">
						<template #icon><SendOutlined /></template>
						发送
					</a-button>
				</a-form-item>
			</a-form>

			<!-- 消息列表 -->
			<a-divider>消息列表</a-divider>
			<div class="message-container">
				<a-empty v-if="wsStore.messages.length === 0" description="暂无消息" />
				<div v-else class="message-list">
					<div v-for="msg in reversedMessages" :key="msg.id" class="message-item">
						<div class="message-header">
							<a-tag :color="getMessageColor(msg.event)">{{ msg.event }}</a-tag>
							<span class="message-time">{{ formatTime(msg.timestamp) }}</span>
						</div>
						<pre class="message-content">{{ JSON.stringify(msg.data, null, 2) }}</pre>
					</div>
				</div>
			</div>
		</a-card>
	</div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { useWebSocket } from '@/hooks/useWebSocket'
import { message } from 'ant-design-vue'
import {
	PlayCircleOutlined,
	StopOutlined,
	HeartOutlined,
	ClearOutlined,
	SendOutlined,
	CheckCircleOutlined,
	CloseCircleOutlined,
	SyncOutlined,
} from '@ant-design/icons-vue'

defineOptions({
	name: 'WebSocketTest',
})

const { wsStore, connect, disconnect, send, broadcast, sendToUser, sendToUsers } = useWebSocket()

// 响应式数据
const connecting = ref(false)
const sendCount = ref(0)
const eventType = ref('broadcast')
const userId = ref(1)
const userIds = ref('1,2,3')
const messageContent = ref('')

// 计算属性
const reversedMessages = computed(() => {
	return [...wsStore.messages].reverse()
})

const statusText = computed(() => {
	if (wsStore.isReconnecting) return '重连中'
	if (wsStore.isConnected) return '已连接'
	return '未连接'
})

const statusIcon = computed(() => {
	if (wsStore.isReconnecting) return SyncOutlined
	if (wsStore.isConnected) return CheckCircleOutlined
	return CloseCircleOutlined
})

// 方法
async function handleConnect() {
	try {
		connecting.value = true
		await connect()
		message.success('连接成功')
	} catch (error) {
		message.error('连接失败: ' + error.message)
	} finally {
		connecting.value = false
	}
}

function handleDisconnect() {
	disconnect()
	message.info('已断开连接')
}

function handleSendPing() {
	send('ping')
	sendCount.value++
	message.info('已发送心跳')
}

function handleClearMessages() {
	wsStore.clearMessages()
	message.success('消息已清空')
}

function handleSendMessage() {
	if (!messageContent.value) {
		message.warning('请输入消息内容')
		return
	}

	try {
		switch (eventType.value) {
			case 'broadcast':
				broadcast(messageContent.value)
				break
			case 'send_to_user':
				if (!userId.value) {
					message.warning('请输入用户ID')
					return
				}
				sendToUser(userId.value, messageContent.value)
				break
			case 'send_to_users': {
				const ids = userIds.value.split(',').map((id) => parseInt(id.trim())).filter((id) => !isNaN(id))
				if (ids.length === 0) {
					message.warning('请输入有效的用户ID列表')
					return
				}
				sendToUsers(ids, messageContent.value)
				break
			}
		}
		sendCount.value++
		message.success('发送成功')
	} catch (error) {
		message.error('发送失败: ' + error.message)
	}
}

function getMessageColor(event) {
	const colorMap = {
		connected: 'green',
		message: 'blue',
		broadcast: 'purple',
		error: 'red',
		pong: 'gray',
		broadcast_success: 'success',
		send_to_user_result: 'cyan',
		send_to_users_result: 'magenta',
	}
	return colorMap[event] || 'default'
}

function formatTime(timestamp) {
	if (!timestamp) return ''
	const date = new Date(timestamp)
	return date.toLocaleString('zh-CN', {
		year: 'numeric',
		month: '2-digit',
		day: '2-digit',
		hour: '2-digit',
		minute: '2-digit',
		second: '2-digit',
		hour12: false,
	})
}

// 监听新消息
function handleNewMessage(data) {
	console.log('收到新消息:', data)
}

// 生命周期
onMounted(() => {
	wsStore.on('onMessage', handleNewMessage)
})

onUnmounted(() => {
	wsStore.off('onMessage', handleNewMessage)
})
</script>

<style scoped lang="scss">
.websocket-test {
	padding: 24px;

	.message-container {
		max-height: 600px;
		overflow-y: auto;
		background-color: #f5f5f5;
		border-radius: 4px;
		padding: 16px;

		.message-list {
			.message-item {
				background-color: #fff;
				padding: 12px;
				margin-bottom: 12px;
				border-radius: 4px;
				box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
				border-left: 3px solid #1890ff;

				.message-header {
					display: flex;
					align-items: center;
					justify-content: space-between;
					margin-bottom: 8px;

					.message-time {
						font-size: 12px;
						color: #999;
					}
				}

				.message-content {
					margin: 0;
					padding: 8px;
					background-color: #f9f9f9;
					border-radius: 4px;
					font-size: 12px;
					max-height: 300px;
					overflow-y: auto;
					white-space: pre-wrap;
					word-break: break-all;
				}
			}
		}
	}
}
</style>
