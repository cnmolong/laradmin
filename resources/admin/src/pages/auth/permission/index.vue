<template>
<a-layout :style="{height: '100%'}">
	<a-layout-sider :style="{backgroundColor: '#ffffff', borderRight: '1px solid #efefef'}">
		<a-layout-header :style="{backgroundColor: '#ffffff', borderBottom: '1px solid #efefef', padding: '0 10px', height: '50px', lineHeight: 'normal', display: 'flex', alignItems: 'center'}">
			<a-input placeholder="关键字进行过滤" v-model:value="menuFilterText"/>
			<a-button type="primary" @click="add()" style="margin-left: 10px;"><AIconPlusOutlined /></a-button>
		</a-layout-header>
		<a-layout-content :style="{padding: '10px'}">
			<a-tree ref="menu" :tree-data="menuList" @select="menuClick" :fieldNames="{children:'children', title:'title', key:'id'}" :blockNode="true">
				<template #title="node">
					<a-dropdown :trigger="['contextmenu']">
						<span><component :is="node.icon ? node.icon : 'a-icon-file-outlined'" /> {{ node.title }}</span>
						<template #overlay>
							<a-menu @click="({ key: menuKey }) => onContextMenuClick(node, menuKey)">
								<a-menu-item key="add">添加子菜单</a-menu-item>
								<a-menu-item key="delete">删除菜单</a-menu-item>
							</a-menu>
						</template>
					</a-dropdown>
				</template>
			</a-tree>
		</a-layout-content>
	</a-layout-sider>
	<a-layout class="admin-page-main">
		<a-layout-content>
			<save ref="save" :menu="menuList"></save>
		</a-layout-content>
	</a-layout>
</a-layout>
</template>

<script>
import save from './save'
import { Modal } from 'ant-design-vue';

export default {
	name: "auth.permission",
	components: {
		save
	},
	data(){
		return {
			menuloading: false,
			menuList: [],
			menuProps: {
				label: (data)=>{
					return data.title
				}
			},
			menuFilterText: ""
		}
	},
	watch: {
		menuFilterText(val){
			this.$refs.menu.filter(val);
		}
	},
	mounted() {
		this.getMenu();
	},
	methods: {
		//加载树数据
		async getMenu(){
			this.menuloading = true
			var res = await this.$API.auth.menu.list.get({is_tree: 1});
			if(res.code == 1){
				this.menuloading = false
				this.menuList = res.data;
			}
		},
		//树点击
		menuClick(key, e){
			let data = e.node
			var pid = data.parent_id ? 0 : data.parent_id;
			this.$refs.save.setData(data, pid)
		},
		//树过滤
		menuFilterNode(value, data){
			if (!value) return true;
			var targetText = data.title;
			return targetText.indexOf(value) !== -1;
		},
		//树拖拽
		nodeDrop(draggingNode, dropNode, dropType){
			if(dropType == 'before'){

			}else if(dropType == 'after'){

			}else if(dropType == 'inner'){

			}
		},
		//增加
		async add(node){
			var newMenuData = {
				parent_id: node ? node.id : 0,
				name: node.name+'.new',
				path: node.path+"/new",
				component: "",
				title: "新菜单",
				type: "menu",
				sort: 0
			}
			this.menuloading = true
			var res = await this.$API.auth.menu.add.post(newMenuData)
			this.menuloading = false
			newMenuData.id = res.data.id

			this.getMenu()
			this.$refs.save.setData(newMenuData)
		},
		//删除菜单
		async delMenu(node){
			var item = node.id
			Modal.confirm({
				title: '删除菜单',
				content: '删除菜单后，将无法恢复，请谨慎操作！',
				okText: '删除',
				cancelText: '取消',
				onOk: async () => {
					this.menuloading = true
					var res = await this.$API.auth.menu.delete.post({id: item})
					this.menuloading = false

					if(res.code == 1){
						this.getMenu()
						var node = this.$refs.menu.getNode(item)
						if(node.isCurrent){
							this.$refs.save.setData({})
						}
					}else{
						this.$message.warning(res.message)
					}
				}
			})
		},
		onContextMenuClick(node, menuKey){
			switch(menuKey){
				case 'add':
					this.add(node)
					break;
				case 'delete':
					this.delMenu(node)
					break;
			}
		}
	}
}
</script>

<style scoped>
</style>
