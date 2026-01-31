<template>
	<div :class="['widgets-home', customizing ? 'customizing' : '']" ref="main">
		<div class="widgets-content">
			<div class="widgets-top">
				<div class="widgets-top-title">控制台</div>
				<div class="widgets-top-actions">
					<a-button v-if="customizing" type="primary" shape="round" @click="handleSave">
						<template #icon>
							<CheckOutlined />
						</template>
						完成
					</a-button>
					<a-button v-else type="primary" shape="round" @click="handleCustom">
						<template #icon>
							<EditOutlined />
						</template>
						自定义
					</a-button>
				</div>
			</div>
			<div class="widgets" ref="widgetsRef">
				<div class="widgets-wrapper">
					<div v-if="nowCompsList.length <= 0" class="no-widgets">
						<a-empty description="没有部件啦" :image="Empty.PRESENTED_IMAGE_SIMPLE" />
					</div>
					<a-row :gutter="15">
						<a-col v-for="(item, index) in grid.layout" :key="index" :md="item" :xs="24">
							<div class="draggable-wrapper">
								<draggable v-model="grid.compsList[index]" item-key="key" :animation="200"
									handle=".customize-overlay" group="widgets" class="draggable-box">
									<template #item="{ element }">
										<div class="widgets-item">
											<component :is="allComps[element]" />
											<div v-if="customizing" class="customize-overlay">
												<a-button class="close" type="primary" ghost shape="circle"
													@click="removeComp(element)">
													<template #icon>
														<CloseOutlined />
													</template>
												</a-button>
												<label>
													<component :is="allComps[element].icon" />
													{{ allComps[element].title }}
												</label>
											</div>
										</div>
									</template>
								</draggable>
							</div>
						</a-col>
					</a-row>
				</div>
			</div>
		</div>

		<!-- 自定义侧边栏 -->
		<a-drawer v-if="customizing" :open="customizing" :width="360" placement="right" :closable="false" :mask="false"
			class="widgets-drawer">
			<template #title>
				<div class="widgets-aside-title">
					<PlusCircleOutlined /> 添加部件
				</div>
			</template>

			<template #extra>
				<a-button type="text" @click="handleClose">
					<template #icon>
						<CloseOutlined />
					</template>
				</a-button>
			</template>

			<!-- 布局选择 -->
			<div class="select-layout">
				<h3>选择布局</h3>
				<div class="select-layout-options">
					<div class="select-layout-item item01" :class="{ active: grid.layout.join(',') === '12,6,6' }"
						@click="setLayout([12, 6, 6])">
						<a-row :gutter="2">
							<a-col :span="12"><span></span></a-col>
							<a-col :span="6"><span></span></a-col>
							<a-col :span="6"><span></span></a-col>
						</a-row>
					</div>
					<div class="select-layout-item item02" :class="{ active: grid.layout.join(',') === '24,16,8' }"
						@click="setLayout([24, 16, 8])">
						<a-row :gutter="2">
							<a-col :span="24"><span></span></a-col>
							<a-col :span="16"><span></span></a-col>
							<a-col :span="8"><span></span></a-col>
						</a-row>
					</div>
					<div class="select-layout-item item03" :class="{ active: grid.layout.join(',') === '24' }"
						@click="setLayout([24])">
						<a-row :gutter="2">
							<a-col :span="24"><span></span></a-col>
							<a-col :span="24"><span></span></a-col>
							<a-col :span="24"><span></span></a-col>
						</a-row>
					</div>
				</div>
			</div>

			<!-- 部件列表 -->
			<div class="widgets-list">
				<h3>可用部件</h3>
				<div v-if="myCompsList.length <= 0" class="widgets-list-nodata">
					<a-empty description="没有部件啦" :image="Empty.PRESENTED_IMAGE_SIMPLE" />
				</div>
				<div v-for="item in myCompsList" :key="item.key" class="widgets-list-item">
					<div class="item-logo">
						<component :is="item.icon" />
					</div>
					<div class="item-info">
						<h2>{{ item.title }}</h2>
						<p>{{ item.description }}</p>
					</div>
					<div class="item-actions">
						<a-button type="primary" @click="addComp(item)">
							<template #icon>
								<PlusOutlined />
							</template>
						</a-button>
					</div>
				</div>
			</div>

			<template #footer>
				<a-button @click="handleResetDefault">恢复默认</a-button>
			</template>
		</a-drawer>
	</div>
