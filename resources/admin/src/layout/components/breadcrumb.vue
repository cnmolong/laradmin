<template>
<a-breadcrumb style="margin-left: 0;">
	<template v-for="item in breadList" :key="item.title" >
		<a-breadcrumb-item v-if="item.path!='/' &&  !item.meta.hiddenBreadcrumb" :key="item.meta.title"> <component :is="item.meta.icon" /><span>{{item.meta.title}}</span></a-breadcrumb-item>
	</template>
</a-breadcrumb>
</template>

<script>
export default {
	name: 'breadcrumb',
	data(){
		return {
			breadList: []
		}
	},
	created(){
		this.getBreadcrumb();
	},
	watch: {
		$route() {
			this.getBreadcrumb();
		}
	},
	methods:{
		getBreadcrumb(){
			this.breadList = []
			var menu = this.$router.sc_getMenu()
			this.getParentId(this.$TOOL.tree_to_list(menu), this.$route.meta.parent_id)
			this.breadList.push(this.$route)
		},
		getParentId(menuList, id){
			menuList.map(item => {
				if(item.id == id){
					this.breadList.push(item)
					if(item.parent_id != 0){
						this.getParentId(menuList, item.parent_id)
					}
				}
			})
		}
	}
}
</script>

<style scoped>
.ant-breadcrumb {margin-left: 15px;}
.el-breadcrumb .el-breadcrumb__inner .icon {font-size: 14px;margin-right: 5px;float: left;}
.breadcrumb-enter-active,.breadcrumb-leave-active {transition: all 0.3s;}
.breadcrumb-enter-from,.breadcrumb-leave-active {opacity: 0;transform: translateX(20px);}
.breadcrumb-leave-active {position: absolute;}
</style>
