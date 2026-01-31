<template>
	<a-modal title="角色设置" :open="visible" :width="500" :destroy-on-close="true" :footer="null" @cancel="handleCancel">
		<a-tabs tab-position="top">
			<a-tab-pane key="role" tab="角色选择">
				<div class="treeMain">
					<a-tree ref="roleTreeRef" v-model:checkedKeys="role.checked" :tree-data="role.list"
						:field-names="role.fieldNames" :checkable="true" :default-expand-all="true"
						:check-strictly="true" :selectable="false">
						<template #title="{ title }">
							{{ title }}
						</template>
					</a-tree>
				</div>
			</a-tab-pane>
		</a-tabs>
		<template #footer>
			<a-button @click="handleCancel">取 消</a-button>
			<a-button type="primary" :loading="isSaveing" @click="submit">保 存</a-button>
		</template>
	</a-modal>
</template>

<script setup>
import { ref, reactive } from 'vue'
import { message } from 'ant-design-vue'
import authAPI from '@/api/auth'

const emit = defineEmits(['success', 'closed'])

const visible = ref(false)
const isSaveing = ref(false)
const roleTreeRef = ref()

const role = reactive({
	list: [],
	checked: [],
	fieldNames: {
		title: 'title',
		key: 'id',
		children: 'children'
	}
})

const form = reactive({
	uid: '',
	roles: []
})

// 打开对话框
const open = () => {
	visible.value = true
	return {
		open,
		setData,
		close
	}
}

// 关闭对话框
const close = () => {
	visible.value = false
}

// 处理取消
const handleCancel = () => {
	emit('closed')
	visible.value = false
}

// 提交保存
const submit = async () => {
	try {
		isSaveing.value = true

		// 获取选中的角色 ID
		form.roles = role.checked || []

		const res = await authAPI.users.uprole.post(form)

		isSaveing.value = false
		if (res.code === 1) {
			emit('success', form)
			visible.value = false
			message.success('操作成功')
		} else {
			message.error(res.message)
		}
	} catch (error) {
		console.error('保存角色失败:', error)
		isSaveing.value = false
		message.error('操作失败')
	}
}

// 获取角色列表
const getRole = async () => {
	try {
		const res = await authAPI.role.list.get({ is_tree: 1 })
		role.list = res.data || []
	} catch (error) {
		console.error('获取角色列表失败:', error)
		message.error('获取角色列表失败')
	}
}

// 设置数据
const setData = (data) => {
	role.checked = data.roles ? data.roles.map(item => item.id) : []
	form.uid = data.uid
}

// 组件挂载时加载数据
getRole()

// 暴露方法给父组件
defineExpose({
	open,
	setData,
	close
})
</script>

<style scoped>
.treeMain {
	height: 280px;
	overflow: auto;
	border: 1px solid #dcdfe6;
	margin-bottom: 10px;
}
</style>
