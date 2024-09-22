<template>
<el-container>
	<el-header>
		<div class="left-panel">
			<el-input v-model="search.keyword" placeholder="关键词" style="width:150px; margin-right: 10px;" clearable />
			<el-tree-select v-model="search.category_id" :data="categoryList" check-strictly :render-after-expand="false" :props="{label: 'title', value: 'id', children: 'children'}" clearable style="width: 240px" />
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
		<scTable ref="table" :apiObj="list.apiObj" :column="list.column" row-key="id" :params="search" @selection-change="selectionChange" border stripe hidePagination size="small">
			<el-table-column type="selection" width="50"></el-table-column>
			<template #icon="scope">
				<component :is="scope.row.icon" style="width: 20px; height: 20px;" />
			</template>
			<template #status="scope">
				<el-tag :type="scope.row.status == 1 ? 'success' : 'danger'">{{scope.row.status == 1 ? '启用' : '禁用'}}</el-tag>
			</template>
			<el-table-column label="操作" fixed="right" align="center" width="140">
				<template #default="scope">
					<el-button-group>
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
	<save v-if="dialog.save" ref="saveBox" :fields="fieldList" :category="categoryList" :model="search.model" @success="upsearch" @closed="dialog.save=false" />
</el-container>
</template>

<script>
import useTabs from '@/utils/useTabs'
import save from './save.vue'

export default {
	name: 'cms.content',
	components: {
		save
	},
	data() {
		return {
			dialog: {save: false},
			model: '',
			list: {
				apiObj: this.$API.cms.content.list,
				column: []
			},
			fieldList: [],
			categoryList: [],
			search: {}
		}
	},
	created() {
		this.name = 'cms.' + this.$route.path.split('/').pop()
		this.model = this.$route.path.split('/').pop()
		if(this.model == 'content'){
			useTabs.close()
		}
		this.search.model = this.model
		this.getCategoryList()
		this.$nextTick(() => {
			this.getFieldSetting()
		})
	},
	methods: {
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
			var reqData = {id: row.id, model: this.search.model}
			var res = await this.$API.cms.content.delete.post(reqData);
			if(res.code == 1){
				//这里选择刷新整个表格 OR 插入/编辑现有表格数据
				this.upsearch()
				this.$message.success("删除成功")
			}else{
				this.$message.error(res.message)
			}
		},
		async getCategoryList(){
			let res = await this.$API.cms.category.list.get({is_tree: 1, model: this.search.model})
			if(res.code == 1){
				this.categoryList = res.data.map((item) => {
					return item
				})
			}else{
				this.$message.error(res.message)
			}
		},
		async getFieldSetting(){
			var res = await this.$API.cms.field.setting.get({model: this.search.model});
			if(res.code == 1){
				this.list.column.push({prop: 'id', label: 'ID', width: 80})
				this.fieldList = res.data
				res.data.map((item, index) => {
					if(item.list_show){
						this.list.column.push({
							label: item.title,
							prop: item.name
						})
					}
				})
				this.$nextTick(() => {
					this.list.column.push({prop: 'created_at', label: '创建时间', width: 150})
					this.list.column.push({prop: 'updated_at', label: '更新时间', width: 150})
				})
			}else{
				this.$message.error(res.message)
			}
		}
	}
}
</script>
