/**
 * WebSocket 工具类
 * 封装 WebSocket 连接管理、消息收发、自动重连等功能
 */

class WebSocketClient {
	constructor(config = {}) {
		this.url = config.url || ''
		this.userId = config.userId || null
		this.token = config.token || null
		this.reconnect = config.reconnect !== false
		this.reconnectInterval = config.reconnectInterval || 3000
		this.maxReconnectAttempts = config.maxReconnectAttempts || Infinity
		this.heartbeatInterval = config.heartbeatInterval || 30000

		this.ws = null
		this.reconnectAttempts = 0
		this.reconnectTimer = null
		heartbeatTimer = null
		this.isConnected = false
		this.isReconnecting = false
		this.messageQueue = [] // 消息队列，连接时发送

		// 事件监听器
		this.listeners = {
			onOpen: [],
			onMessage: [],
			onError: [],
			onClose: [],
			onReconnect: [],
		}

		// 绑定方法
		this.onOpen = this.onOpen.bind(this)
		this.onMessage = this.onMessage.bind(this)
		this.onError = this.onError.bind(this)
		this.onClose = this.onClose.bind(this)
	}

	/**
	 * 连接 WebSocket
	 * @returns {Promise<void>}
	 */
	connect() {
		return new Promise((resolve, reject) => {
			if (this.ws && (this.ws.readyState === WebSocket.OPEN || this.ws.readyState === WebSocket.CONNECTING)) {
				resolve()
				return
			}

			// 构建 WebSocket URL
			let wsUrl = this.url
			if (this.userId) {
				wsUrl += `?user_id=${this.userId}`
			}
			if (this.token) {
				wsUrl += `${this.userId ? '&' : '?'}token=${this.token}`
			}

			try {
				this.ws = new WebSocket(wsUrl)
				this.ws.onopen = (event) => {
					this.onOpen(event)
					resolve()
				}
				this.ws.onmessage = (event) => this.onMessage(event)
				this.ws.onerror = (event) => {
					this.onError(event)
					reject(event)
				}
				this.ws.onclose = (event) => this.onClose(event)
			} catch (error) {
				reject(error)
			}
		})
	}

	/**
	 * 断开连接
	 */
	disconnect() {
		this.reconnect = false
		this.clearReconnectTimer()
		this.clearHeartbeatTimer()

		if (this.ws) {
			this.ws.close()
			this.ws = null
		}

		this.isConnected = false
		this.reconnectAttempts = 0
		this.isReconnecting = false
	}

	/**
	 * 发送消息
	 * @param {string} event 事件类型
	 * @param {object} data 数据
	 * @returns {boolean}
	 */
	send(event, data = {}) {
		if (!this.isConnected) {
			console.warn('WebSocket 未连接，消息已加入队列')
			this.messageQueue.push({ event, data })
			return false
		}

		try {
			const message = JSON.stringify({ event, data })
			this.ws.send(message)
			return true
		} catch (error) {
			console.error('发送消息失败:', error)
			return false
		}
	}

	/**
	 * 发送心跳
	 */
	sendPing() {
		this.send('ping')
	}

	/**
	 * 广播消息
	 * @param {string} message 消息内容
	 */
	broadcast(message) {
		this.send('broadcast', { message })
	}

	/**
	 * 发送消息给指定用户
	 * @param {number} userId 用户ID
	 * @param {string} message 消息内容
	 */
	sendToUser(userId, message) {
		this.send('send_to_user', { user_id: userId, message })
	}

	/**
	 * 发送消息给多个用户
	 * @param {number[]} userIds 用户ID数组
	 * @param {string} message 消息内容
	 */
	sendToUsers(userIds, message) {
		this.send('send_to_users', { user_ids: userIds, message })
	}

	/**
	 * 添加事件监听器
	 * @param {string} event 事件名称
	 * @param {function} callback 回调函数
	 */
	on(event, callback) {
		if (this.listeners[event]) {
			this.listeners[event].push(callback)
		}
	}

	/**
	 * 移除事件监听器
	 * @param {string} event 事件名称
	 * @param {function} callback 回调函数
	 */
	off(event, callback) {
		if (this.listeners[event]) {
			const index = this.listeners[event].indexOf(callback)
			if (index > -1) {
				this.listeners[event].splice(index, 1)
			}
		}
	}

