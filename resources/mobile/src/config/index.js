const config = {
	title: '门店分销系统',
	baseUrl: 'http://apitest.dxpd.cn/',
	sharePath: '/pages/ucenter/login/index',
	LS_ENCRYPTION: '',
	LS_ENCRYPTION_key: 'tensent',
	tabbarList: [
		{
			link: "/pages/home/index/index",
			icon: "st-icon-home",
			// iconPath: "/static/images/tabbar/home.png",
			// selectedIconPath: "/static/images/tabbar/home_active.png",
			text: "首页"
		},
		{
			link: "/pages/ucenter/index/index",
			icon: "st-icon-user",
			// iconPath: "/static/images/tabbar/my.png",
			// selectedIconPath: "/static/images/tabbar/my_active.png",
			text: "我的"
		},
	]
}

if(process.env.NODE_ENV === 'production'){
	Object.assign(config, {
		baseUrl: 'https://api.jxszkj.com.cn/',
	})
}

export default config
