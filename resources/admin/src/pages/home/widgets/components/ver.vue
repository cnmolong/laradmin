<template>
<a-card shadow="hover" title="版本信息" class="item-background" :bodyStyle="{'padding': '10px'}">
	<a-descriptions bordered :column="1">
		<a-descriptions-item :label="item.label" v-for="(item,index) in sysInfo" :key="index">{{ item.values }}</a-descriptions-item>
	</a-descriptions>
</a-card>
</template>

<script>
export default {
	title: "版本信息",
	icon: "el-icon-monitor",
	description: "当前项目版本信息",
	data(){
		return {
			sysInfo: []
		}
	},
	mounted(){
		this.getSystemList()
	},
	methods:{
		getSystemList(){
			this.$API.system.version.get().then(res=>{
				this.sysInfo = res.data
			})
		}
	}
}
</script>

<style scoped>
</style>
