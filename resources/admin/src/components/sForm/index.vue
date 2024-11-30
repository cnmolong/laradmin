<template>
<a-form ref="form" :model="form" :rules="rules" :label-col="labelCol" :wrapper-col="wrapperCol">
	<a-form-item v-for="(item, index) in fields" :key="index" :label="item.label" :name="item.name" :rules="item.rules">
		<!-- 字符输入框 -->
		<template v-if="['string', 'input'].includes(item.type)">
			<a-input v-model:value="form[item.name]" :disabled="item.disabled" allowClear :placeholder="item.placeholder ?? '请输入' + item.label + '...'" />
		</template>
		<!-- 文本输入框 -->
		<template v-else-if="['textarea', 'text'].includes(item.type)">
			<a-textarea v-model:value="form[item.name]" :disabled="item.disabled" allowClear :placeholder="item.placeholder ?? '请输入' + item.label + '...'" :rows="4" />
		</template>
		<template v-else-if="['editor'].includes(item.type)">
			<s-editor v-model="form[item.name]" :placeholder="item.placeholder ?? '请输入' + item.label + '...'" :toolbar="item.toolbar" :disabled="item.disabled" />
		</template>
		<!-- 密码框 -->
		<template v-else-if="['password'].includes(item.type)">
			<a-input-password v-model:value="form[item.name]" :disabled="item.disabled" allowClear :placeholder="item.placeholder ?? '请输入' + item.label + '...'" />
		</template>
		<!-- 选择框 -->
		<template v-else-if="['select', 'multiple', 'tags'].includes(item.type)">
		<a-select v-model:value="form[item.name]" mode="item.type" allowClear :placeholder="item.placeholder ?? '请选择'" style="width: 340px; padding: 0;">
			<a-select-option :value="option.value" v-for="(option, i) in item.options" :key="i">{{ option.label }}</a-select-option>
		</a-select>
		</template>
		<template v-else-if="['keylist'].includes(item.type)">
			<s-keylist v-model="form[item.name]" :column="item.column" :disabled="item.disabled" />
		</template>
		<template v-else-if="['sSelect'].includes(item.type)">
			<s-select v-model:value="form[item.name]" :apiObj="item.apiObj" :dic="item.dic" :data="item.data" :params="item.params" :props="item.props" :objValueType="item.objValueType" :disabled="item.disabled" allowClear style="width: 340px;" :mode="item.multiple ? 'multiple' : ''" />
		</template>
		<template v-else-if="['sSelectTree'].includes(item.type)">
			<s-select-tree v-model:value="form[item.name]" :apiObj="item.apiObj" :props="item.props" :disabled="item.disabled" allowClear style="width: 340px;" mode="item.multiple ? 'multiple' : ''" />
		</template>
		<template v-else-if="['icon'].includes(item.type)">
			<s-icon-select v-model:value="form[item.name]"/>
		</template>
		<template v-else-if="['color'].includes(item.type)">
			<a-input type="color" v-model:value="form[item.name]" :disabled="item.disabled" allowClear :placeholder="item.placeholder ?? '请选择'" style="width: 60px;" />
		</template>
		<!-- 数字输入框 -->
		<template v-else-if="['number'].includes(item.type)">
			<a-input-number v-model:value="form[item.name]" :disabled="item.disabled" allowClear :placeholder="item.placeholder ?? '请输入' + item.label + '...'" />
		</template>
		<!-- 日期时间选择框 -->
		<template v-else-if="['date', 'datetime'].includes(item.type)">
			<a-date-picker v-model:value="form[item.name]" :format="dateFormat[item.type]" :valueFormat="dateFormat[item.type]" :show-time="item.type === 'datetime'" :disabled="item.disabled" allowClear :placeholder="item.placeholder ?? '请选择' + item.label" />
		</template>
		<!-- 时间范围选择 -->
		<template v-else-if="['daterange', 'datetimerange'].includes(item.type)">
			<a-range-picker v-model:value="form[item.name]" :format="dateFormat[item.type]" :valueFormat="dateFormat[item.type]" :show-time="item.type === 'datetimerange'" :disabled="item.disabled" allowClear :placeholder="[$t('form.rangeStart'), $t('form.rangeEnd')]" />
		</template>
		<!-- 开关 -->
		<template v-else-if="['switch', 'boole', 'boolean'].includes(item.type)">
			<a-switch v-model:checked="form[item.name]" :disabled="item.disabled" :checkedValue="1" :unCheckedValue="0" />
		</template>
		<!-- 单选框 -->
		<template v-else-if="['radio'].includes(item.type)">
			<a-radio-group v-model:value="form[item.name]" :disabled="item.disabled">
				<a-radio-button v-for="(option, i) in item.options" :key="i" :value="option.value">{{ option.label }}</a-radio-button>
			</a-radio-group>
		</template>
		<!-- 多选框 -->
		<template v-else-if="['checkbox'].includes(item.type)">
			<a-checkbox-group v-model:value="form[item.name]" :disabled="item.disabled">
				<a-checkbox v-for="(option, i) in item.options" :key="i" :value="option.value">{{ option.label }}</a-checkbox>
			</a-checkbox-group>
		</template>
		<!-- 评分选择 -->
		<template v-else-if="['rate'].includes(item.type)">
			<a-rate v-model:value="form[item.name]" :disabled="item.disabled" :allow-half="allowHalf" :count="10" />
		</template>
		<!-- 上传文件 -->
		<template v-else-if="['image', 'images'].includes(item.type)">
			<s-upload v-model="form[item.name]" :multiple="['images'].includes(item.type) ? true : false" />
		</template>
		<template v-else>
			<a-alert message="无此组件" type="error" show-icon />
		</template>
	</a-form-item>
	<slot name="extra"></slot>
	<a-form-item :wrapper-col="{ offset: labelCol.span, span: wrapperCol.span }">
		<a-button type="primary" :loading="loading" @click="onSubmit">{{ $t('form.submit') }}</a-button>
		<a-button @click="onReset" v-if="isReset">{{ $t('form.reset') }}</a-button>
		<a-button @click="onCancel" v-if="isCancel">{{ $t('form.cancel') }}</a-button>
	</a-form-item>
