<template>
<a-card>
	<template #title>
		<component :is="icon" /> {{ title }}
	</template>
	<s-table ref="table" :apiObj="list.apiObj" :column="list.column" :params="search">
		<template #status="{row}">
			<span v-if="row.status=='500'" style="color: #F56C6C;">{{ row.status }}</span>
			<span v-else-if="row.status!='200' && row.status!='500'" style="color: #E6A23C;">{{ row.status }}</span>
			<span v-else style="color: #409EFF;">{{ row.status }}</span>
		</template>
		<template #nickname="{ row }">
			{{ row.user?.nickname || '游客' }}
		</template>
	</s-table>
</a-card>
</template>

<script>
export default {
	name: 'logs',
	props: {
		icon: {
			type: String,
			default: 'a-icon-user'
		},
		title: {
			type: String,
			default: '操作日志'
		}
	},
	data(){
		return {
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
			},
			search: {date_type: 'seven'}
		}
	},
	mounted(){
	},
	methods:{
	}
}
</script>

<style scoped>
</style>
