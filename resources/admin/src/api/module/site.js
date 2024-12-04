import config from "@/config"
import http from "@/utils/request"

export default {
	lists: {
		list: {
			url: `${config.API_URL}site/index/index`,
			name: "获取站点信息",
			get: async function(params){
				return await http.get(this.url, params);
			}
		},
		edit: {
			url: `${config.API_URL}site/index/edit`,
			name: "编辑站点信息",
			post: async function(params){
				return await http.put(this.url, params);
			}
		},
		add: {
			url: `${config.API_URL}site/index/add`,
			name: "添加站点信息",
			post: async function(params){
				return await http.post(this.url, params);
			}
		},
		delete: {
			url: `${config.API_URL}site/index/delete`,
			name: "删除站点信息",
			post: async function(params){
				return await http.delete(this.url, params);
			}
		}
	},
	menu: {
		list: {
			url: `${config.API_URL}site/menu/index`,
			name: "获取菜单列表",
			get: async function(params){
				return await http.get(this.url, params);
			}
		},
		add: {
			url: `${config.API_URL}site/menu/add`,
			name: "添加菜单",
			post: async function(params){
				return await http.post(this.url, params);
			}
		},
		edit: {
			url: `${config.API_URL}site/menu/edit`,
			name: "编辑菜单",
			post: async function(params){
				return await http.put(this.url, params);
			}
		},
		delete: {
			url: `${config.API_URL}site/menu/delete`,
			name: "删除菜单",
			post: async function(params){
				return await http.delete(this.url, params);
			}
		}
	},
	member: {
		list: {
			url: `${config.API_URL}site/member/index`,
			name: "获取会员列表",
			get: async function(params){
				return await http.get(this.url, params);
			}
		},
		add: {
			url: `${config.API_URL}site/member/add`,
			name: "添加会员",
			post: async function(params){
				return await http.post(this.url, params);
			}
		},
		edit: {
			url: `${config.API_URL}site/member/edit`,
			name: "编辑会员",
			post: async function(params){
				return awaithttp.put(this.url, params);
			}
		},
		delete: {
			url: `${config.API_URL}site/member/delete`,
			name: "删除会员",
			post: async function(params){
				return await http.delete(this.url, params);
			}
		},
		detail: {
			url: `${config.API_URL}site/member/detail`,
			name: "获取会员详情",
			get: async function(params){
				return await http.get(this.url, params);
			}
		}
	},
}