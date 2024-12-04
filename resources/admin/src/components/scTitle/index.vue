<template>
	<div class="sc-title">
		<span class="title">{{title}}</span>
		<span><slot name="right"></slot></span>
	</div>
</template>

<script>
	export default {
		props: {
			title: { type: String, required: true, default: "" },
		},
		data() {
			return {

			}
		},
		computed: {

		}
	}
</script>

<style scoped>
.sc-title {border-bottom: 1px solid #eee;padding: 5px; margin: 15px 0 5px 0; display: flex;justify-content: space-between;}
.sc-title span.title{font-size: 14px; color: #3c4a54;font-weight: bold;}
</style>
