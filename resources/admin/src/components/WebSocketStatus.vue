<template>
	<div class="websocket-status">
		<!-- 连接状态指示器 -->
		<a-tooltip :title="statusText">
			<div class="status-indicator" :class="statusClass">
				<span class="status-dot"></span>
			</div>
		</a-tooltip>

		<!-- 消息通知 -->
		<a-badge :count="unreadCount" :offset="[10, 0]">
			<a-button type="text" @click="showMessageDrawer = true">
				<template #icon>
					<BellOutlined />
				</template>
			</a-button>
		</a-badge>

		<!-- 消息抽屉 -->
		<a-drawer v-model:open="showMessageDrawer" title="WebSocket 消息" placement="right" width="400">
			<template #extra>
				<a-button type="link" size="small" @click="handleClearMessages">
					清空消息
				</a-button>
			</template>

			<!-- 连接信息 -->
			<div class="connection-info">
				<a-descriptions size="small" :column="1">
					<a-descriptions-item label="连接状态">
						<a-tag :color="statusColor">{{ statusText }}</a-tag>
					</a-descriptions-item>
					<a-descriptions-item v-if="webSocketStore.reconnectAttempts > 0" label="重连次数">
						{{ webSocketStore.reconnectAttempts }}
					</a-descriptions-item>
				</a-descriptions>
			</div>

			<a-divider />

			<!-- 消息列表 -->
			<div class="message-list">
				<a-empty v-if="webSocketStore.messages.length === 0" description="暂无消息" />
				<a-list v-else :data-source="webSocketStore.messages" size="small">
					<template #renderItem="{ item }">
						<a-list-item>
							<a-list-item-meta>
								<template #title>
									<a-tag :color="getMessageColor(item.event)">{{ item.event }}</a-tag>
									<span class="message-time">{{ formatTime(item.timestamp) }}</span>
								</template>
								<template #description>
									<pre class="message-content">{{ JSON.stringify(item.data, null, 2) }}</pre>
								</template>
							</a-list-item-meta>
						</a-list-item>
					</template>
				</a-list>
			</div>
		</a-drawer>
	</div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { BellOutlined } from '@ant-design/icons-vue'
import { useWebSocketStore } from '@/stores/modules/websocket'
import { message } from 'ant-design-vue'

// Store
const webSocketStore = useWebSocketStore()

// 响应式数据
const showMessageDrawer = ref(false)
const unreadCount = ref(0)

// 计算属性
const statusClass = computed(() => {
	return {
		'connected': webSocketStore.isConnected,
		'reconnecting': webSocketStore.isReconnecting,
		'disconnected': !webSocketStore.isConnected && !webSocketStore.isReconnecting,
	}
})

const statusColor = computed(() => {
	if (webSocketStore.isReconnecting) return 'orange'
	if (webSocketStore.isConnected) return 'green'
	return 'red'
})

const statusText = computed(() => {
	if (webSocketStore.isReconnecting) return '重连中...'
	if (webSocketStore.isConnected) return '已连接'
	return '未连接'
})

// 方法
function handleClearMessages() {
	webSocketStore.clearMessages()
	unreadCount.value = 0
	message.success('消息已清空')
}

function getMessageColor(event) {
	const colorMap = {
		'connected': 'green',
		'message': 'blue',
		'broadcast': 'purple',
		'error': 'red',
		'pong': 'gray',
	}
	return colorMap[event] || 'default'
}

function formatTime(timestamp) {
	if (!timestamp) return ''
	const date = new Date(timestamp)
	return date.toLocaleTimeString('zh-CN', { hour12: false })
}

// 监听新消息
function handleNewMessage(data) {
	// 显示通知
	if (data.event === 'broadcast') {
		message.info(`收到广播: ${data.data?.message || ''}`)
	} else if (data.event === 'message') {
		message.info(`收到消息: ${data.data?.message || ''}`)
	} else if (data.event === 'connected') {
		message.success('WebSocket 连接成功')
	}

	// 增加未读计数
	unreadCount.value++
}

// 生命周期
onMounted(() => {
	// 监听消息事件
	webSocketStore.on('onMessage', handleNewMessage)
})

onUnmounted(() => {
	// 移除监听
	webSocketStore.off('onMessage', handleNewMessage)
})
</script>

<style scoped>
.websocket-status {
	display: flex;
	align-items: center;
	gap: 8px;
}

.status-indicator {
	position: relative;
	width: 24px;
	height: 24px;
	display: flex;
	align-items: center;
	justify-content: center;
}

.status-dot {
	width: 10px;
	height: 10px;
	border-radius: 50%;
	background-color: #ccc;
	transition: all 0.3s;
}

.status-indicator.connected .status-dot {
	background-color: #52c41a;
	box-shadow: 0 0 0 2px rgba(82, 196, 26, 0.2);
	animation: pulse 2s infinite;
}

.status-indicator.reconnecting .status-dot {
	background-color: #faad14;
	animation: blink 0.5s infinite;
}

.status-indicator.disconnected .status-dot {
	background-color: #ff4d4f;
}

@keyframes pulse {
	0% {
		box-shadow: 0 0 0 0 rgba(82, 196, 26, 0.4);
	}
	70% {
		box-shadow: 0 0 0 10px rgba(82, 196, 26, 0);
	}
	100% {
		box-shadow: 0 0 0 0 rgba(82, 196, 26, 0);
	}
}

@keyframes blink {
	0%,
	100% {
		opacity: 1;
	}
	50% {
		opacity: 0.3;
	}
}

.connection-info {
	margin-bottom: 16px;
}

.message-list {
	max-height: calc(100vh - 200px);
	overflow-y: auto;
}

.message-time {
	margin-left: 8px;
	font-size: 12px;
	color: #999;
}

.message-content {
	margin: 8px 0 0 0;
	padding: 8px;
	background-color: #f5f5f5;
	border-radius: 4px;
	max-height: 200px;
	overflow-y: auto;
	font-size: 12px;
}
</style>
