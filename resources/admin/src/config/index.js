export default {
	APP_NAME: 'vueadmin',
	DASHBOARD_URL: '/dashboard',

	// 白名单路由（不需要登录即可访问）
	whiteList: ['/login', '/register', '/reset-password'],
	//版本号
	APP_VER: '1.6.6',

	//内核版本号
	CORE_VER: '1.6.6',

	//接口地址
	API_URL: 'http://localhost:5200/admin/',

	//WebSocket 地址（如果不设置，会自动从 API_URL 转换）
	//格式: ws://host:port/ 或 wss://host:port/
	WS_URL: '',

	//请求超时
	TIMEOUT: 50000,

	//TokenName
	TOKEN_NAME: 'authorization',

	//Token前缀，注意最后有个空格，如不需要需设置空字符串
	TOKEN_PREFIX: 'Bearer ',

	//追加其他头
	HEADERS: {},

	//请求是否开启缓存
	REQUEST_CACHE: false,
	//语言
	LANG: 'zh-cn',

	DASHBOARD_LAYOUT: 'widgets', //控制台首页默认布局
	DEFAULT_GRID: {
		//默认分栏数量和宽度 例如 [24] [18,6] [8,8,8] [6,12,6]
		layout: [24, 12, 12],
		//小组件分布，com取值:pages/home/components 文件名
		compsList: [["welcome"], ["info"], ["ver"]],
	},

	//是否加密localStorage, 为空不加密
	//支持多种加密方式: 'AES', 'BASE64', 'DES'
	LS_ENCRYPTION: '',

	//localStorage加密秘钥，位数建议填写8的倍数
	LS_ENCRYPTION_key: '2XNN4K8LC0ELVWN4',

	//localStorage加密模式，AES支持: 'ECB', 'CBC', 'CTR', 'OFB', 'CFB'
	LS_ENCRYPTION_mode: 'ECB',

	//localStorage加密填充方式，AES支持: 'Pkcs7', 'ZeroPadding', 'Iso10126', 'Iso97971'
	LS_ENCRYPTION_padding: 'Pkcs7',

	//localStorage默认过期时间（单位：小时），0表示永不过期
	LS_DEFAULT_EXPIRE: 720, // 30天

	//DES加密秘钥，必须是8字节
	LS_DES_key: '12345678',

	//WebSocket 配置
	WEBSOCKET: {
		//是否启用 WebSocket
		ENABLE: true,
		//是否自动重连
		RECONNECT: true,
		//重连间隔（毫秒）
		RECONNECT_INTERVAL: 3000,
		//最大重连次数
		MAX_RECONNECT_ATTEMPTS: Infinity,
		//心跳间隔（毫秒）
		HEARTBEAT_INTERVAL: 30000,
	},
}
