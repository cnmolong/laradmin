<template>
<a-card>
	<template #title>
		<component :is="icon" /> {{ title }}
	</template>
	<sent-table :apiObj="apiObj" :params="search">
		<a-table-column title="级别" data-index="code" width="60">
			<template #default="{record}">
				<span v-if="record.status=='500'" style="color: #F56C6C;">{{ record.status }}</span>
				<span v-else-if="record.status!='200' && record.status!='500'" style="color: #E6A23C;">{{ record.status }}</span>
				<span v-else style="color: #409EFF;">{{ record.status }}</span>
			</template>
		</a-table-column>
		<a-table-column title="ID" data-index="id" width="100"></a-table-column>
		<a-table-column title="日志名" data-index="title" width="150"></a-table-column>
		<a-table-column title="请求接口" data-index="url" width="220"></a-table-column>
		<a-table-column title="请求方法" data-index="method" width="150"></a-table-column>
		<a-table-column title="用户" data-index="nickname" width="150">
			<template #default="{ record }">
				{{ record.user?.nickname || '游客' }}
			</template>
		</a-table-column>
		<a-table-column title="客户端IP" data-index="client_ip" width="220"></a-table-column>
		<a-table-column title="日志时间" data-index="created_at" width="170"></a-table-column>
	</sent-table>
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
			data: [],
			apiObj: this.$API.system.log.my,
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
