<template>
<el-container>
	<el-header>
		<div class="left-panel">
			<el-input v-model="search.keyword" placeholder="关键词" style="width:150px; margin-right: 10px;" clearable />
			<el-button-group style="margin-left: 10px;">
				<el-button type="primary" icon="el-icon-search" @click="upsearch">搜索</el-button>
			</el-button-group>
		</div>
		<div class="right-panel">
			<el-button-group>
				<el-button type="danger" icon="el-icon-plus" @click="add">添加</el-button>
			</el-button-group>
		</div>
	</el-header>
	<el-main class="nopadding">
		<scTable ref="table" :apiObj="list.apiObj" :column="list.column" row-key="id" @selection-change="selectionChange" border stripe hidePagination size="small">
			<el-table-column type="selection" width="50"></el-table-column>
			<template #icon="scope">
				<component :is="scope.row.icon" style="width: 20px; height: 20px;" />
			</template>
			<template #status="scope">
				<el-tag :type="scope.row.status == 1 ? 'success' : 'danger'">{{scope.row.status == 1 ? '启用' : '禁用'}}</el-tag>
			</template>
			<el-table-column label="操作" fixed="right" align="center" width="180">
				<template #default="scope">
					<el-button-group>
						<el-button type="warning" size="small" @click="$router.push({name: 'cms.field', query: {model_id: scope.row.id}})">字段</el-button>
						<el-button type="primary" size="small" @click="table_edit(scope.row, scope.$index)">编辑</el-button>
						<el-popconfirm title="确定删除吗？" @confirm="table_del(scope.row, scope.$index)">
							<template #reference>
								<el-button type="danger" size="small">删除</el-button>
							</template>
						</el-popconfirm>
					</el-button-group>
				</template>
			</el-table-column>
		</scTable>
	</el-main>
	<save-box v-if="dialog.save" ref="saveBox" @success="upsearch" @closed="dialog.save=false"></save-box>
</el-container>
</template>

<script>
import saveBox from './save.vue'

export default{
	name: 'cms.model',
	components:{
		saveBox,
	},
	data(){
		return {
			dialog: {search: false, import: false, print: false},

			list: {
				apiObj: this.$API.cms.model.list,
				column: [
					{prop: 'title', label: '标题'},
					{prop: 'name', label: '标识'},
					{prop: 'icon', label: '图标', width: 50},
					{prop: 'sort', label: '排序', width: 80},
					{prop: 'status', label: '状态', width: 80},
					{prop: 'created_at', label: '创建时间', width: 140},
					{prop: 'updated_at', label: '更新时间', width: 140},
				],
			},
			selection: [],
			search: {},
		}
	},
	created(){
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
		},
		batch_del(){

		},
		table_show(row){
			this.dialog.detail = true
			this.$nextTick(() => {
				this.$refs.detailBox.open().setData(row)
			})
		},
		add(){
			this.dialog.save = true
			this.$nextTick(() => {
				this.$refs.saveBox.open().setData({})
			})
		},
		table_edit(row){
			this.dialog.save = true
			this.$nextTick(() => {
				this.$refs.saveBox.open('edit').setData(row)
			})
		},
		async table_del(row){
			var reqData = {id: row.id}
			var res = await this.$API.cms.model.delete.post(reqData);
			if(res.code == 1){
				//这里选择刷新整个表格 OR 插入/编辑现有表格数据
				this.upsearch()
				this.$store.commit('UPDATA_MENU')
				this.$message.success("删除成功")
			}else{
				this.$message.error(res.message)
			}
		}
	}
}
</script>
