<template>
	<div class="sc-icon-picker">
		<a-input :value="selectedIcon ? '' : ''" :placeholder="placeholder" readonly @click="handleOpenPicker">
			<template #prefix v-if="selectedIcon">
				<component :is="selectedIcon" />
			</template>
			<template #suffix>
				<SearchOutlined v-if="!selectedIcon" />
				<CloseCircleFilled v-else @click.stop="handleClear" />
			</template>
		</a-input>

		<a-modal v-model:open="visible" title="选择图标" :width="800" :footer="null" @cancel="handleCancel">
			<a-tabs v-model:activeKey="activeTab" @change="handleTabChange">
				<a-tab-pane key="antd" tab="Ant Design">
					<div class="icon-search">
						<a-input v-model:value="searchAntdValue" placeholder="搜索图标..." allow-clear>
							<template #prefix>
								<SearchOutlined />
							</template>
						</a-input>
					</div>
					<div class="icon-list">
						<div
							v-for="icon in filteredAntdIcons"
							:key="icon"
							:class="['icon-item', { active: tempIcon === icon }]"
							@click="handleSelectIcon(icon)"
						>
							<component :is="icon" />
							<div class="icon-name">{{ icon }}</div>
						</div>
						<a-empty v-if="filteredAntdIcons.length === 0" description="暂无图标" :image="Empty.PRESENTED_IMAGE_SIMPLE" />
					</div>
				</a-tab-pane>
				<a-tab-pane key="element" tab="Element Plus">
					<div class="icon-search">
						<a-input v-model:value="searchElementValue" placeholder="搜索图标..." allow-clear>
							<template #prefix>
								<SearchOutlined />
							</template>
						</a-input>
					</div>
					<div class="icon-list">
						<div
							v-for="icon in filteredElementIcons"
							:key="icon"
							:class="['icon-item', { active: tempIcon === icon }]"
							@click="handleSelectIcon(icon)"
						>
							<component :is="icon" />
							<div class="icon-name">{{ icon.replace('El', '') }}</div>
						</div>
						<a-empty v-if="filteredElementIcons.length === 0" description="暂无图标" :image="Empty.PRESENTED_IMAGE_SIMPLE" />
					</div>
				</a-tab-pane>
			</a-tabs>
		</a-modal>
	</div>
</template>

<script setup>
/**
 * @component scIconPicker
 */
import { ref, computed, watch } from 'vue'
import { Empty } from 'ant-design-vue'
import { SearchOutlined, CloseCircleFilled } from '@ant-design/icons-vue'

const props = defineProps({
	modelValue: {
		type: String,
		default: '',
	},
	placeholder: {
		type: String,
		default: '请选择图标',
	},
})

const emit = defineEmits(['update:modelValue', 'change'])

const visible = ref(false)
const activeTab = ref('antd')
const searchAntdValue = ref('')
const searchElementValue = ref('')
const tempIcon = ref('')

// Ant Design 图标列表（常用图标）
const antdIcons = [
	'HomeOutlined',
	'UserOutlined',
	'SettingOutlined',
	'EditOutlined',
	'DeleteOutlined',
	'PlusOutlined',
	'MinusOutlined',
	'CheckOutlined',
	'CloseOutlined',
	'SearchOutlined',
	'FilterOutlined',
	'ReloadOutlined',
	'DownloadOutlined',
	'UploadOutlined',
	'FileTextOutlined',
	'FolderOutlined',
	'PictureOutlined',
	'VideoCameraOutlined',
	'AudioOutlined',
	'FileOutlined',
	'CalendarOutlined',
	'ClockCircleOutlined',
	'HeartOutlined',
	'StarOutlined',
	'ThumbUpOutlined',
	'MessageOutlined',
	'PhoneOutlined',
	'MailOutlined',
	'EnvironmentOutlined',
	'GlobalOutlined',
	'LinkOutlined',
	'LockOutlined',
	'UnlockOutlined',
	'EyeOutlined',
	'EyeInvisibleOutlined',
	'ArrowLeftOutlined',
	'ArrowRightOutlined',
	'ArrowUpOutlined',
	'ArrowDownOutlined',
	'CaretLeftOutlined',
	'CaretRightOutlined',
	'CaretUpOutlined',
	'CaretDownOutlined',
	'LeftOutlined',
	'RightOutlined',
	'UpOutlined',
	'DownOutlined',
	'MenuFoldOutlined',
	'MenuUnfoldOutlined',
	'BarsOutlined',
	'MoreOutlined',
	'EllipsisOutlined',
	'DashboardOutlined',
	'AppstoreOutlined',
	'LaptopOutlined',
	'DesktopOutlined',
	'TabletOutlined',
	'MobileOutlined',
	'WifiOutlined',
	'BluetoothOutlined',
	'ThunderboltOutlined',
	'BulbOutlined',
	'SoundOutlined',
	'NotificationOutlined',
	'BellOutlined',
	'AlertOutlined',
	'WarningOutlined',
	'InfoCircleOutlined',
	'QuestionCircleOutlined',
	'CheckCircleOutlined',
	'CloseCircleOutlined',
	'StopOutlined',
	'ExclamationCircleOutlined',
	'SafetyOutlined',
	'ShieldCheckOutlined',
	'SecurityScanOutlined',
	'KeyOutlined',
	'IdcardOutlined',
	'ProfileOutlined',
	'SolutionOutlined',
	'ContactsOutlined',
	'TeamOutlined',
	'UsergroupAddOutlined',
	'UsergroupDeleteOutlined',
	'CrownOutlined',
	'GoldOutlined',
	'MoneyCollectOutlined',
	'BankOutlined',
	'PayCircleOutlined',
	'CreditCardOutlined',
	'WalletOutlined',
	'ShoppingCartOutlined',
	'ShoppingOutlined',
	'GiftOutlined',
	'HddOutlined',
	'DatabaseOutlined',
	'CloudOutlined',
	'CloudUploadOutlined',
	'CloudDownloadOutlined',
	'ServerOutlined',
	'AuditOutlined',
	'NodeIndexOutlined',
	'ReconciliationOutlined',
	'PartitionOutlined',
	'AccountBookOutlined',
	'ProjectOutlined',
	'ControlOutlined',
	'MonitorOutlined',
	'TagsOutlined',
	'TagOutlined',
	'BookOutlined',
	'ReadOutlined',
	'ExperimentOutlined',
	'FireOutlined',
	'RocketOutlined',
	'TrophyOutlined',
	'MedalOutlined',
	'DiamondOutlined',
	'ThunderboltTwoTone',
]

