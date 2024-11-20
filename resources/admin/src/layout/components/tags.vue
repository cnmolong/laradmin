<template>
<div class="adminui-tags">
	<ul ref="tags">
		<li v-for="tag in tagList" v-bind:key="tag" :class="[isActive(tag)?'active':'',tag.meta.affix?'affix':'' ]">
			<a-dropdown :trigger="['contextmenu']">
				<router-link :to="tag.fullPath">
					<component :is="tag.meta.icon" />
					<span style="padding-left: 5px;">{{ tag.meta.title }}</span>
					<template v-if="!tag.meta.affix"><a-icon-close-outlined style="font-size: 12px; margin-left: 5px;"  @click.prevent.stop='closeSelectedTag(tag)' /></template>
				</router-link>
				<template #overlay>
					<a-menu @click="handleMenuClick($event, tag)">
						<a-menu-item key="refresh"><a-icon-reload-outlined /> 刷新</a-menu-item>
						<a-menu-divider />
						<a-menu-item key="close" v-if="!tag.meta.affix"><a-icon-close-outlined /> 关闭标签</a-menu-item>
						<a-menu-item key="closeOther"><a-icon-close-outlined /> 关闭其他标签</a-menu-item>
						<a-menu-divider />
						<a-menu-item key="maximize" v-if="false"><a-icon-share-alt-outlined /> 最大化</a-menu-item>
						<a-menu-item key="openWindow"><a-icon-share-alt-outlined /> 在新的窗口中打开</a-menu-item>
					</a-menu>
				</template>
			</a-dropdown>
		</li>
	</ul>
</div>
</template>

<script>
import { Modal } from 'ant-design-vue';
import Sortable from 'sortablejs'

export default {
	name: "tags",
	data() {
		return {
			contextMenuVisible: false,
			contextMenuItem: null,
			left: 0,
			top: 0,
			tagList: this.$store.state.viewTags.viewTags,
			tipDisplayed: false
		}
	},
	props: {},
	watch: {
		$route(e) {
			this.addViewTags(e);
			//判断标签容器是否出现滚动条
			this.$nextTick(() => {
				const tags = this.$refs.tags
				if(tags && tags.scrollWidth > tags.clientWidth){
					//确保当前标签在可视范围内
					let targetTag = tags.querySelector(".active")
					targetTag.scrollIntoView()
					//显示提示
					if(!this.tipDisplayed){
						Modal.warning({
							center: true,
							title: '提示',
							content: '当前标签数量过多，可通过鼠标滚轴滚动标签栏。关闭标签数量可减少系统性能消耗。',
							okText: '知道了'
						})
						this.tipDisplayed = true
					}

				}
			})
		},
		contextMenuVisible(value) {
			var _this = this;
			var cm = function(e){
				let sp = document.getElementById("contextmenu");
				if(sp&&!sp.contains(e.target)){
					_this.closeMenu()
				}
			}
			if (value) {
				document.body.addEventListener('click', e=>cm(e))
			}else{
				document.body.removeEventListener('click',  e=>cm(e))
			}
		}
	},
	created() {
		var menu = this.$router.sc_getMenu()
		var dashboardRoute = this.treeFind(menu, node => node.path==this.$CONFIG.DASHBOARD_URL)
		if(dashboardRoute){
			dashboardRoute.fullPath = dashboardRoute.path
			this.addViewTags(dashboardRoute)
			this.addViewTags(this.$route)
		}
	},
	mounted() {
		this.tagDrop()
		this.scrollInit()
	},
	methods: {
		handleMenuClick(e, tag){
			this.contextMenuItem = tag
			switch (e.key) {
				case 'refresh':
					this.refreshTab()
					break;
				case 'close':
					this.closeTabs()
					break;
				case 'closeOther':
					this.closeOtherTabs()
					break;
				case 'maximize':
					this.maximize()
					break;
				case 'openWindow':
					this.openWindow()
					break;
 			}
		},
		//查找树
		treeFind(tree, func){
			for (const data of tree) {
				if (func(data)) return data
				if (data.children) {
					const res = this.treeFind(data.children, func)
					if (res) return res
				}
			}
			return null
		},
		//标签拖拽排序
		tagDrop(){
			const target = this.$refs.tags
			Sortable.create(target, {
				draggable: 'li',
				animation: 300
			})
		},
		//增加tag
		addViewTags(route) {
			if(route.name && !route.meta.fullpage){
				this.$store.commit("pushViewTags",{name: route.name, path: route.path, fullPath: route.fullPath, meta: route.meta})
				this.$store.commit("pushKeepLive",route.name)
			}
		},
		//高亮tag
		isActive(route) {
			return route.fullPath === this.$route.fullPath
		},
		//关闭tag
		closeSelectedTag(tag, autoPushLatestView=true) {
			const nowTagIndex = this.tagList.findIndex(item => item.fullPath == tag.fullPath)
			this.$store.commit("removeViewTags", tag)
			this.$store.commit("removeIframeList", tag)
			this.$store.commit("removeKeepLive", tag.name)
			if (autoPushLatestView && this.isActive(tag)) {
				const leftView = this.tagList[nowTagIndex - 1]
				if (leftView) {
					this.$router.push(leftView)
				} else {
					this.$router.push('/')
				}
			}
		},
		//关闭右键菜单
		closeMenu() {
			this.contextMenuItem = null;
			this.contextMenuVisible = false
		},
		//TAB 刷新
		refreshTab(){
			var nowTag = this.contextMenuItem;
			this.contextMenuVisible = false
			//判断是否当前路由，否的话跳转
			if(this.$route.fullPath != nowTag.fullPath){
				this.$router.push({
					path: nowTag.fullPath,
					query: nowTag.query
				})
			}
			this.$store.commit("refreshIframe", nowTag)
			var _this = this;
			setTimeout(function() {
				_this.$store.commit("removeKeepLive", nowTag.name)
				_this.$store.commit("setRouteShow", false)
				_this.$nextTick(() => {
					_this.$store.commit("pushKeepLive",nowTag.name)
					_this.$store.commit("setRouteShow", true)
				})
			}, 0);
		},
		//TAB 关闭
		closeTabs(){
			var nowTag = this.contextMenuItem;
			if(!nowTag.meta.affix){
				this.closeSelectedTag(nowTag)
				this.contextMenuVisible = false
			}
		},
		//TAB 关闭其他
		closeOtherTabs(){
			var nowTag = this.contextMenuItem;
			//判断是否当前路由，否的话跳转
			if(this.$route.fullPath != nowTag.fullPath){
				this.$router.push({
					path: nowTag.fullPath,
					query: nowTag.query
				})
			}
			var tags = [...this.tagList];
			tags.forEach(tag => {
				if(tag.meta&&tag.meta.affix || nowTag.fullPath==tag.fullPath){
					return true
				}else{
					this.closeSelectedTag(tag, false)
				}
			})
		},
		//TAB 最大化
		maximize(){
			var nowTag = this.contextMenuItem;
			//判断是否当前路由，否的话跳转
			if(this.$route.fullPath != nowTag.fullPath){
				this.$router.push({
					path: nowTag.fullPath,
					query: nowTag.query
				})
			}
			document.getElementById('app').classList.add('main-maximize')
		},
		//新窗口打开
		openWindow(){
			var nowTag = this.contextMenuItem;
			var url = nowTag.href || '/';
			if(!nowTag.meta.affix){
				this.closeSelectedTag(nowTag)
			}
			window.open(url);
		},
		//横向滚动
		scrollInit(){
			const scrollDiv = this.$refs.tags;
			scrollDiv.addEventListener('mousewheel', handler, false) || scrollDiv.addEventListener("DOMMouseScroll", handler, false)
			function handler(event) {
				const detail = event.wheelDelta || event.detail;
				//火狐上滚键值-3 下滚键值3，其他内核上滚键值120 下滚键值-120
				const moveForwardStep = 1;
				const moveBackStep = -1;
				let step = 0;
				if (detail == 3 ||  detail < 0 && detail != -3) {
					step = moveForwardStep * 50;
				}else{
					step = moveBackStep * 50;
				}
				scrollDiv.scrollLeft += step;
			}
		}
	}
}
</script>