	/**
	 * 触发事件
	 * @param {string} event 事件名称
	 * @param {any} data 数据
	 */
	emit(event, data) {
		if (this.listeners[event]) {
			this.listeners[event].forEach((callback) => {
				try {
					callback(data)
				} catch (error) {
					console.error(`执行事件 ${event} 回调失败:`, error)
				}
			})
		}
	}

	/**
	 * WebSocket 连接打开事件
	 * @param {Event} event
	 */
	onOpen(event) {
		console.log('WebSocket 连接已建立')
		this.isConnected = true
		this.isReconnecting = false
		this.reconnectAttempts = 0

		// 发送队列中的消息
		this.flushMessageQueue()

		// 启动心跳
		this.startHeartbeat()

		// 触发事件
		this.emit('onOpen', event)
	}

	/**
	 * WebSocket 收到消息事件
	 * @param {MessageEvent} event
	 */
	onMessage(event) {
		try {
			const data = JSON.parse(event.data)
			console.log('WebSocket 收到消息:', data)

			// 处理心跳响应
			if (data.event === 'pong') {
				return
			}

			// 触发通用消息事件
			this.emit('onMessage', data)

			// 触发特定事件
			if (data.event) {
				this.emit(data.event, data.data)
			}
		} catch (error) {
			console.error('解析消息失败:', error)
		}
	}

	/**
	 * WebSocket 错误事件
	 * @param {Event} event
	 */
	onError(event) {
		console.error('WebSocket 错误:', event)
		this.emit('onError', event)
	}

	/**
	 * WebSocket 连接关闭事件
	 * @param {CloseEvent} event
	 */
	onClose(event) {
		console.log('WebSocket 连接已关闭', event)
		this.isConnected = false
		this.clearHeartbeatTimer()
		this.emit('onClose', event)

		// 自动重连
		if (this.reconnect && !this.isReconnecting) {
			this.startReconnect()
		}
	}

	/**
	 * 启动重连
	 */
	startReconnect() {
		if (this.reconnectAttempts >= this.maxReconnectAttempts) {
			console.error('WebSocket 重连次数超过最大限制')
			return
		}

		this.isReconnecting = true
		this.reconnectAttempts++

		console.log(`WebSocket 正在尝试重连 (${this.reconnectAttempts}/${this.maxReconnectAttempts})...`)

		this.reconnectTimer = setTimeout(() => {
			this.connect()
				.then(() => {
					console.log('WebSocket 重连成功')
					this.emit('onReconnect', { attempts: this.reconnectAttempts })
				})
				.catch((error) => {
					console.error('WebSocket 重连失败:', error)
					this.startReconnect()
				})
		}, this.reconnectInterval)
	}

	/**
	 * 清除重连定时器
	 */
	clearReconnectTimer() {
		if (this.reconnectTimer) {
			clearTimeout(this.reconnectTimer)
			this.reconnectTimer = null
		}
	}

	/**
	 * 启动心跳
	 */
	startHeartbeat() {
		this.clearHeartbeatTimer()
		heartbeatTimer = setInterval(() => {
			this.sendPing()
		}, this.heartbeatInterval)
	}

	/**
	 * 清除心跳定时器
	 */
	clearHeartbeatTimer() {
		if (heartbeatTimer) {
			clearInterval(heartbeatTimer)
			heartbeatTimer = null
		}
	}

	/**
	 * 清空消息队列
	 */
	flushMessageQueue() {
		while (this.messageQueue.length > 0) {
			const { event, data } = this.messageQueue.shift()
			this.send(event, data)
		}
	}

	/**
	 * 获取连接状态
	 * @returns {boolean}
	 */
	getConnectionState() {
		return this.isConnected
	}

	/**
	 * 获取 WebSocket 就绪状态
	 * @returns {number}
	 */
	getReadyState() {
		return this.ws ? this.ws.readyState : WebSocket.CLOSED
	}

	/**
	 * 销毁实例
	 */
	destroy() {
		this.disconnect()
		this.listeners = {
			onOpen: [],
			onMessage: [],
			onError: [],
			onClose: [],
			onReconnect: [],
		}
		this.messageQueue = []
	}
}

let heartbeatTimer = null

export default WebSocketClient
