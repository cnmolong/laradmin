<template>
<a-layout class="admin-layout" id="admin-layout">
	<template v-if="layout=='default'">
			<a-layout-sider class="admin-side-split"v-if="!ismobile" width="60px" theme="dark" :style="{overflow:'auto', height:'100vh', textAlign: 'center'}">
				<div class="logo"><img :src="'/static/images/logo.png'" width="40px" height="40px" /></div>
				<ul class="admin-mini-menu" :style="{paddingTop: '10px'}">
					<li v-for="(item, index) in menuList" :key="index" :class="{active: pmenu.path==item.path}" @click="showMenu(item)">
						<component :is="item.meta.icon || 'a-icon-file-text-outlined'" />
						<span>{{item.title}}</span>
					</li>
				</ul>
			</a-layout-sider>
			<a-layout-sider v-if="!ismobile && nextMenu.length>0 || !pmenu.component" class="admin-side" theme="light" width="200px" collapsedWidth="60px" v-model:collapsed="menuIsCollapse" :trigger="null" collapsible>
				<div v-if="!menuIsCollapse" class="admin-side-top"><h2><component :is="pmenu.meta.icon || 'a-icon-file-text-outlined'" /> {{ pmenu.meta.title }}</h2></div>
				<a-menu class="admin-side-scroll":selectedKeys="selectedKeys" :openKeys="openKeys" :inlineIndent="15" mode="inline" theme="light" @click="menuClick">
					<NavMenu :navMenus="nextMenu"></NavMenu>
				</a-menu>
				<div class="admin-side-bottom" @click="$store.commit('TOGGLE_menuIsCollapse')">
					<a-icon-menu-unfold-outlined v-if="menuIsCollapse" /><a-icon-menu-fold-outlined v-else />
				</div>
			</a-layout-sider>
			<a-layout class="admin-main">
				<a-layout-header :style="{background:'#fff',padding:'0 10px', height: '50px', border: `1px solid #e8e8e8`}">
					<a-flex gap="middle" align="center" justify="space-between" horizontal>
						<breadcrumb />
						<userbar />
					</a-flex>
				</a-layout-header>
				<tags v-if="!ismobile && layoutTags" />
				<a-layout-content :style="{overflowY: 'auto'}">
					<router-view v-slot="{ Component }">
						<keep-alive :include="this.$store.state.keepAlive.keepLiveRoute">
							<component :is="Component" :key="$route.fullPath" v-if="$store.state.keepAlive.routeShow"/>
						</keep-alive>
					</router-view>
				</a-layout-content>
			</a-layout>
	</template>
	<template v-else-if="layout=='menu'">
		<a-layout-sider v-if="!ismobile && nextMenu.length>0 || !pmenu.component" class="admin-side layout-menu" theme="light" width="200px" collapsedWidth="60px" v-model:collapsed="menuIsCollapse" :trigger="null" collapsible>
			<div class="logo">
				<img :src="'/static/images/logo.png'" width="30px" height="30px" />
				<span v-if="!menuIsCollapse">{{ $CONFIG.APP_NAME }}</span>
			</div>
			<a-menu class="admin-side-scroll":selectedKeys="selectedKeys" :openKeys="openKeys" :inlineIndent="15" mode="inline" theme="light" @click="menuClick">
				<NavMenu :navMenus="menuList"></NavMenu>
			</a-menu>
			<div class="admin-side-bottom" @click="$store.commit('TOGGLE_menuIsCollapse')">
				<a-icon-menu-unfold-outlined v-if="menuIsCollapse" /><a-icon-menu-fold-outlined v-else />
			</div>
		</a-layout-sider>
		<a-layout class="admin-main">
			<a-layout-header :style="{background:'#fff',padding:'0 10px', height: '50px', border: `1px solid #e8e8e8`}">
				<a-flex gap="middle" align="center" justify="space-between" horizontal>
					<breadcrumb />
					<userbar />
				</a-flex>
			</a-layout-header>
			<tags v-if="!ismobile && layoutTags" />
			<a-layout-content :style="{overflowY: 'auto'}">
				<router-view v-slot="{ Component }">
					<keep-alive :include="this.$store.state.keepAlive.keepLiveRoute">
						<component :is="Component" :key="$route.fullPath" v-if="$store.state.keepAlive.routeShow"/>
					</keep-alive>
				</router-view>
			</a-layout-content>
		</a-layout>
	</template>
	<template v-else-if="layout=='dock'">
		<a-layout-header class="admin-dock-header" :style="{background:'#fff',padding:'0 10px', height: '50px', border: `1px solid #e8e8e8`}">
			<div class="logo">
				<img :src="'/static/images/logo.png'" width="30px" height="30px" />
				<span v-if="!menuIsCollapse">{{ $CONFIG.APP_NAME }}</span>
			</div>
			<a-menu class="admin-side-scroll":selectedKeys="selectedKeys" :openKeys="[]" mode="horizontal" theme="light" @click="menuClick" :style="{height: '48px', lineHeight: '48px', flex: '1'}">
				<NavMenu :navMenus="menuList"></NavMenu>
			</a-menu>
			<userbar />
		</a-layout-header>
		<a-layout>
			<tags v-if="!ismobile && layoutTags" />
			<a-layout-content :style="{overflowY: 'auto'}">
				<router-view v-slot="{ Component }">
					<keep-alive :include="this.$store.state.keepAlive.keepLiveRoute">
						<component :is="Component" :key="$route.fullPath" v-if="$store.state.keepAlive.routeShow"/>
					</keep-alive>
				</router-view>
			</a-layout-content>
		</a-layout>
	</template>
	<template v-else-if="layout=='header'">
		<a-layout-header class="admin-dock-header" :style="{padding:'0 10px', height: '50px', background:'#fff', borderBottom: `1px solid #e8e8e8`}">
			<div class="logo">
				<img :src="'/static/images/logo.png'" width="30px" height="30px" />
				<span v-if="!menuIsCollapse">{{ $CONFIG.APP_NAME }}</span>
			</div>
			<ul class="admin-mini-menu">
				<li v-for="(item, index) in menuList" :key="index" :class="{active: pmenu.path==item.path}" @click="showMenu(item)">
					<component :is="item.meta.icon || 'a-icon-file-text-outlined'" />
					<span>{{item.title}}</span>
				</li>
			</ul>
			<userbar />
		</a-layout-header>
		<a-layout>
			<a-layout-sider v-if="!ismobile && nextMenu.length>0 || !pmenu.component" class="admin-side layout-menu" theme="light" width="200px" collapsedWidth="60px" v-model:collapsed="menuIsCollapse" :trigger="null" collapsible>
				<div v-if="!menuIsCollapse" class="admin-side-top"><h2><component :is="pmenu.meta.icon || 'a-icon-file-text-outlined'" /> {{ pmenu.meta.title }}</h2></div>
				<a-menu class="admin-side-scroll":selectedKeys="selectedKeys" :openKeys="openKeys" :inlineIndent="15" mode="inline" theme="light" @click="menuClick">
					<NavMenu :navMenus="nextMenu"></NavMenu>
				</a-menu>
				<div class="admin-side-bottom" @click="$store.commit('TOGGLE_menuIsCollapse')">
					<a-icon-menu-unfold-outlined v-if="menuIsCollapse" /><a-icon-menu-fold-outlined v-else />
				</div>
			</a-layout-sider>
			<a-layout class="admin-main">
				<tags v-if="!ismobile && layoutTags" />
				<a-layout-content :style="{overflowY: 'auto'}">
					<router-view v-slot="{ Component }">
						<keep-alive :include="this.$store.state.keepAlive.keepLiveRoute">
							<component :is="Component" :key="$route.fullPath" v-if="$store.state.keepAlive.routeShow"/>
						</keep-alive>
					</router-view>
				</a-layout-content>
			</a-layout>
		</a-layout>
	</template>
