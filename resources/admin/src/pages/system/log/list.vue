<template>
<a-layout class="admin-page-main">
	<s-tool v-model="search" :searchFields="searchFields" :actions="actions" @search="upsearch" @moreSearch="moreUpsearch" @actionClick="actionClick" />
	<a-layout-content class="admin-content">
		<s-table ref="table" :apiObj="list.apiObj" :column="list.column" :params="search" @selectionChange="selectionChange">
			<template #status="{row}">
				<span v-if="row.status=='500'" style="color: #F56C6C;">{{ row.status }}</span>
				<span v-else-if="row.status!='200' && row.status!='500'" style="color: #E6A23C;">{{ row.status }}</span>
				<span v-else style="color: #409EFF;">{{ row.status }}</span>
			</template>
			<template #nickname="{ row }">
				{{ row.user?.nickname || '游客' }}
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
</template>

<script>
export default {
	props: {
		category_id: {
			type: [Number, String],
			default: 'GET'
		}
	},
	data(){
		return {
			title: '菜单',
			visiabled: false,
			search: {},
			searchFields: [
				{key: 'title', title: '名称', type: 'string', placeholder: '请输入名称'}
			],
			actions: [
				{key: 'add', icon: 'AIconPlusOutlined', text: '添加'},
			],
			list: {
				apiObj: this.$API.system.log.my,
				column: [
					{dataIndex: 'id', title: 'ID', width: 80},
					{dataIndex: 'status', title: '状态', width: 80},
					{dataIndex: 'title', title: '日志名'},
					{dataIndex: 'url', title: '请求接口', width: 220},
					{dataIndex: 'method', title: '请求方法', width: 150},
					{dataIndex: 'nickname', title: '用户', width: 150},
					{dataIndex: 'client_ip', title: '客户端IP', width: 220},
					{dataIndex: 'created_at', title: '日志时间', width: 170},
				]
			}
		}
	},
	watch: {
		category_id: {
			handler(val){
				this.search.method = val
				this.upsearch()
			},
			deep: true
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
		edit(row){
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
