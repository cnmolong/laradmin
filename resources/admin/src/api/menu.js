import request from '../utils/request'

/**
 * 获取用户菜单
 * @returns {Promise} 菜单数据
 */
export function getUserMenu() {
	return request({
		url: '/menu',
		method: 'get'
	})
}

/**
 * 获取用户权限
 * @returns {Promise} 权限数据
 */
export function getUserPermissions() {
	return request({
		url: '/permissions',
		method: 'get'
	})
}