<style scoped>
.adminui-tags {height:35px;background: #fff;border-bottom: 1px solid #e6e6e6;}
.adminui-tags ul {display: flex;overflow: hidden; margin: 0; padding: 0;}
.adminui-tags li {cursor: pointer;display: inline-block;float: left;height:34px;line-height: 34px;position: relative;flex-shrink: 0;}
.adminui-tags li::after {content: " ";width:1px;height:100%;position: absolute;right:0px;background-image: linear-gradient(#fff, #e6e6e6);}
.adminui-tags li a {display: inline-block;padding:0 10px;width:100%;height:100%;color: #999;text-decoration:none;display: flex;align-items: center;}
.adminui-tags li i {margin-left:10px;border-radius: 3px;width:18px;height:18px;display: flex;align-items: center;justify-content: center;}
.adminui-tags li i:hover {background: rgba(0,0,0,.2);color: #fff;}
.adminui-tags li:hover {background: #ecf5ff;}
.adminui-tags li.active {background: #409EFF;}
.adminui-tags li.active a {color: #fff;}
.adminui-tags li.sortable-ghost {opacity: 0;}
.contextmenu {
	position: fixed;
	width: 200px;
	margin:0;
	border-radius: 0px;
	background: #fff;
	border: 1px solid #ffffff;
	box-shadow: 0 2px 12px 0 rgba(0,0,0,.1);
	z-index: 3000;
	list-style-type: none;
	padding: 10px 0;
	flex-direction: column;
}
.contextmenu hr {
	margin:5px 0;
	border: none;
	height: 1px;
	font-size: 0px;
	background-color: var(--el-border-color-light);
}
.contextmenu li {
	width: 100%;
	display: flex;
	align-items: center;
	margin:0;
	cursor: pointer;
	line-height: 30px;
	padding: 0 17px;
	color: #606266;
}
.contextmenu li i {
	font-size: 14px;
	margin-right: 10px;
}
.contextmenu li:hover {
	background-color: #ecf5ff;
	color: #66b1ff;
}
.contextmenu li.disabled {
	cursor: not-allowed;
	color: #bbb;
	background: transparent;
}

.tags-tip {padding:5px;}
.tags-tip p {margin-bottom: 10px;}

.dark .contextmenu li {color: var(--el-text-color-primary);}

</style>
