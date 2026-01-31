<template>
	<a-modal :open="visible" :title="isEdit ? $t('common.editConfig') : $t('common.addConfig')" :width="600"
		:ok-text="$t('common.confirm')" :cancel-text="$t('common.cancel')" @ok="handleConfirm" @cancel="handleClose"
		:after-close="handleClose">
		<a-form ref="formRef" :model="formData" :label-col="{ span: 5 }">
			<a-form-item v-if="!isEdit" :name="['category']" :label="$t('common.configCategory')"
				:rules="[{ required: true, message: $t('common.pleaseSelect') + $t('common.configCategory') }]">
				<a-select v-model:value="formData.category" :placeholder="$t('common.pleaseSelect')">
					<a-select-option v-for="category in categories" :key="category.name" :value="category.name">
						{{ category.title }}
					</a-select-option>
				</a-select>
			</a-form-item>

			<a-form-item v-if="!isEdit" :name="['name']" :label="$t('common.configName')"
				:rules="[{ required: true, message: $t('common.pleaseEnter') + $t('common.configName') }]">
				<a-input v-model:value="formData.name" :placeholder="$t('common.pleaseEnter')" />
			</a-form-item>

			<a-form-item :name="['title']" :label="$t('common.configTitle')"
				:rules="[{ required: true, message: $t('common.pleaseEnter') + $t('common.configTitle') }]">
				<a-input v-model:value="formData.title" :placeholder="$t('common.pleaseEnter')" />
			</a-form-item>

			<a-form-item v-if="!isEdit" :name="['type']" :label="$t('common.configType')"
				:rules="[{ required: true, message: $t('common.pleaseSelect') + $t('common.configType') }]">
				<a-select v-model:value="formData.type" :placeholder="$t('common.pleaseSelect')">
					<a-select-option value="string">文本</a-select-option>
					<a-select-option value="textarea">文本域</a-select-option>
					<a-select-option value="number">数字</a-select-option>
					<a-select-option value="switch">开关</a-select-option>
					<a-select-option value="select">下拉选择</a-select-option>
					<a-select-option value="radio">单选</a-select-option>
					<a-select-option value="multiselect">多选</a-select-option>
					<a-select-option value="datetime">日期时间</a-select-option>
					<a-select-option value="color">颜色</a-select-option>
					<a-select-option value="image">图片</a-select-option>
				</a-select>
			</a-form-item>

			<a-form-item :name="['value']" :label="$t('common.configValue')">
				<a-input v-model:value="formData.value" :placeholder="$t('common.pleaseEnter')" />
			</a-form-item>

			<a-form-item :name="['remark']" :label="$t('common.configTip')">
				<a-textarea v-model:value="formData.remark" :placeholder="$t('common.pleaseEnter')" :rows="3" />
			</a-form-item>
		</a-form>
	</a-modal>
</template>

<script setup>
import { ref, reactive, watch } from 'vue'

// 定义组件名称
defineOptions({
	name: 'ConfigModal',
})

const props = defineProps({
	visible: {
		type: Boolean,
		default: false,
	},
	// 是否为编辑模式
	isEdit: {
		type: Boolean,
		default: false,
	},
	// 配置分类列表
	categories: {
		type: Array,
		default: () => [],
	},
	// 编辑时的初始数据
	initialData: {
		type: Object,
		default: () => ({}),
	},
})

const emit = defineEmits(['update:visible', 'confirm'])

const formRef = ref(null)

// 表单数据
const formData = reactive({
	category: '',
	name: '',
	title: '',
	type: 'string',
	value: '',
	remark: '',
})

// 监听弹窗显示和初始数据变化
watch(() => props.initialData, (newVal) => {
	if (props.isEdit && Object.keys(newVal).length > 0) {
		formData.category = newVal.category || ''
		formData.name = newVal.name || ''
		formData.title = newVal.title || ''
		formData.type = newVal.type || 'string'
		formData.value = newVal.value || ''
		formData.remark = newVal.remark || newVal.tip || ''
	}
}, { immediate: true })

// 监听弹窗关闭，重置表单
watch(() => props.visible, (newVal) => {
	if (!newVal) {
		handleClose()
	}
})

// 确认提交
const handleConfirm = async () => {
	try {
		const values = await formRef.value.validate()
		emit('confirm', values)
	} catch {
		// 表单验证错误，不处理
	}
}

// 关闭弹窗并重置表单
const handleClose = () => {
	formRef.value?.resetFields()
	formData.category = ''
	formData.name = ''
	formData.title = ''
	formData.type = 'string'
	formData.value = ''
	formData.remark = ''
	emit('update:visible', false)
}
</script>
