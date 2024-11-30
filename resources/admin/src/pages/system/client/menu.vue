<template>
<a-drawer v-model:open="visiabled" :title="title" width="80%" @close="$emit('closed')">
	<a-layout class="admin-page-main">
		<s-tool v-model="search" :searchFields="searchFields" :actions="actions" @search="upsearch" @moreSearch="moreUpsearch" @actionClick="actionClick" />
		<a-layout-content class="admin-content">
			<s-table ref="table" :apiObj="list.apiObj" :column="list.column" :params="search" @selectionChange="selectionChange" hidePagination>
				<template #status="{row}">
					<a-tag :color="row.status == 1 ? 'green' : 'red'">{{ row.status == 1 ? '启用' : '禁用' }}</a-tag>
				</template>
				<template #operation="{row}">
					<a-space>
						<a-typography-link  @click="edit(row)">编辑</a-typography-link>
						<a-popconfirm title="您确定要删除？" @confirm="table_delete(row)">
							<a-typography-link type="danger">删除</a-typography-link>
						</a-popconfirm>
					</a-space>
				</template>
			</s-table>
		</a-layout-content>
	</a-layout>
</a-drawer>
<save v-if="dialog.save" ref="saveBox" @success="upsearch" @closed="dialog.save=false" />
</template>

<script>
import save from './menuform'

export default {
	emits: ['success', 'closed'],
	components: {save},
	data(){
		return {
			title: '菜单',
			visiabled: false,
			dialog: {save: false},
			search: {is_tree: true},
			searchFields: [
				{key: 'title', title: '名称', type: 'string', placeholder: '请输入名称'},
				{key: 'status', title: '状态', type: 'select', placeholder: '请选择状态', options: [
					{value: 1, label: '启用'},
					{value: 0, label: '禁用'}
				]},
				{key: 'position', title: '菜单位置', type: 'sSelect', dic: 'client_menu_position', placeholder: '请输入路由'}
			],
			actions: {
				add: {title: '', icon: 'a-icon-plus-outlined', type: 'primary'},
			},
			list: {
				apiObj: this.$API.system.client.menu.list,
				column: [
					{title: 'ID', dataIndex: 'id', width: 80, align: 'center'},
					{title: '名称', dataIndex: 'title', width: 200, align: 'center'},
					{title: '路由', dataIndex: 'route', width: 160, align: 'center'},
					{title: '图标', dataIndex: 'icon', width: 100, align: 'center'},
					{title: '排序', dataIndex: 'sort', width: 80, align: 'center'},
					{title: '状态', dataIndex: 'status', width: 100, align: 'center'},
					{title: '创建时间', dataIndex: 'created_at', width: 160, align: 'center'},
					{title: '更新时间', dataIndex: 'updated_at', width: 160, align: 'center'},
					{title: '操作', dataIndex: 'operation', width: 90, align: 'center', fixed: 'right'}
				]
			},
			client: {}
		}
	},
	mounted(){
	},
	methods:{
		open(){
			this.visiabled = true
			return this;
		},
		setData(data){
			this.client = data
			this.title = data.title+'菜单'
		},
		upsearch(){
			this.$refs.table.reload(this.search);
		},
		moreUpsearch(search){
			this.search = search;
			this.upsearch();
		},
		selectionChange(selection){},
		edit(item){
			this.dialog.save = true
			this.$nextTick(() => {
				this.$refs.saveBox.open('edit').setData(item)
			})
		},
		async table_delete(item){
			let res = await this.$API.system.client.menu.delete.post({id: item.id});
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
						this.$refs.saveBox.open('add').setData({client_id: this.client.id})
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