</a-form>
</template>

<script>
import sEditor from '@/components/sEditor'

export default {
	name: 'form-submit',
	emits: ['update:modelValue', 'onSuccess'],
	props: {
		modelValue: {
			type: Object,
			default: () => {
				return {}
			}
		},
		fields: {
			type: Array,
			default: () => {
				return []
			}
		},
		rules: {
			type: Object,
			default: () => {
				return {}
			}
		},
		labelCol: {
			type: Object,
			default: () => {
				return { span: 4 }
			}
		},
		wrapperCol: {
			type: Object,
			default: () => {
				return { span: 20 }
			}
		},
		isReset: {
			type: Boolean,
			default: false
		},
		isCancel: {
			type: Boolean,
			default: false
		},
		apiObj: {
			type: Object,
			default: () => {
				return {}
			},
			required: true
		}
	},
	data(){
		return {
			loading: false,
			form: {},
			dateFormat: {date: 'YYYY-MM-DD', datetime: 'YYYY-MM-DD HH:mm:ss', daterange: 'YYYY-MM-DD', datetimerange: 'YYYY-MM-DD HH:mm:ss'}
		}
	},
	components: {
		sEditor
	},
	watch: {
		modelValue: {
			handler(val){
				this.form = val
			},
			deep: true,
			immediate: true
		}
	},
	mounted(){
	},
	methods:{
		async onSubmit(){
			this.loading = true
			this.$refs.form.validate().then(async () => {
				let res = await this.apiObj.post(this.form)
				if(res.code == 1){
					this.$emit('update:modelValue', this.form)
					this.$emit('onSuccess', res)
				}else{
					this.$message.error(res.message)
				}
				this.loading = false
			}).catch(error => {
				console.log(error)
				this.$message.error('请认真填写信息!')
				this.loading = false
			})
		},
		onReset(){
			this.$refs.form.resetFields()
		},
		onCancel(){
			this.$emit('update:modelValue', {})
		}
	}
}
</script>

<style scoped>
</style>