</a-layout>
<a-float-button-group shape="square" :style="{ right: '5px', bottom: '80px' }">
	<a-float-button type="primary" @click="$refs.settingBox.open()">
		<template #icon><a-icon-skin-outlined /></template>
	</a-float-button>
</a-float-button-group>
<setting ref="settingBox"/>
</template>

<script>
import breadcrumb from './components/breadcrumb'
import userbar from './components/userbar'
import NavMenu from './components/NavMenu'
import tags from './components/tags'
import setting from './components/setting'

export default {
	components: { breadcrumb, userbar, NavMenu, tags, setting },
	data(){
		return {
			pmenu: {},
			menuList: [],
			nextMenu: [],
			selectedKeys: [],
			openKeys: []
		}
	},
	computed:{
		ismobile(){
			return this.$store.state.global.ismobile
		},
		layout(){
			return this.$store.state.global.layout
		},
		layoutTags(){
			return this.$store.state.global.layoutTags
		},
		menuIsCollapse(){
			return this.$store.state.global.menuIsCollapse
		}
	},
	created(){
		this.onLayoutResize();
		window.addEventListener('resize', this.onLayoutResize);
		var menu = this.$router.sc_getMenu();
		this.menuList = this.filterUrl(menu);
		this.showThis()
		this.setCache()
	},
	watch: {
		$route() {
			this.showThis()
		},
		layout: {
			handler(val){
				document.body.setAttribute('data-layout', val)
			},
			immediate: true,
		}
	},
	methods:{
		onLayoutResize(){
			this.$store.commit("SET_ismobile", document.body.clientWidth < 992)
		},
		//路由监听高亮
		showThis(){
			this.openKeys = []
			this.selectedKeys = []
			this.pmenu = this.getParentMenu(this.$route.meta.parent_id)
			this.nextMenu = this.filterUrl(this.pmenu.children)
			this.$nextTick(()=>{
				this.selectedKeys.push(this.$route.meta.path || this.$route.fullPath)
			})
		},
		//点击显示
		showMenu(route) {
			this.pmenu = route;
			this.nextMenu = this.filterUrl(route.children);
			if((!route.children || route.children.length == 0) && route.component){
				this.$router.push({path: route.path})
			}
		},
		menuClick(e){
			this.$router.push({path: e.key});
		},
		getParentMenu(pid){
			var menu = this.$TOOL.tree_to_list(this.$router.sc_getMenu())
			var pmenu = {}
			menu.map(item=>{
				if(item.id == pid){
					this.active = item.path
					this.openKeys.push(item.path)
					if(item.parent_id == 0){
						pmenu = item
					}else{
						pmenu = this.getParentMenu(item.parent_id)
					}
				}
			})
			return pmenu
		},
		//转换外部链接的路由
		filterUrl(map){
			var newMap = []
			map && map.forEach(item => {
				item.meta = item.meta?item.meta:{};
				//处理隐藏
				if(item.meta.hidden || item.meta.type=="button"){
					return false
				}
				//处理http
				if(item.meta.type=='iframe'){
					item.path = `/i/${item.name}`;
				}
				//递归循环
				if(item.children&&item.children.length > 0){
					item.children = this.filterUrl(item.children)
				}
				newMap.push(item)
			})
			return newMap;
		},
		//退出最大化
		exitMaximize(){
			document.getElementById('app').classList.remove('main-maximize')
		},
		//设置缓存
		async setCache(){
			// 配置数据缓存
			if(!this.$TOOL.data.get('cache_config')){
				let config = await this.$API.system.setting.list.get()
				if(config.code == 1){
					this.$TOOL.data.set('cache_config', config.data)
				}
			}
			//字典数据缓存
			let res = await this.$API.system.dictionary.alldic.get();
			if(res.code == 1){
				for(let key in res.data){
					this.$TOOL.data.set('cache_' + key, res.data[key])
				}
			}
			if(!this.$TOOL.data.get('cache_department')){
				let department = await this.$API.auth.department.list.get({is_tree: 1})
				if(department.code == 1){
					this.$TOOL.data.set('cache_department', department.data)
				}
			}
			// if(!this.$TOOL.data.get('cache_area')){
			// 	let district = await this.$API.system.area.list.get({is_tree: 1})
			// 	if(district.code == 1){
			// 		this.$TOOL.data.set('cache_area', district.data)
			// 	}
			// }
		}
	}
}
</script>

<style scoped>
</style>
