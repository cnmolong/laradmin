<template>
<a-layout class="admin-page-main">
	<s-tool v-model="search" :searchFields="searchFields" :actions="actions" @search="upsearch" @moreSearch="moreUpsearch" @actionClick="actionClick" />
	<a-layout-content class="admin-content">
		<s-table ref="table" :apiObj="list.apiObj" :column="list.column" :params="search" @selectionChange="selectionChange">
			<template #status="{row}">
				<a-tag :color="row.status == 1 ? 'green' : 'red'">{{ row.status == 1 ? '启用' : '禁用' }}</a-tag>
			</template>
			<template #operation="{row}">
				<a-space>
					<a-typography-link  @click="table_show(row)">查看</a-typography-link>
					<a-typography-link  @click="client_menu(row)">菜单</a-typography-link>
					<a-typography-link  @click="edit(row)">编辑</a-typography-link>
					<a-popconfirm title="您确定要删除？" @confirm="table_delete(row)">
						<a-typography-link type="danger">删除</a-typography-link>
					</a-popconfirm>
				</a-space>
			</template>
		</s-table>
	</a-layout-content>
</a-layout>
<save ref="saveBox" v-if="dialog.save" @success="upsearch" @closed="dialog.save=false" />
<menus ref="menuBox" v-if="dialog.menu" @closed="dialog.menu=false" />
</template>

<script>
import save from './save.vue'
import menus from './menu.vue'

export default {
	name: 'system.client',
	components: { save, menus },
	data(){
		return {
			dialog: {search: false, push: false, save: false},
			list: {
				apiObj: this.$API.system.client.list,
				column: [
					{dataIndex: 'id', title: 'ID', width: 80},
					{dataIndex: 'title', title: '名称'},
					{dataIndex: 'app_id', title: '客户端ID', width: 180},
					{dataIndex: 'secret', title: '客户端secret', width: 260},
					{dataIndex: 'created_at', title: '添加时间', width: 160},
					{dataIndex: 'updated_at', title: '更新时间', width: 160},
					{dataIndex: 'operation', title: '操作', width: 160, fixed: 'right'}
				],
			},
			searchFields: [
				{title: '标题', key: 'title', type: 'string'},
			],
			actions: {
				add: {title: '', icon: 'a-icon-plus-outlined', type: 'primary'},
			},
			selection: [],
			search: {},
		}
	},
	mounted(){
	},
	methods:{
		upsearch(){
			this.$refs.table.reload(this.search);
		},
		moreUpsearch(search){
			this.search = search;
			this.upsearch();
		},
		moreSearch(){
			this.dialog.search = true
			this.$nextTick(() => {
				this.$refs.searchBox.open().setData(this.search)
			})
		},
		//表格选择后回调事件
		selectionChange(selection){
			this.selection = selection;
			console.log(selection)
		},
		edit(item){
			this.dialog.save = true
			this.$nextTick(() => {
				this.$refs.saveBox.open('edit').setData(item)
			})
		},
		table_show(item){
			this.dialog.save = true
			this.$nextTick(() => {
				this.$refs.saveBox.open('show').setData(item)
			})
		},
		client_menu(item){
			this.dialog.menu = true
			this.$nextTick(() => {
				this.$refs.menuBox.open().setData(item)
			})
		},
		async table_delete(item){
			let res = await this.$API.system.client.delete.post({id: item.id});
			if(res.code == 1){
				//这里选择刷新整个表格 OR 插入/编辑现有表格数据
				this.upsearch()
				this.$message.success("删除成功")
			}else{
				this.$message.error(res.message)
			}
		},
		actionClick(item, type){
			switch(type){
				case 'add':
					this.dialog.save = true
					this.$nextTick(() => {
						this.$refs.saveBox.open('add').setData({})
					})
					break;
				default:
					break;
			}
		}
	}
}
</script>

<style scoped>
</style>
