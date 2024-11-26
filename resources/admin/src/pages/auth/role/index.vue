<template>
<a-layout class="admin-page-main">
	<sent-tool v-model="search" :searchFields="searchFields" :actions="actions" @search="upsearch" @moreSearch="moreUpsearch" @actionClick="actionClick" />
	<a-layout-content class="admin-content">
		<sent-table ref="table" :apiObj="list.apiObj" :column="list.column" :params="search" @selectionChange="selectionChange">
			<template #title="{row}">
				<component :is="row.icon" />
				{{ row.title }}
			</template>
			<template #status="{row}">
				<a-tag :color="row.status == 1 ? 'green' : 'red'">{{ row.status == 1 ? '启用' : '禁用' }}</a-tag>
			</template>
			<template #operation="{row}">
				<a-space>
					<a-typography-link  @click="table_show(row)">查看</a-typography-link>
					<a-typography-link  @click="audit(row)">授权</a-typography-link>
					<a-typography-link  @click="edit(row)">编辑</a-typography-link>
					<a-popconfirm title="您确定要删除？" @confirm="table_delete(row)">
						<a-typography-link type="danger">删除</a-typography-link>
					</a-popconfirm>
				</a-space>
			</template>
		</sent-table>
	</a-layout-content>
</a-layout>
<save ref="saveBox" v-if="dialog.save" @success="upsearch" @closed="dialog.save=false" />
<audit ref="auditBox" v-if="dialog.audit" @success="upsearch" @closed="dialog.audit=false" />
</template>

<script>
import save from './save.vue'
import audit from './audit.vue'

export default {
	name: 'cms.model',
	components: { save, audit },
	data(){
		return {
			dialog: {search: false, audit: false, save: false},
			list: {
				apiObj: this.$API.auth.role.list,
				column: [
					{dataIndex: 'id', title: 'ID', width: 80},
					{dataIndex: 'title', title: '角色名称'},
					{dataIndex: 'name', title: '别名', width: 100},
					{dataIndex: 'status', title: '状态', width: 80},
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
		audit(item){
			this.dialog.audit = true
			this.$nextTick(() => {
				this.$refs.auditBox.open().setData(item)
			})
		},
		table_show(item){
			this.dialog.save = true
			this.$nextTick(() => {
				this.$refs.saveBox.open('show').setData(item)
			})
		},
		async table_delete(item){
			let res = await this.$API.auth.role.delete.post({id: item.id});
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