</template>

<script setup>
import { ref, reactive, computed, onMounted, nextTick } from 'vue'
import { Empty } from 'ant-design-vue'
import draggable from 'vuedraggable'
import allComps from './components'
import config from '@/config'

// 定义组件名称
defineOptions({
	name: 'WidgetsPage',
})

const customizing = ref(false)
const widgetsRef = ref(null)
const defaultGrid = config.DEFAULT_GRID
const grid = reactive({ layout: [], compsList: [] })

// 初始化
const initGrid = () => {
	const savedGrid = localStorage.getItem('widgetsGrid')
	if (savedGrid) {
		try {
			const parsed = JSON.parse(savedGrid)
			grid.layout = parsed.layout
			grid.compsList = parsed.compsList
		} catch {
			resetToDefault()
		}
	} else {
		resetToDefault()
	}
}

const resetToDefault = () => {
	grid.layout = [...defaultGrid.layout]
	grid.compsList = defaultGrid.compsList.map((arr) => [...arr])
}

// 计算属性
const allCompsList = computed(() => {
	const list = []
	for (const key in allComps) {
		list.push({
			key,
			title: allComps[key].title,
			icon: allComps[key].icon,
			description: allComps[key].description,
		})
	}
	const myCompKeys = grid.compsList.flat()
	list.forEach((comp) => {
		comp.disabled = myCompKeys.includes(comp.key)
	})
	return list
})

const myCompsList = computed(() => {
	return allCompsList.value.filter((item) => !item.disabled)
})

const nowCompsList = computed(() => {
	return grid.compsList.flat()
})

// 方法
const handleCustom = () => {
	customizing.value = true
	const oldWidth = widgetsRef.value?.offsetWidth || 0
	nextTick(() => {
		if (widgetsRef.value) {
			const scale = widgetsRef.value.offsetWidth / oldWidth
			widgetsRef.value.style.setProperty('transform', `scale(${scale})`)
		}
	})
}

const setLayout = (layout) => {
	grid.layout = layout
	if (layout.join(',') === '24') {
		grid.compsList[0] = [...grid.compsList[0], ...grid.compsList[1], ...grid.compsList[2]]
		grid.compsList[1] = []
		grid.compsList[2] = []
	}
}

const addComp = (item) => {
	grid.compsList[0].push(item.key)
}

const removeComp = (key) => grid.compsList.forEach((list, index) => {
	grid.compsList[index] = list.filter((k) => k !== key)
})

const handleSave = () => {
	customizing.value = false
	if (widgetsRef.value) {
		widgetsRef.value.style.removeProperty('transform')
	}
	localStorage.setItem('widgetsGrid', JSON.stringify(grid))
	emit('on-mounted')
}

const handleResetDefault = () => {
	customizing.value = false
	if (widgetsRef.value) {
		widgetsRef.value.style.removeProperty('transform')
	}
	resetToDefault()
	localStorage.removeItem('widgetsGrid')
}

const handleClose = () => {
	customizing.value = false
	if (widgetsRef.value) {
		widgetsRef.value.style.removeProperty('transform')
	}
}

// 生命周期
onMounted(() => {
	initGrid()
	emit('on-mounted')
})

const emit = defineEmits(['on-mounted'])
</script>

<style scoped lang="scss">
.widgets-home {
	display: flex;
	flex-direction: row;
	flex: 1;
	height: 100%;
}

.widgets-content {
	flex: 1;
	overflow: auto;
	overflow-x: hidden;
	padding: 15px;
}

.widgets-top {
	margin-bottom: 15px;
	display: flex;
	justify-content: space-between;
	align-items: center;
}

