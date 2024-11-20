<template>
<a-layout :style="{height: '100%'}">
	<a-layout-sider :style="{backgroundColor: '#ffffff', borderRight: '1px solid #efefef'}">
		<a-layout-header :style="{backgroundColor: '#ffffff', borderBottom: '1px solid #efefef', padding: '0 10px', height: '50px', lineHeight: 'normal', display: 'flex', alignItems: 'center'}">
			<a-input placeholder="输入关键字进行过滤" v-model:value="groupFilterText"/>
		</a-layout-header>
		<a-layout-content :style="{padding: '10px'}">
			<a-tree ref="group" :tree-data="group" @select="groupClick" :fieldNames="{children:'children', title:'title', key:'id'}" :show-line="true"></a-tree>
		</a-layout-content>
	</a-layout-sider>
	<a-layout class="admin-page-main">
		<sent-tool v-model="search" :searchFields="searchFields" :actions="actions" @search="upsearch" @moreSearch="moreUpsearch" @actionClick="actionClick" />
		<a-layout-content class="admin-content">
			<sent-table ref="table" :apiObj="list.apiObj" :column="list.column" :params="search" @selectionChange="selectionChange">
				<template #department="{ row }">
					{{ row.department?.title }}
				</template>
				<template #role="{ row }">
					<a-tag v-for="item in row.roles" :key="item.id">{{item.title}}</a-tag>
				</template>
				<template #status="{ row }">
					<a-tag color="green" v-if="row.status == 1">正常</a-tag>
					<a-tag color="red" v-else>禁用</a-tag>
				</template>
				<template #operation="{ row }">
					<a-space>
						<a-typography-link  @click="edit(row)">编辑</a-typography-link>
						<a-popconfirm title="您确定要删除？" @confirm="table_delete(row)">
							<a-typography-link type="danger">删除</a-typography-link>
						</a-popconfirm>
					</a-space>
				</template>
			</sent-table>
		</a-layout-content>
	</a-layout>
</a-layout>
</template>

<script>
import save from './save'

export default {
	name: 'auth.user',
	components: { save },
	data(){
		return {
			list: {
				apiObj: this.$API.auth.users.list,
				column: [
					{dataIndex: 'uid', title: 'UID', width: 80},
					{dataIndex: 'username', title: '账户名', width: 100},
					{dataIndex: 'email', title: '邮箱', width: 160},
					{dataIndex: 'mobile', title: '手机号', width: 120},
					{dataIndex: 'role', title: '角色', width: 160},
					{dataIndex: 'department', title: '部门', width: 160},
					{dataIndex: 'status', title: '状态', width: 80},
					{dataIndex: 'created_at', title: '创建时间', width: 160},
					{dataIndex: 'updated_at', title: '更新时间', width: 160},
					{dataIndex: 'operation', title: '操作', width: 100, fixed: 'right'}
				]
			},
			searchFields: [
				{title: '用户名', key: 'username', type: 'string'},
				{title: '邮箱', key: 'email', type: 'string'},
				{title: '手机号', key: 'mobile', type: 'string'},
			],
			actions: {
				add: {title: '', icon: 'a-icon-plus-outlined', type: 'primary'},
			},
			search: {},
			group: [],
			groupFilterText: ''
		}
	},
	watch:{
		groupFilterText(val){
			this.$refs.group.filter(val);
		}
	},
	mounted(){
		this.getGroup()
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
		},
		//加载树数据
		async getGroup(){
			this.showGrouploading = true;
			var res = await this.$API.auth.department.list.get({is_tree: 1});
			this.showGrouploading = false;
			var allNode ={id: '', title: '所有'}
			res.data.unshift(allNode);
			this.group = res.data;
		},
		//树过滤
		groupFilterNode(value, data){
			if (!value) return true;
			return data.label.indexOf(value) !== -1;
		},
		//树点击事件
		groupClick(data){
			var params = {}
			if (data[0]){
				params = {
					department_id: data[0]
				}
			}
			this.$refs.table.reload(params)
		},
	}
}
</script>

<style scoped>
</style>
