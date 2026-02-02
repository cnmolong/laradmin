import { ref, computed } from 'vue'
import { defineStore } from 'pinia'
import WebSocketClient from '@/utils/websocket'
import { customStorage } from '../persist'
import config from '@/config/index'

export const useWebSocketStore = defineStore(
	'websocket',
	() => {
		// WebSocket 客户端实例
		const wsClient = ref(null)

		// 连接状态
		const isConnected = ref(false)
		const isReconnecting = ref(false)
		const reconnectAttempts = ref(0)

		// 消息列表
		const messages = ref([])

		// 计算属性
		const connectionStatus = computed(() => {
			if (isReconnecting.value) return 'reconnecting'
			if (isConnected.value) return 'connected'
			return 'disconnected'
		})

		/**
		 * 初始化 WebSocket 客户端
		 * @param {object} options 配置选项
		 */
		function initClient(options = {}) {
			// 从 API_URL 提取 WebSocket 地址
			const apiUrl = options.apiUrl || config.API_URL
			const wsUrl = apiUrl
				.replace(/^http:\/\//, 'ws://')
				.replace(/^https:\/\//, 'wss://')
				.replace(/\/admin\/$/, '/')

			const userId = options.userId || null
			const token = options.token || null

			wsClient.value = new WebSocketClient({
				url: wsUrl,
				userId,
				token,
				reconnect: options.reconnect !== false,
				reconnectInterval: options.reconnectInterval || 3000,
				maxReconnectAttempts: options.maxReconnectAttempts || Infinity,
				heartbeatInterval: options.heartbeatInterval || 30000,
			})

			// 绑定事件监听器
			setupEventListeners()
		}

		/**
		 * 设置事件监听器
		 */
		function setupEventListeners() {
			if (!wsClient.value) return

			// 连接打开
			wsClient.value.on('onOpen', () => {
				isConnected.value = true
				isReconnecting.value = false
				reconnectAttempts.value = 0
				console.log('WebSocket 连接已建立')
			})

			// 收到消息
			wsClient.value.on('onMessage', (data) => {
				// 添加到消息列表
				messages.value.push({
					id: Date.now(),
					...data,
					timestamp: new Date().toISOString(),
				})

				// 限制消息列表长度，最多保留 100 条
				if (messages.value.length > 100) {
					messages.value = messages.value.slice(-100)
				}
			})

			// 错误事件
			wsClient.value.on('onError', (error) => {
				console.error('WebSocket 错误:', error)
			})

			// 连接关闭
			wsClient.value.on('onClose', () => {
				isConnected.value = false
				console.log('WebSocket 连接已关闭')
			})

			// 重连事件
			wsClient.value.on('onReconnect', (data) => {
				isReconnecting.value = false
				reconnectAttempts.value = data.attempts
				console.log(`WebSocket 重连成功，尝试次数: ${data.attempts}`)
			})
		}

		/**
		 * 连接 WebSocket
		 * @param {object} options 配置选项
		 * @returns {Promise<void>}
		 */
		async function connect(options = {}) {
			try {
				// 如果客户端不存在，先初始化
				if (!wsClient.value) {
					initClient(options)
				}

				// 连接
				isReconnecting.value = true
				await wsClient.value.connect()
				isReconnecting.value = false
			} catch (error) {
				isReconnecting.value = false
				console.error('WebSocket 连接失败:', error)
				throw error
			}
		}

		/**
		 * 断开连接
		 */
		function disconnect() {
			if (wsClient.value) {
				wsClient.value.disconnect()
			}
			isConnected.value = false
			isReconnecting.value = false
			reconnectAttempts.value = 0
		}

		/**
		 * 发送消息
		 * @param {string} event 事件类型
		 * @param {object} data 数据
		 * @returns {boolean}
		 */
		function send(event, data = {}) {
			if (!wsClient.value) {
				console.warn('WebSocket 客户端未初始化')
				return false
			}
			return wsClient.value.send(event, data)
		}

		/**
		 * 发送心跳
		 */
		function sendPing() {
			if (!wsClient.value) return
			wsClient.value.sendPing()
		}

		/**
		 * 广播消息
		 * @param {string} message 消息内容
		 */
		function broadcast(message) {
			if (!wsClient.value) return
			wsClient.value.broadcast(message)
		}

		/**
		 * 发送消息给指定用户
		 * @param {number} userId 用户ID
		 * @param {string} message 消息内容
		 */
		function sendToUser(userId, message) {
			if (!wsClient.value) return
			wsClient.value.sendToUser(userId, message)
		}

		/**
		 * 发送消息给多个用户
		 * @param {number[]} userIds 用户ID数组
		 * @param {string} message 消息内容
		 */
		function sendToUsers(userIds, message) {
			if (!wsClient.value) return
			wsClient.value.sendToUsers(userIds, message)
		}

		/**
		 * 添加事件监听器
		 * @param {string} event 事件名称
		 * @param {function} callback 回调函数
		 */
		function on(event, callback) {
			if (!wsClient.value) return
			wsClient.value.on(event, callback)
		}

		/**
		 * 移除事件监听器
		 * @param {string} event 事件名称
		 * @param {function} callback 回调函数
		 */
		function off(event, callback) {
			if (!wsClient.value) return
			wsClient.value.off(event, callback)
		}

		/**
		 * 清空消息列表
		 */
		function clearMessages() {
			messages.value = []
		}

		/**
		 * 销毁 WebSocket 客户端
		 */
		function destroy() {
			if (wsClient.value) {
				wsClient.value.destroy()
				wsClient.value = null
			}
			isConnected.value = false
			isReconnecting.value = false
			reconnectAttempts.value = 0
			messages.value = []
		}

		return {
			// 状态
			isConnected,
			isReconnecting,
			reconnectAttempts,
			messages,
			// 计算属性
			connectionStatus,
			// 方法
			initClient,
			connect,
			disconnect,
			send,
			sendPing,
			broadcast,
			sendToUser,
			sendToUsers,
			on,
			off,
			clearMessages,
			destroy,
		}
	},
	{
		persist: {
			key: 'websocket-store',
			storage: customStorage,
			pick: [], // 不持久化任何状态
		}
	}
)
