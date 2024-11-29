<template>
<a-flex gap="middle" horizontal v-for="(item, index) in defaultValue" :key="index">
	<a-input-group compact>
		<a-input v-model:value="defaultValue[index].label" placeholder="数据名" allowClear style="width: 50%" />
		<a-input v-model:value="defaultValue[index].value" placeholder="数据键名" allowClear style="width: 50%" />
	</a-input-group>
	<AIconPlusOutlined />
	<AIconDeleteOutlined />
</a-flex>
</template>

<script>
export default {
	emits: ['update:modelValue'],
	props: {
		modelValue: {
			type: Array,
			default: () => {
				return []
			}
		},
		disabled: {
			type: Boolean,
			default: false
		}
	},
	data(){
		return {
			defaultValue: [{label: '', value: ''}]
		}
	},
	watch:{
		modelValue: {
			handler(val){
				console.log(val)
			},
			immediate: true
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
