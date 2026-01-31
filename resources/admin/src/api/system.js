import request from '@/utils/request'

export default {
	version: {
		name: '获取最新版本号',
		get: async function () {
			return await request.get('system/index/version')
		},
	},
	clearcache: {
		name: '清除缓存',
		post: async function () {
			return await request.post('system/index/clearcache')
		},
	},
	info: {
		name: '系统信息',
		get: function (params) {
			return request.get('system/index/info', { params })
		},
	},
	setting: {
		list: {
			name: '获取配置信息',
			get: function (params) {
				return request.get('system/setting/index', { params })
			},
		},
		fields: {
			name: '获取配置字段',
			get: async function (params) {
				return await request.get('system/setting/fields', { params })
			},
		},
		add: {
			name: '保存配置信息',
			post: function (data) {
				return request.post('system/setting/add', data)
			},
		},
		edit: {
			name: '编辑配置信息',
			post: function (data) {
				return request.put('system/setting/edit', data)
			},
		},
		save: {
			name: '保存配置信息',
			post: function (data) {
				return request.put('system/setting/save', data)
			},
		},
	},
	dictionary: {
		category: {
			name: '获取字典树',
			get: async function (params) {
				return await request.get('system/dict/category', { params })
			},
		},
		editcate: {
			name: '编辑字典树',
			post: async function (data = {}) {
				return await request.put('system/dict/editcate', data)
			},
		},
		addcate: {
			name: '添加字典树',
			post: async function (data = {}) {
				return await request.post('system/dict/addcate', data)
			},
		},
		delCate: {
			name: '删除字典树',
			post: async function (data = {}) {
				return await request.delete('system/dict/deletecate', data)
			},
		},
		list: {
			name: '字典明细',
			get: async function (params) {
				return await request.get('system/dict/lists', { params })
			},
		},
		get: {
			name: '获取字典数据',
			get: async function (params) {
				return await request.get('system/dict/detail', { params })
			},
		},
		edit: {
			name: '编辑字典明细',
			post: async function (data = {}) {
				return await request.put('system/dict/edit', data)
			},
		},
		add: {
			name: '添加字典明细',
			post: async function (data = {}) {
				return await request.post('system/dict/add', data)
			},
		},
		delete: {
			name: '删除字典明细',
			post: async function (data = {}) {
				return await request.delete('system/dict/delete', data)
			},
		},
		detail: {
			name: '字典明细',
			get: async function (params) {
				return await request.get('system/dict/detail', { params })
			},
		},
		alldic: {
			name: '全部字典',
			get: async function (params) {
				return await request.get('system/dict/all', { params })
			},
		},
	},
	area: {
		list: {
			name: '地区列表',
			get: async function (params) {
				return await request.get('system/area/index', { params })
			},
		},
		add: {
			name: '地区添加',
			post: async function (params) {
				return await request.post('system/area/add', params)
			},
		},
		edit: {
			name: '地区编辑',
			post: async function (params) {
				return await request.put('system/area/edit', params)
			},
		},
	},
	app: {
		list: {
			name: '应用列表',
			get: async function () {
				return await request.get('system/app/list')
			},
		},
	},
	client: {
		list: {
			name: '客户端列表',
			get: async function (params) {
				return await request.get('system/client/index', { params })
			},
		},
		add: {
			name: '客户端添加',
			post: async function (params) {
				return await request.post('system/client/add', params)
			},
		},
		edit: {
			name: '客户端编辑',
			post: async function (params) {
				return await request.put('system/client/edit', params)
			},
		},
		delete: {
			name: '客户端删除',
			post: async function (params) {
				return await request.delete('system/client/delete', params)
			},
		},
		menu: {
			list: {
				name: '客户端菜单列表',
				get: async function (params) {
					return await request.get('system/menu/index', { params })
				},
			},
			add: {
				name: '客户端菜单添加',
				post: async function (params) {
					return await request.post('system/menu/add', params)
				},
			},
			edit: {
				name: '客户端菜单编辑',
				post: async function (params) {
					return await request.put('system/menu/edit', params)
				},
			},
			delete: {
				name: '客户端菜单删除',
				post: async function (params) {
					return await request.delete('system/menu/delete', params)
				},
			},
		},
	},
	log: {
		list: {
			name: '日志列表',
			get: async function (params) {
				return await request.get('system/log/index', { params })
			},
		},
		my: {
			name: '我的日志',
			get: async function (params) {
				return await request.get('system/log/my', { params })
			},
		},
		delete: {
			name: '日志删除',
			post: async function (params) {
				return await request.delete('system/log/delete', params)
			},
		},
	},
	tasks: {
		list: {
			name: '任务列表',
			get: async function (params) {
				return await request.get('system/tasks/index', { params })
			},
		},
		delete: {
			name: '任务删除',
			post: async function (params) {
				return await request.delete('system/tasks/delete', params)
			},
		},
	},
	crontab: {
		list: {
			name: '定时任务列表',
			get: async function (params) {
				return await request.get('system/crontab/index', { params })
			},
		},
		add: {
			name: '定时任务添加',
			post: async function (params) {
				return await request.post('system/crontab/add', params)
			},
		},
		edit: {
			name: '定时任务编辑',
			post: async function (params) {
				return await request.put('system/crontab/edit', params)
			},
		},
		delete: {
			name: '定时任务删除',
			post: async function (params) {
				return await request.delete('system/crontab/delete', params)
			},
		},
		log: {
			name: '定时任务日志',
			get: async function (params) {
				return await request.get('system/crontab/log', { params })
			},
		},
		reload: {
			name: '定时任务重载',
			post: async function (params) {
				return await request.put('system/crontab/reload', params)
			},
		},
	},
	modules: {
		list: {
			name: '模块列表',
			get: async function (params) {
				return await request.get('system/modules/index', { params })
			},
		},
		update: {
			name: '更新模块',
			post: async function (params) {
				return await request.post('system/modules/update', params)
			},
		},
	},
	sms: {
		count: {
			name: '短信发送统计',
			get: async function (params) {
				return await request.get('system/sms/count', { params })
			},
		},
	},
	upload: {
		name: '文件上传',
		post: async function (params = {}) {
			return await request.post('system/file/upload', params)
		},
	},
}
