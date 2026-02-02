/**
 * WebSocket 组合式函数
 * 提供便捷的 WebSocket 使用方式
 */

import { useWebSocketStore } from '@/stores/modules/websocket'
import { useUserStore } from '@/stores/modules/user'
import { onUnmounted } from 'vue'

export function useWebSocket() {
	const wsStore = useWebSocketStore()
	const userStore = useUserStore()

	/**
	 * 连接 WebSocket
	 */
	async function connect() {
		try {
			await wsStore.connect({
				userId: userStore.userInfo?.id || null,
				token: userStore.token || null,
			})
			console.log('WebSocket 连接成功')
		} catch (error) {
			console.error('WebSocket 连接失败:', error)
			throw error
		}
	}

	/**
	 * 断开连接
	 */
	function disconnect() {
		wsStore.disconnect()
	}

	/**
	 * 发送消息
	 * @param {string} event 事件类型
	 * @param {object} data 数据
	 */
	function send(event, data = {}) {
		return wsStore.send(event, data)
	}

	/**
	 * 广播消息
	 * @param {string} message 消息内容
	 */
	function broadcast(message) {
		wsStore.broadcast(message)
	}

	/**
	 * 发送消息给指定用户
	 * @param {number} userId 用户ID
	 * @param {string} message 消息内容
	 */
	function sendToUser(userId, message) {
		wsStore.sendToUser(userId, message)
	}

	/**
	 * 发送消息给多个用户
	 * @param {number[]} userIds 用户ID数组
	 * @param {string} message 消息内容
	 */
	function sendToUsers(userIds, message) {
		wsStore.sendToUsers(userIds, message)
	}

	/**
	 * 监听消息
	 * @param {string} event 事件名称
	 * @param {function} callback 回调函数
	 */
	function on(event, callback) {
		wsStore.on(event, callback)
	}

	/**
	 * 移除监听
	 * @param {string} event 事件名称
	 * @param {function} callback 回调函数
	 */
	function off(event, callback) {
		wsStore.off(event, callback)
	}

	/**
	 * 组件卸载时自动断开连接
	 */
	function onUnmountedDisconnect() {
		onUnmounted(() => {
			disconnect()
		})
	}

	return {
		// Store 实例
		wsStore,
		// 方法
		connect,
		disconnect,
		send,
		broadcast,
		sendToUser,
		sendToUsers,
		on,
		off,
		onUnmountedDisconnect,
	}
}

/**
 * 自动连接和断开的组合式函数
 * 在组件中使用时，自动在挂载时连接，卸载时断开
 */
export function useWebSocketAuto() {
	const { connect, disconnect, ...rest } = useWebSocket()

	// 自动连接
	connect()

	// 自动断开
	onUnmounted(() => {
		disconnect()
	})

	return {
		connect,
		disconnect,
		...rest,
	}
}

export default useWebSocket