.widgets-top-title {
	font-size: 18px;
	font-weight: bold;
}

.widgets {
	transform-origin: top left;
	transition: transform 0.15s;
}

.customizing .widgets-wrapper {
	margin-right: -360px;
}

.customizing .widgets-wrapper .ant-col {
	padding-bottom: 15px;
}

.customizing .widgets-wrapper .draggable-wrapper {
	border: 1px dashed #1890ff;
	padding: 15px;
}

.customizing .widgets-wrapper .no-widgets {
	display: none;
}

.customizing .widgets-item {
	position: relative;
	margin-bottom: 15px;
}

.customize-overlay {
	position: absolute;
	top: 0;
	right: 0;
	bottom: 0;
	left: 0;
	z-index: 1;
	display: flex;
	flex-direction: column;
	align-items: center;
	justify-content: center;
	background: rgba(255, 255, 255, 0.9);
	cursor: grab;
}

.customize-overlay:active {
	cursor: grabbing;
}

.customize-overlay label {
	background: #1890ff;
	color: #fff;
	height: 40px;
	padding: 0 30px;
	border-radius: 40px;
	font-size: 18px;
	display: flex;
	align-items: center;
	justify-content: center;
	cursor: grab;
	margin-top: 8px;

	.anticon {
		margin-right: 15px;
		font-size: 24px;
	}
}

.customize-overlay .close {
	position: absolute;
	top: 15px;
	right: 15px;
}

.widgets-list {
	margin-top: 24px;

	h3 {
		font-size: 14px;
		margin-bottom: 12px;
	}
}

.widgets-list-item {
	display: flex;
	flex-direction: row;
	padding: 15px;
	align-items: center;
	background: #fafafa;
	border-radius: 8px;
	margin-bottom: 8px;
	transition: background 0.3s;

	&:hover {
		background: #f0f0f0;
	}
}

.widgets-list-item .item-logo {
	width: 40px;
	height: 40px;
	border-radius: 50%;
	background: rgba(180, 180, 180, 0.1);
	display: flex;
	align-items: center;
	justify-content: center;
	font-size: 18px;
	margin-right: 15px;
	color: #6a8bad;
}

.widgets-list-item .item-info {
	flex: 1;
}

.widgets-list-item .item-info h2 {
	font-size: 16px;
	font-weight: normal;
	cursor: default;
	margin: 0 0 4px 0;
}

.widgets-list-item .item-info p {
	font-size: 12px;
	color: #999;
	cursor: default;
	margin: 0;
}

.widgets-wrapper .sortable-ghost {
	opacity: 0.5;
}

.select-layout {
	margin-bottom: 24px;

	h3 {
		font-size: 14px;
		margin-bottom: 12px;
	}
}

.select-layout-options {
	display: flex;
	gap: 12px;
}

.select-layout-item {
	width: 60px;
	height: 60px;
	border: 2px solid #d9d9d9;
	padding: 5px;
	cursor: pointer;
	border-radius: 4px;
	transition: all 0.3s;

	span {
		display: block;
		background: #d9d9d9;
		height: 46px;
		border-radius: 2px;
	}

	&.item02 span {
		height: 30px;
	}

	&.item02 .ant-col:nth-child(1) span {
		height: 14px;
		margin-bottom: 2px;
	}

	&.item03 span {
		height: 14px;
		margin-bottom: 2px;
	}

	&:hover {
		border-color: #1890ff;
	}

	&.active {
		border-color: #1890ff;

		span {
			background: #1890ff;
		}
	}
}

.widgets-drawer {
	:deep(.ant-drawer-body) {
		padding: 0;
	}

	.widgets-aside-title {
		display: flex;
		align-items: center;
		gap: 8px;

		.anticon {
			font-size: 18px;
		}
	}
}

@media (max-width: 992px) {
	.customizing .widgets {
		transform: scale(1) !important;
	}

	.customizing .widgets-drawer {
		width: 100% !important;
	}

	.customizing .widgets-wrapper {
		margin-right: 0;
	}
}
</style>