// Element Plus 图标列表（常用图标）
const elementIcons = [
	'ElIconEdit',
	'ElIconDelete',
	'ElIconSearch',
	'ElIconClose',
	'ElIconCheck',
	'ElIconPlus',
	'ElIconMinus',
	'ElIconUpload',
	'ElIconDownload',
	'ElIconSetting',
	'ElIconRefresh',
	'ElIconRefreshLeft',
	'ElIconRefreshRight',
	'ElIconMenu',
	'ElIconMore',
	'ElIconMoreFilled',
	'ElIconStar',
	'ElIconStarFilled',
	'ElIconSunny',
	'ElIconMoon',
	'ElIconBell',
	'ElIconBellFilled',
	'ElIconMessage',
	'ElIconMessageFilled',
	'ElIconChatDotRound',
	'ElIconChatLineSquare',
	'ElIconChatDotSquare',
	'ElIconPhone',
	'ElIconPhoneFilled',
	'ElIconLocation',
	'ElIconLocationFilled',
	'ElIconLocationInformation',
	'ElIconView',
	'ElIconHide',
	'ElIconLock',
	'ElIconUnlock',
	'ElIconKey',
	'ElIconTickets',
	'ElIconDocument',
	'ElIconDocumentAdd',
	'ElIconDocumentDelete',
	'ElIconDocumentCopy',
	'ElIconDocumentChecked',
	'ElIconDocumentRemove',
	'ElIconFolder',
	'ElIconFolderOpened',
	'ElIconFolderAdd',
	'ElIconFolderDelete',
	'ElIconFolderChecked',
	'ElIconFiles',
	'ElIconPicture',
	'ElIconPictureRounded',
	'ElIconPictureFilled',
	'ElIconVideoCamera',
	'ElIconVideoCameraFilled',
	'ElIconMicrophone',
	'ElIconMicrophoneFilled',
	'ElIconHeadset',
	'ElIconHeadsetFilled',
	'ElIconMuteNotification',
	'ElIconNotification',
	'ElIconWarning',
	'ElIconWarningFilled',
	'ElIconInfoFilled',
	'ElIconSuccessFilled',
	'ElIconCircleCheck',
	'ElIconCircleCheckFilled',
	'ElIconCircleClose',
	'ElIconCircleCloseFilled',
	'ElIconCirclePlus',
	'ElIconCirclePlusFilled',
	'ElIconCircleMinus',
	'ElIconCircleMinusFilled',
	'ElIconAim',
	'ElIconPosition',
	'ElIconCompass',
	'ElIconMapLocation',
	'ElIconPromotion',
	'ElIconDownload',
	'ElIconUploadFilled',
	'ElIconShare',
	'ElIconConnection',
	'ElIconLink',
	'ElIconUnlink',
	'ElIconOperation',
	'ElIconDataAnalysis',
	'ElIconDataLine',
	'ElIconDataBoard',
	'ElIconHistogram',
	'ElIconTrendCharts',
	'ElIconPieChart',
	'ElIconOdometer',
	'ElIconMonitor',
	'ElIconTimer',
	'ElIconClock',
	'ElIconAlarmClock',
	'ElIconCalendar',
	'ElIconDate',
	'ElIconSwitch',
	'ElIconSwitchButton',
	'ElIconTools',
	'ElIconScrewdriver',
	'ElIconHammer',
	'ElIconBrush',
	'ElIconEditPen',
	'ElIconBriefcase',
	'ElIconWallet',
	'ElIconGoods',
	'ElIconShoppingCart',
	'ElIconShoppingCartFull',
	'ElIconShoppingBag',
	'ElIconPresent',
	'ElIconSoldOut',
	'ElIconSell',
	'ElIconDiscount',
	'ElIconTicket',
	'ElIconCoin',
	'ElIconMoney',
	'ElIconWalletFilled',
	'ElIconCreditCard',
	'ElIconUser',
	'ElIconUserFilled',
	'ElIconAvatar',
	'ElIconSuitcase',
	'ElIconGrid',
	'ElIconMenuFilled',
	'ElIconHomeFilled',
	'ElIconHouse',
	'ElIconOfficeBuilding',
	'ElIconSchool',
	'ElIconReading',
	'ElIconReadingLamp',
	'ElIconNotebook',
	'ElIconNotebookFilled',
	'ElIconFinished',
	'ElIconCollection',
	'ElIconCollectionTag',
	'ElIconFiles',
	'ElIconPostcard',
	'ElIconMemo',
	'ElIconStamp',
	'ElIconPriceTag',
	'ElIconMedal',
	'ElIconTrophy',
	'ElIconTrophyBase',
	'ElIconFirstAidKit',
	'ElIconToiletPaper',
	'ElIconAim',
	'ElIconSFlag',
	'ElIconSOpportunity',
	'ElIconMagicStick',
	'ElIconHelp',
	'ElIconQuestionFilled',
	'ElIconWarning',
	'ElIconWarningFilled',
]

