<template>
<a-layout>
	<a-table ref="scTable" v-bind="$attrs" class="ant-table-striped"
		:size="config.size"
		:dataSource="tableData"
		:pagination="false"
		:loading="loading"
		:rowKey="rowKey"
		:row-selection="rowSelection"
		:summaryMethod="summaryMethod"
		:customColumnShow="customColumnShow"
		:summary="summary"
		:bordered="config.border"
		:stripe="config.stripe"
		:scroll="{ scrollToFirstRowOnChange: true, x: '100%', y: _table_height }"
		:row-class-name="(record, index) => {
			if(config.stripe){
				return index % 2 === 1 ? 'table-striped' : null
			}
		}"
	>
		<template v-for="(item, index) in userColumn" :key="index">
			<a-table-column v-if="!item.hide" :title="item.title" :dataIndex="item.dataIndex" :width="item.width" :fixed="item.fixed">
				<template #default="{ record }">
					<slot :name="item.dataIndex" :row="record">{{ record[item.dataIndex] }}</slot>
				</template>
			</a-table-column>
		</template>
		<slot></slot>
		<template #footer v-if="!hidePagination || !hideDo">
			<a-flex horizontal gap="middle" align="center" justify="space-between">
				<template v-if="!hidePagination">
				<a-pagination
					size="small"
					v-model:current="currentPage"
					v-model:pageSize="scPageSize"
					:total="total"
					:pageSizeOptions="paginationConfig.pageSizeOptions"
					:showSizeChanger="paginationConfig.showSizeChanger"
					:showTotal="paginationConfig.showTotal"
					:showQuickJumper="paginationConfig.showQuickJumper"
					@change="paginationChange"
					@showSizeChange="pageSizeChange"
				/>
				</template>
				<template v-else><div></div></template>

				<template v-if="!hideDo">
					<a-space>
						<div @click="refresh"><a-icon-sync-outlined /></div>
						<a-popover placement="topRight" arrow>
							<a-icon-control-outlined />
							<template #content>
								<a-form>
									<a-form-item label="表格尺寸">
										<a-radio-group v-model:value="config.size">
											<a-radio-button value="small">小</a-radio-button>
											<a-radio-button value="middle">中</a-radio-button>
											<a-radio-button value="large">大</a-radio-button>
										</a-radio-group>
									</a-form-item>
									<a-form-item label="表格样式">
										<a-checkbox v-model:checked="config.border">边框</a-checkbox>
										<a-checkbox v-model:checked="config.stripe">斑马纹</a-checkbox>
									</a-form-item>
								</a-form>
							</template>
						</a-popover>
						<a-popover placement="topRight" arrow>
							<a-icon-setting-outlined />
							<template #content>
								dd
							</template>
						</a-popover>
					</a-space>
				</template>
			</a-flex>
		</template>
	</a-table>
</a-layout>
</template>

<script>
import config from '@/config/table'

