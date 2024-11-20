<template>
<div>
	<a-tree-select v-bind="$attrs" :tree-data="treeData" :fieldNames="defaultProps" showCheckedStrategy="SHOW_ALL" :treeDefaultExpandAll="true" :treeLine="true" :filterTreeNode="true" :treeNodeFilterProp="defaultProps.label" :showSearch="true" allowClear />
</div>
</template>

<script>
import config from '@/config/select.js'

export default {
	props: {
		apiObj: { type: Object, default: () => {} },
		props: { type: Object, default: () => {} },
		params: { type: Object, default: () => {} },
		hasTop: { type: Boolean, default: false }
	},
	data(){
		return {
			treeData: [],
			defaultProps: {label: config.props.label, value: config.props.value}
		}
	},
	mounted(){
		this.defaultProps = Object.assign(this.defaultProps, this.props);
		this.$nextTick(() => {
			this.getData()
		})
	},
	methods:{
		async getData(){
			let data = {}
			data[this.defaultProps.label] = '顶级'
			data[this.defaultProps.value] = 0
			let params = Object.assign({is_tree: 1}, this.params)
			let res = await this.apiObj.get(params)
			if(res.code == 1){
				this.treeData = this.hasTop ? [data, ...res.data] : res.data
			}else{
				this.treeData = this.hasTop ? [data] : []
			}
		},
	}
}
</script>

<style scoped>
</style>