// 当前选中的图标
const selectedIcon = ref(props.modelValue)

// 过滤后的 Ant Design 图标
const filteredAntdIcons = computed(() => {
	if (!searchAntdValue.value) {
		return antdIcons
	}
	return antdIcons.filter((icon) =>
		icon.toLowerCase().includes(searchAntdValue.value.toLowerCase()),
	)
})

// 过滤后的 Element 图标
const filteredElementIcons = computed(() => {
	if (!searchElementValue.value) {
		return elementIcons
	}
	return elementIcons.filter((icon) =>
		icon.toLowerCase().includes(searchElementValue.value.toLowerCase()),
	)
})

// 打开选择器
const handleOpenPicker = () => {
	tempIcon.value = props.modelValue
	// 根据当前图标设置默认标签页
	if (props.modelValue) {
		activeTab.value = props.modelValue.startsWith('El') ? 'element' : 'antd'
	}
	visible.value = true
}

// 清除选择
const handleClear = () => {
	emit('update:modelValue', '')
	emit('change', '')
}

// 切换标签页
const handleTabChange = (key) => {
	activeTab.value = key
}

// 选择图标（直接确认并关闭）
const handleSelectIcon = (icon) => {
	emit('update:modelValue', icon)
	emit('change', icon)
	selectedIcon.value = icon
	visible.value = false
}

// 取消选择
const handleCancel = () => {
	visible.value = false
}

// 监听props变化，更新本地状态
watch(
	() => props.modelValue,
	(newVal) => {
		selectedIcon.value = newVal
	}
)
</script>

<style scoped lang="scss">
.sc-icon-picker {
	:deep(.ant-input) {
		cursor: pointer;
	}

	.icon-search {
		margin-bottom: 16px;
	}

	.icon-list {
		display: grid;
		grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
		gap: 12px;
		max-height: 400px;
		overflow-y: auto;
		padding: 8px;

		&::-webkit-scrollbar {
			width: 6px;
		}

		&::-webkit-scrollbar-thumb {
			background: #d9d9d9;
			border-radius: 3px;

			&:hover {
				background: #bfbfbf;
			}
		}

		.icon-item {
			display: flex;
			flex-direction: column;
			align-items: center;
			justify-content: center;
			padding: 12px 8px;
			border: 1px solid #d9d9d9;
			border-radius: 6px;
			cursor: pointer;
			transition: all 0.3s;

			&:hover {
				border-color: #1890ff;
				color: #1890ff;
			}

			&.active {
				background-color: #e6f7ff;
				border-color: #1890ff;
				color: #1890ff;
			}

			:deep(svg) {
				font-size: 24px;
				margin-bottom: 8px;
			}

			.icon-name {
				font-size: 12px;
				color: #666;
				text-align: center;
				word-break: break-all;
				white-space: nowrap;
				overflow: hidden;
				text-overflow: ellipsis;
				width: 100%;
			}
		}
	}
}
</style>