export default {
	name: 'scTable',
	props: {
		tableName: { type: String, default: "" },
		apiObj: { type: Object, default: () => {} },
		params: { type: Object, default: () => ({}) },
		data: { type: Object, default: () => {} },
		height: { type: [String,Number], default: "100%" },
		size: { type: String, default: "small" },
		border: { type: Boolean, default: true },
		stripe: { type: Boolean, default: false },
		pageSize: { type: Number, default: config.pageSize },
		pageSizes: { type: Array, default: config.pageSizes },
		rowKey: { type: String, default: "" },
		summaryMethod: { type: Function, default: null },
		column: { type: Object, default: () => {} },
		remoteSort: { type: Boolean, default: false },
		remoteFilter: { type: Boolean, default: false },
		remoteSummary: { type: Boolean, default: false },
		hidePagination: { type: Boolean, default: false },
		hideDo: { type: Boolean, default: false },
		hideRefresh: { type: Boolean, default: false },
		hideSetting: { type: Boolean, default: false },
		paginationConfig: { type: Object, default: config.paginationConfig },
	},
	data(){
		return {
			scPageSize: this.pageSize,
			isActivat: true,
			emptyText: "暂无数据",
			toggleIndex: 0,
			tableData: [],
			total: 0,
			currentPage: 1,
			prop: null,
			order: null,
			loading: false,
			tableHeight:'100%',
			tableParams: this.params,
			userColumn: [],
			customColumnShow: false,
			summary: {},
			config: {
				size: this.size,
				border: this.border,
				stripe: this.stripe
			},
			rowSelection: {

			}
		}
	},
	computed: {
		_height() {
			return Number(this.height)?Number(this.height)+'px':this.height
		},
		_table_height() {
			let height = "calc(100vh - 295px)"
			switch (config.size){
				case 'small':
					height = "calc(100vh - 295px)"
					break
				case 'middle':
					height = "calc(100vh - 325px)"
					break
				case 'large':
					height = "calc(100vh - 355px)"
					break
				default:
					height = "calc(100vh - 295px)"
					break
			}
			return this.hidePagination && this.hideDo ? "100%" : height
		}
	},
	watch: {
		//监听从props里拿到值了
		data(){
			this.tableData = this.data;
			this.total = this.tableData.length;
		},
		apiObj(){
			this.tableParams = this.params;
			this.refresh();
		},
		column(){
			this.userColumn=this.column;
		}
	},
	mounted() {
		//判断是否开启自定义列
		if(this.column){
			this.getCustomColumn()
		}else{
			this.userColumn = this.column
		}
		//判断是否静态数据
		if(this.apiObj){
			this.getData();
		}else if(this.data){
			this.tableData = this.data;
			this.total = this.tableData.length
		}
	},
	methods:{
		//获取列
		async getCustomColumn(){
			const userColumn = await config.columnSettingGet(this.tableName, this.column)
			this.userColumn = userColumn
		},
		//获取数据
		async getData(){
			this.tableData = []
			this.loading = true;
			var reqData = {
				[config.request.page]: this.currentPage,
				[config.request.pageSize]: this.scPageSize,
				[config.request.prop]: this.prop,
				[config.request.order]: this.order
			}
			if(this.hidePagination){
				delete reqData[config.request.page]
				delete reqData[config.request.pageSize]
			}
			Object.assign(reqData, this.tableParams)

			try {
				var res = await this.apiObj.get(reqData);
			}catch(error){
				this.loading = false;
				this.emptyText = error.statusText;
				return false;
			}

			try {
				var response = config.parseData(res);
			}catch(error){
				this.loading = false;
				this.emptyText = "数据格式错误";
				return false;
			}

			if(response.code != config.successCode){
				this.loading = false;
				this.emptyText = response.msg;
			}else{
				this.emptyText = "暂无数据";
				if(this.hidePagination){
					this.tableData = response.data || [];
				}else{
					this.tableData = response.rows || [];
				}
				this.total = response.total || 0;
				this.summary = response.summary || {};
				this.loading = false;
			}
			// this.$refs.scTable.setScrollTop(0)
			this.$emit('dataChange', res, this.tableData)
		},
		//分页点击
		paginationChange(page, pageSize){
			this.currentPage = page || 1
			this.scPageSize = pageSize
			this.getData();
		},
		//条数变化
		pageSizeChange(current, size){
			this.scPageSize = size
			this.getData();
		},
		//刷新数据
		refresh(){
			this.getData();
		},
		//更新数据 合并上一次params
		upData(params, page=1){
			this.currentPage = page;
			Object.assign(this.tableParams, params || {})
			this.getData()
		},
		//重载数据 替换params
		reload(params, page=1){
			this.currentPage = page;
			this.tableParams = params || {}
			this.getData()
		},
		//自定义变化事件
		columnSettingChange(userColumn){
			this.userColumn = userColumn;
			this.toggleIndex += 1;
		},
		//自定义列保存
		async columnSettingSave(userColumn){
			this.$refs.columnSetting.isSave = true
			try {
				await config.columnSettingSave(this.tableName, userColumn)
			}catch(error){
				this.$message.error('保存失败')
				this.$refs.columnSetting.isSave = false
			}
			this.$message.success('保存成功')
			this.$refs.columnSetting.isSave = false
		},
		//自定义列重置
		async columnSettingBack(){
			this.$refs.columnSetting.isSave = true
			try {
				const column = await config.columnSettingReset(this.tableName, this.column)
				this.userColumn = column
				this.$refs.columnSetting.usercolumn = JSON.parse(JSON.stringify(this.userColumn||[]))
			}catch(error){
				this.$message.error('重置失败')
				this.$refs.columnSetting.isSave = false
			}
			this.$refs.columnSetting.isSave = false
		},
		//排序事件
		sortChange(obj){
			if(!this.remoteSort){
				return false
			}
			if(obj.column && obj.prop){
				this.prop = obj.prop
				this.order = obj.order
			}else{
				this.prop = null
				this.order = null
			}
			this.getData()
		},
		//本地过滤
		filterHandler(value, row, column){
			const property = column.property;
			return row[property] === value;
		},
		//过滤事件
		filterChange(filters){
			if(!this.remoteFilter){
				return false
			}
			Object.keys(filters).forEach(key => {
				filters[key] = filters[key].join(',')
			})
			this.upData(filters)
		},
		//远程合计行处理
		remoteSummaryMethod(param){
			const {columns} = param
			const sums = []
			columns.forEach((column, index) => {
				if(index === 0) {
					sums[index] = '合计'
					return
				}
				const values =  this.summary[column.property]
				if(values){
					sums[index] = values
				}else{
					sums[index] = ''
				}
			})
			return sums
		},
		configSizeChange(){
			this.$refs.scTable.doLayout()
		},
		//插入行 unshiftRow
		unshiftRow(row){
			this.tableData.unshift(row)
		},
		//插入行 pushRow
		pushRow(row){
			this.tableData.push(row)
		},
		//根据key覆盖数据
		updateKey(row, rowKey=this.rowKey){
			this.tableData.filter(item => item[rowKey]===row[rowKey] ).forEach(item => {
				Object.assign(item, row)
			})
		},
		//根据index覆盖数据
		updateIndex(row, index){
			Object.assign(this.tableData[index], row)
		},
		//根据index删除
		removeIndex(index){
			this.tableData.splice(index, 1)
		},
		//根据index批量删除
		removeIndexes(indexes=[]){
			indexes.forEach(index => {
				this.tableData.splice(index, 1)
			})
		},
		//根据key删除
		removeKey(key, rowKey=this.rowKey){
			this.tableData.splice(this.tableData.findIndex(item => item[rowKey]===key), 1)
		},
		//根据keys批量删除
		removeKeys(keys=[], rowKey=this.rowKey){
			keys.forEach(key => {
				this.tableData.splice(this.tableData.findIndex(item => item[rowKey]===key), 1)
			})
		},
		//原生方法转发
		clearSelection(){
			this.$refs.scTable.clearSelection()
		},
		toggleRowSelection(row, selected){
			this.$refs.scTable.toggleRowSelection(row, selected)
		},
		toggleAllSelection(){
			this.$refs.scTable.toggleAllSelection()
		},
		toggleRowExpansion(row, expanded){
			this.$refs.scTable.toggleRowExpansion(row, expanded)
		},
		setCurrentRow(row){
			this.$refs.scTable.setCurrentRow(row)
		},
		clearSort(){
			this.$refs.scTable.clearSort()
		},
		clearFilter(columnKey){
			this.$refs.scTable.clearFilter(columnKey)
		},
		doLayout(){
			this.$refs.scTable.doLayout()
		},
		sort(prop, order){
			this.$refs.scTable.sort(prop, order)
		}
	}
}
</script>

<style scoped>
[data-doc-theme='light'] .ant-table-striped :deep(.table-striped) td {
  background-color: #fafafa;
}
[data-doc-theme='dark'] .ant-table-striped :deep(.table-striped) td {
  background-color: rgb(29, 29, 29);
}
</style>
