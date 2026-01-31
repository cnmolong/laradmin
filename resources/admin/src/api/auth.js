import request from '@/utils/request'

export default {
	login: {
		name: '用户登录',
		post: async function (params) {
			return await request.post('auth/login', params)
		},
	},
	logout: {
		name: '用户登出',
		get: async function () {
			return await request.get('auth/logout')
		},
	},
	user: {
		name: '获取用户信息',
		get: async function () {
			return await request.get('auth/user')
		},
	},
	users: {
		list: {
			name: "获得用户列表",
			get: async function (params) {
				return await request.get('auth/users/index', { params });
			},
		},
		add: {
			name: "添加用户",
			post: async function (params) {
				return await request.post('auth/users/add', params);
			},
		},
		edit: {
			name: "编辑用户",
			post: async function (params) {
				return await request.put('auth/users/edit', params);
			},
		},
		uppasswd: {
			name: "修改密码",
			post: async function (params) {
				return await request.put('auth/users/passwd', params);
			},
		},
		uprole: {
			name: "设置角色",
			post: async function (params) {
				return await request.put('auth/users/uprole', params);
			},
		},
		delete: {
			name: "删除用户",
			post: async function (params) {
				return await request.delete('auth/users/delete', params);
			},
		},
	},
	role: {
		list: {
			name: "获得角色列表",
			get: async function (params) {
				return await request.get('auth/role/index', { params });
			},
		},
		add: {
			name: "添加角色",
			post: async function (params) {
				return await request.post('auth/role/add', params);
			},
		},
		edit: {
			name: "编辑角色",
			post: async function (params) {
				return await request.put('auth/role/edit', params);
			},
		},
		auth: {
			name: "角色授权",
			post: async function (params) {
				return await request.put('auth/role/auth', params);
			},
		},
		delete: {
			name: "删除角色",
			post: async function (params) {
				return await request.delete('auth/role/delete', params);
			},
		},
	},
	department: {
		list: {
			name: "获得部门列表",
			get: async function (params) {
				return await request.get('auth/department/index', { params });
			},
		},
		add: {
			name: "添加部门",
			post: async function (params) {
				return await request.post('auth/department/add', params);
			},
		},
		edit: {
			name: "编辑部门",
			post: async function (params) {
				return await request.put('auth/department/edit', params);
			},
		},
		delete: {
			name: "删除部门",
			post: async function (params) {
				return await request.delete('auth/department/delete', params);
			},
		},
	},
	menu: {
		my: {
			name: '获取我的菜单',
			get: async function () {
				return await request.get('auth/menu/my')
			},
		},
		list: {
			name: "获取菜单",
			get: async function (params) {
				return await request.get('auth/menu/index', { params });
			},
		},
		add: {
			name: "添加菜单",
			post: async function (params) {
				return await request.post('auth/menu/add', params);
			},
		},
		edit: {
			name: "编辑菜单",
			post: async function (params) {
				return await request.put('auth/menu/edit', params);
			},
		},
		delete: {
			name: "删除菜单",
			post: async function (params) {
				return await request.delete('auth/menu/delete', params);
			},
		},
	},
}
