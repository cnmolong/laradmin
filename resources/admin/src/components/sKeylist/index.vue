<template>
<template v-if="defaultValue.length > 0">
<a-flex gap="middle" v-for="(item, index) in defaultValue" :key="index">
	<a-form-item v-for="(col, i) in column" :key="index">
		<a-input v-model:value="defaultValue[index][col.name]" :disabled="disabled" allowClear :placeholder="'请输入'+col.label" />
	</a-form-item>
	<a-form-item>
		<a-button-group>
			<a-button type="primary" shape="circle" @click="add">
				<template #icon>
					<AIconPlusOutlined />
				</template>
			</a-button>
			<a-button type="primary" danger shape="circle" @click="remove(index)">
				<template #icon>
					<AIconDeleteOutlined />
				</template>
			</a-button>
		</a-button-group>
	</a-form-item>
</a-flex>
</template>
<template v-else>
	<a-flex gap="middle">
		<a-form-item>
			<a-tag>无数据</a-tag>
		</a-form-item>
		<a-form-item>
			<a-button type="primary" shape="circle" @click="add">
				<template #icon>
					<AIconPlusOutlined />
				</template>
			</a-button>
		</a-form-item>
	</a-flex>
</template>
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
		column: {
			type: Array,
			default: () => {
				return [
					{label: '名称', name: 'label'},
					{label: '值', name: 'value'}
				]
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
				this.defaultValue = val
			},
			immediate: true
		}
	},
	mounted(){
	},
	methods:{
		add(){
			let item = {}
			this.column.map(col => {
				item[col.name] = ''
			})
			this.defaultValue.push(item)
		},
		remove(index){
			this.defaultValue.splice(index, 1)
		}
	}
}
</script>

<style scoped>
</style>
