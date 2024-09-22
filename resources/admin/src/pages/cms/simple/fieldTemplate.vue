<template>
	<!-- input -->
	<template v-if="['input', 'string'].includes(field.type)" >
		<el-input v-model="defaultValue" :placeholder="'请输入'+field.title" clearable />
	</template>
	<!-- upload -->
	<template v-else-if="field.type=='upload'" >
		<sc-upload v-model="defaultValue" :title="field.title"></sc-upload>
	</template>
	<!-- switch -->
	<template v-else-if="field.type=='switch' || field.type=='boolean'" >
		<el-switch v-model="defaultValue" active-value="1" inactive-value="0" />
	</template>
	<!-- date -->
	<template v-else-if="['date', 'datetime', 'time'].includes(field.type)" >
		<el-date-picker v-model="defaultValue" :type="field.type" :value-format="'YYYY-MM-DD HH:mm:ss'" :placeholder="field.title || '请选择'"></el-date-picker>
	</template>
	<!-- number -->
	<template v-else-if="field.type=='number'" >
		<el-input-number v-model="defaultValue" controls-position="right" :placeholder="'请输入'+field.title" />
	</template>
	<!-- textarea -->
	<template v-else-if="field.type=='textarea'" >
		<el-input type="textarea" v-model="defaultValue" :placeholder="'请输入'+field.title" clearable />
	</template>
	<!-- editor -->
	<template v-else-if="field.type=='editor'" >
		<scEditor v-model="defaultValue" :placeholder="'请输入'+field.title" />
	</template>
	<!-- noComponent -->
	<template v-else>
		<el-tag type="danger">[{{field.type}}] Component not found</el-tag>
	</template>
</template>

<script>
import scEditor from '@/components/scEditor'

export default {
	name: 'fieldTemplate',
	props: {
		field: {
			type: Object,
			default: () => {
				return {}
			}
		},
		modelValue: null
	},
	components: {
		scEditor
	},
	data(){
		return {
			defaultValue: null
		}
	},
	watch: {
		modelValue: {
			handler(val){
				this.defaultValue = val
			},
			immediate: true,
			deep: true
		},
		defaultValue: {
			handler(val){
				this.$emit("update:modelValue", val)
			}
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