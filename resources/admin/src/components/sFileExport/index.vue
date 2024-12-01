<template>
	<a-button type="primary" @click="export"><AIconCloudDownloadOutlined /></a-button>
</template>

<script>
export default {
	props:{
		apiObj:{
			type: Object,
			default: () => {}
		},
	},
	data(){
		return {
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
