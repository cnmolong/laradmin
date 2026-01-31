<template>
	<div class="my-app">
		<a-card :bordered="false">
			<template #title>
				<div class="card-title">
					<SettingOutlined />
					<span>我的常用应用</span>
				</div>
			</template>
			<template #extra>
				<a-button type="primary" @click="showDrawer">
					<template #icon>
						<PlusOutlined />
					</template>
					添加应用
				</a-button>
			</template>

			<div v-if="myApps.length === 0" class="empty-state">
				<a-empty description="暂无常用应用，请点击上方按钮添加" />
			</div>

			<div v-else class="apps-grid">
				<draggable v-model="myApps" item-key="path" :animation="200" ghost-class="ghost" drag-class="dragging"
					class="draggable-grid">
					<template #item="{ element }">
						<div class="app-item" @click="handleAppClick(element)">
							<div class="app-icon">
								<component :is="getIconComponent(element.meta?.icon)" />
							</div>
							<div class="app-name">{{ element.meta?.title }}</div>
							<div class="app-description">{{ element.meta?.description || '点击打开' }}</div>
						</div>
					</template>
				</draggable>
			</div>
		</a-card>

		<!-- 添加应用抽屉 -->
		<a-drawer v-model:open="drawerVisible" title="管理应用" :width="650" placement="right">
			<div class="drawer-content">
				<div class="app-section">
					<div class="section-header">
						<h3>
							<StarFilled />
							我的常用
						</h3>
						<span class="count">{{ myApps.length }} 个应用</span>
					</div>
					<p class="tips">拖拽卡片调整顺序，点击移除按钮移除应用</p>
					<draggable v-model="myApps" item-key="path" :animation="200" ghost-class="drawer-ghost"
						drag-class="drawer-dragging" class="drawer-grid" group="apps">
						<template #item="{ element }">
							<div class="drawer-app-card">
								<div class="remove-btn" @click.stop="removeApp(element.path)">
									<CloseOutlined />
								</div>
								<div class="app-icon">
									<component :is="getIconComponent(element.meta?.icon)" />
								</div>
								<div class="app-name">{{ element.meta?.title }}</div>
							</div>
						</template>
						<template #footer>
							<div v-if="myApps.length === 0" class="empty-zone">
								<a-empty description="暂无常用应用，从下方拖入应用" :image="false" />
							</div>
						</template>
					</draggable>
				</div>

				<a-divider style="margin: 24px 0" />

				<div class="app-section">
					<div class="section-header">
						<h3>
							<AppstoreOutlined />
							全部应用
						</h3>
						<span class="count">{{ allApps.length }} 个可用</span>
					</div>
					<p class="tips">拖拽卡片到上方添加为常用应用</p>
					<draggable v-model="allApps" item-key="path" :animation="200" ghost-class="drawer-ghost"
						drag-class="drawer-dragging" class="drawer-grid" group="apps">
						<template #item="{ element }">
							<div class="drawer-app-card">
								<div class="app-icon">
									<component :is="getIconComponent(element.meta?.icon)" />
								</div>
								<div class="app-name">{{ element.meta?.title }}</div>
							</div>
						</template>
						<template #footer>
							<div v-if="allApps.length === 0" class="empty-zone">
								<a-empty description="所有应用已添加" :image="false" />
							</div>
						</template>
					</draggable>
				</div>
			</div>

			<template #footer>
				<a-button @click="drawerVisible = false">取消</a-button>
				<a-button type="primary" @click="handleSave">保存设置</a-button>
			</template>
		</a-drawer>
	</div>
</template>

<script setup>
import { ref, computed, watch } from 'vue'
import { useRouter } from 'vue-router'
import { message } from 'ant-design-vue'
import draggable from 'vuedraggable'
import { useUserStore } from '@/stores/modules/user'
import * as icons from '@ant-design/icons-vue'

// 定义组件名称
defineOptions({
	name: 'MyApp',
})

const router = useRouter()
const userStore = useUserStore()

// 从菜单中提取所有应用项（扁平化菜单树）
const extractMenuItems = (menus) => {
	const items = []

	const traverse = (menuList) => {
		for (const menu of menuList) {
			// 只添加有路径的菜单项（排除父级菜单项）
			if (menu.path && (!menu.children || menu.children.length === 0)) {
				items.push(menu)
			}
			// 递归处理子菜单
			if (menu.children && menu.children.length > 0) {
				traverse(menu.children)
			}
		}
	}

	traverse(menus)
	return items
}

// 获取所有可用应用
const allAvailableApps = computed(() => {
	return extractMenuItems(userStore.menu || [])
})

const drawerVisible = ref(false)
const myApps = ref([])
const allApps = ref([])

// 获取图标组件
const getIconComponent = (iconName) => {
	return icons[iconName] || icons.FileTextOutlined
}

// 从本地存储加载数据
const loadApps = () => {
	const savedApps = localStorage.getItem('myApps')
	if (savedApps) {
		const savedPaths = JSON.parse(savedApps)
		myApps.value = allAvailableApps.value.filter(app => savedPaths.includes(app.path))
	} else {
		// 默认显示前4个应用
		myApps.value = allAvailableApps.value.slice(0, 4)
	}
	updateAllApps()
}

// 更新全部应用列表（排除已添加的）
const updateAllApps = () => {
	const myAppPaths = myApps.value.map(app => app.path)
	allApps.value = allAvailableApps.value.filter(app => !myAppPaths.includes(app.path))
}

// 显示抽屉
const showDrawer = () => {
	drawerVisible.value = true
	updateAllApps()
}

