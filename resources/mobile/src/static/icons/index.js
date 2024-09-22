/**
 * @description: 获取所有图标
 */

const icons = import.meta.glob('./module/*.vue', { eager: true })

const modules = {}
Object.keys(icons).forEach(key => {
	modules[key.replace(/^\.\/module\/(.*)\.vue$/g, '$1')] = icons[key].default
})

export default modules