// 移除应用
const removeApp = (path) => {
	const index = myApps.value.findIndex(app => app.path === path)
	if (index > -1) {
		myApps.value.splice(index, 1)
		updateAllApps()
	}
}

// 应用点击处理
const handleAppClick = (app) => {
	if (app.path) {
		router.push(app.path)
	} else {
		message.warning('该应用没有配置路由')
	}
}

// 保存设置
const handleSave = () => {
	const appPaths = myApps.value.map(app => app.path)
	localStorage.setItem('myApps', JSON.stringify(appPaths))
	message.success('保存成功')
	drawerVisible.value = false
}

// 初始化
loadApps()

// 监听菜单变化，重新加载应用
watch(
	() => userStore.menu,
	() => {
		loadApps()
	},
	{ deep: true }
)
</script>

<style scoped lang="scss">
.my-app {
	padding: 20px;

	.card-title {
		display: flex;
		align-items: center;
		gap: 8px;
		font-size: 16px;
		font-weight: 500;
	}

	.empty-state {
		padding: 40px 0;
	}

	.apps-grid {
		.draggable-grid {
			display: grid;
			grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
			gap: 20px;
		}

		.app-item {
			padding: 24px;
			text-align: center;
			background: #fafafa;
			border-radius: 8px;
			cursor: grab;
			transition: all 0.3s;
			border: 1px solid #f0f0f0;

			&:active {
				cursor: grabbing;
			}

			&:hover {
				background: #fff;
				box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
				transform: translateY(-2px);
				border-color: #1890ff;
			}

			&.dragging {
				opacity: 0.5;
			}

			&.ghost {
				opacity: 0.3;
				background: #e6f7ff;
				border-color: #1890ff;
				border-style: dashed;
			}

			.app-icon {
				font-size: 40px;
				color: #1890ff;
				margin-bottom: 12px;
				display: flex;
				align-items: center;
				justify-content: center;
			}

			.app-name {
				font-size: 16px;
				font-weight: 500;
				margin-bottom: 4px;
			}

			.app-description {
				font-size: 12px;
				color: #999;
			}
		}
	}
}

// 抽屉样式 - 使用全局样式避免深度问题
:deep(.my-app .ant-drawer-body) {
	padding: 16px;
}

:deep(.my-app .ant-drawer-footer) {
	box-shadow: 0 -2px 8px rgba(0, 0, 0, 0.06);
}

.drawer-content {
	.app-section {
		margin-bottom: 0;

		.section-header {
			display: flex;
			align-items: center;
			justify-content: space-between;
			margin-bottom: 8px;

			h3 {
				display: flex;
				align-items: center;
				gap: 6px;
				font-size: 16px;
				font-weight: 600;
				margin: 0;
				color: #262626;

				.anticon {
					font-size: 18px;
				}
			}

			.count {
				font-size: 12px;
				color: #999;
				background: #f5f5f5;
				padding: 2px 8px;
				border-radius: 4px;
			}
		}

		.tips {
			font-size: 13px;
			color: #8c8c8c;
			margin-bottom: 12px;
			line-height: 1.5;
		}

		.empty-zone {
			text-align: center;
			padding: 30px 20px;
			background: #fafafa;
			border: 2px dashed #d9d9d9;
			border-radius: 8px;

			.ant-empty-description {
				color: #bfbfbf;
				margin: 0;
			}
		}

		// 抽屉内卡片式网格布局
		.drawer-grid {
			display: grid;
			grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
			gap: 12px;
			min-height: 80px;
		}

		.drawer-app-card {
			position: relative;
			padding: 20px 16px;
			text-align: center;
			background: #fff;
			border: 1px solid #f0f0f0;
			border-radius: 8px;
			cursor: grab;
			transition: all 0.25s ease;

			&:active {
				cursor: grabbing;
			}

			&:hover {
				border-color: #1890ff;
				box-shadow: 0 2px 8px rgba(24, 144, 255, 0.1);
				transform: translateY(-2px);
			}

			.remove-btn {
				position: absolute;
				top: 8px;
				right: 8px;
				width: 20px;
				height: 20px;
				display: flex;
				align-items: center;
				justify-content: center;
				background: #ff4d4f;
				color: #fff;
				border-radius: 50%;
				font-size: 12px;
				cursor: pointer;
				opacity: 0;
				transition: opacity 0.25s;

				&:hover {
					background: #ff7875;
				}
			}

			&:hover .remove-btn {
				opacity: 1;
			}

			.app-icon {
				width: 48px;
				height: 48px;
				margin: 0 auto 12px;
				display: flex;
				align-items: center;
				justify-content: center;
				background: linear-gradient(135deg, #e6f7ff 0%, #bae7ff 100%);
				border-radius: 12px;
				font-size: 24px;
				color: #1890ff;

				:deep(.anticon) {
					font-size: 24px;
				}
			}

			.app-name {
				font-size: 14px;
				font-weight: 500;
				color: #262626;
				margin-bottom: 4px;
				white-space: nowrap;
				overflow: hidden;
				text-overflow: ellipsis;
			}

			.app-description {
				font-size: 12px;
				color: #8c8c8c;
				white-space: nowrap;
				overflow: hidden;
				text-overflow: ellipsis;
			}
		}

		// 拖拽时的样式
		.drawer-ghost {
			opacity: 0.4;
			background: #e6f7ff;
			border-color: #1890ff;
			border-style: dashed;
		}

		.drawer-dragging {
			opacity: 0.6;
			transform: scale(0.95);
			box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
		}
	}
}
</style>
